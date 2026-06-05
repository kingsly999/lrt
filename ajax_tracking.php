<?php
session_start();
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'scan_event') {
        $lr_number = $_POST['lr_number'] ?? '';
        $event_type = $_POST['event_type'] ?? '';
        $location_name = $_POST['location_name'] ?? '';
        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;
        $scanned_by = $_SESSION['adminid'] ?? 0;

        if (empty($lr_number) || empty($event_type)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing important fields!']);
            exit;
        }

        // Check if LR Number actually exists
        $lr_check = mysqli_query($conn, "SELECT id FROM stock WHERE stock_num = '" . preg_replace('/[^0-9]/', '', $lr_number) . "'");
        if (mysqli_num_rows($lr_check) == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid LR Number!']);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO tracking_events (lr_number, event_type, location_name, latitude, longitude, scanned_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssddi", $lr_number, $event_type, $location_name, $latitude, $longitude, $scanned_by);

        if ($stmt->execute()) {

            // Additionally, if it's DELIVERED, let's update the stock table delivery_status
            if ($event_type === 'DELIVERED') {
                $lr_clean = preg_replace('/[^0-9]/', '', $lr_number);
                mysqli_query($conn, "UPDATE stock SET delivery_status='Delivered' WHERE stock_num='$lr_clean'");
            }

            echo json_encode(['status' => 'success', 'message' => 'LR Scanned Successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database error: ' . mysqli_error($conn)]);
        }
    } elseif ($action === 'batch_scan_event') {
        $invoice_no = $_POST['invoice_no'] ?? '';
        $event_type = $_POST['event_type'] ?? '';
        $location_name = $_POST['location_name'] ?? '';
        $scanned_by = $_SESSION['adminid'] ?? 0;

        if (empty($invoice_no) || empty($event_type) || empty($location_name)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing important fields!']);
            exit;
        }

        // Fetch invoice ID by invoice number
        $inv_stmt = $conn->prepare("SELECT id FROM add_invoice WHERE invoice_no = ?");
        $inv_stmt->bind_param("s", $invoice_no);
        $inv_stmt->execute();
        $inv_result = $inv_stmt->get_result();
        $invoice = $inv_result->fetch_assoc();

        if (!$invoice) {
            echo json_encode(['status' => 'error', 'message' => "Invoice $invoice_no not found!"]);
            exit;
        }

        $invoice_id = $invoice['id'];

        // Get all LRs associated with this invoice
        $stock_stmt = $conn->prepare("
            SELECT CONCAT(s.code, s.stock_num) AS full_lr 
            FROM assign_stock a 
            INNER JOIN stock s ON a.stock_id = s.id 
            WHERE a.invoice_id = ?
        ");
        $stock_stmt->bind_param("i", $invoice_id);
        $stock_stmt->execute();
        $stock_result = $stock_stmt->get_result();
        $assigned_lrs = $stock_result->fetch_all(MYSQLI_ASSOC);

        if (empty($assigned_lrs)) {
            echo json_encode(['status' => 'error', 'message' => "No LRs found for Invoice $invoice_no!"]);
            exit;
        }

        $insert_sql = "INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) VALUES (?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_sql);

        $success_count = 0;
        foreach ($assigned_lrs as $lr) {
            $insert_stmt->bind_param("sssi", $lr['full_lr'], $event_type, $location_name, $scanned_by);
            if ($insert_stmt->execute()) {
                $success_count++;
            }
        }

        echo json_encode(['status' => 'success', 'message' => "Successfully updated $success_count LRs for Invoice $invoice_no!"]);
    }
}
?>