<?php
require_once "header.php";
require_once "Database/clsuser.php";

session_start();
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Handle "Set as Delivered / Closed" action
if (isset($_POST['close_invoice_id'])) {
    $conn = $obj->getConnection();
    $cid = intval($_POST['close_invoice_id']);
    $today = date('Y-m-d');

    // Step 1: Update invoice status to Closed
    $stmt = $conn->prepare("UPDATE add_invoice SET status='Closed' WHERE id=?");
    $stmt->bind_param("i", $cid);
    $stmt->execute();
    $stmt->close();

    // Step 2: Update ALL linked LRs (stock) to DELIVERED and mark as collected
    $stmt2 = $conn->prepare(
        "UPDATE stock s
         JOIN assign_stock a ON s.id = a.stock_id
         SET s.delivery_status = 'DELIVERED',
             s.received_amount = s.total,
             s.balance = 0,
             s.received_date = ?
         WHERE a.invoice_id = ?"
    );
    $stmt2->bind_param("si", $today, $cid);
    $stmt2->execute();
    $stmt2->close();

    // Step 3: Create an initial row in close_lorry so it appears in Lorry Accounts
    $check = $conn->prepare("SELECT lorry_id FROM close_lorry WHERE invoice_id = ?");
    $check->bind_param("i", $cid);
    $check->execute();
    $check->store_result();
    if ($check->num_rows === 0) {
        $ins = $conn->prepare("INSERT INTO close_lorry 
            (invoice_id, date, lorry_status, advance_given, lorry_freight, return_freight, 
             toll_expense, diesel_expense, kilometer_travelled, litres_used, 
             cleaner_driver_salary, lorry_maintenance, others, total_balance)
            VALUES (?, ?, 'Open', 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0)");
        $ins->bind_param("is", $cid, $today);
        $ins->execute();
        $ins->close();
    }
    $check->close();

    header("Location: close_invoice.php?closed=" . $cid);
    exit;
}

// Fetch all On-Transit invoices — direct fast query, no JOIN with close_lorry
$admin = $obj->getprofile();
$conn = $obj->getConnection();
$code = $_SESSION['admincode'] ?? '';

// Single query: get all Ontransit invoices for this branch
$stmt = $conn->prepare(
    "SELECT * FROM add_invoice WHERE status = 'Ontransit' AND code = ? ORDER BY id DESC"
);
$stmt->bind_param("s", $code);
$stmt->execute();
$invoiceResult = $stmt->get_result();
$invoice = [];
while ($row = $invoiceResult->fetch_assoc()) {
    $invoice[] = $row;
}
$stmt->close();

// Pre-load ALL LR counts in ONE query (avoids 1 query per row)
$lrCounts = [];
if (!empty($invoice)) {
    $ids = implode(',', array_column($invoice, 'id'));
    $cntResult = $conn->query(
        "SELECT invoice_id, COUNT(*) AS cnt FROM assign_stock WHERE invoice_id IN ($ids) GROUP BY invoice_id"
    );
    if ($cntResult) {
        while ($r = $cntResult->fetch_assoc()) {
            $lrCounts[$r['invoice_id']] = $r['cnt'];
        }
    }
}
?>

<link rel="stylesheet" href="css/bootstrap.min.css">
<style>
    .badge-transit {
        display: inline-block;
        background: #e67e22;
        color: #fff;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.3px;
        white-space: nowrap;
        margin-bottom: 6px;
    }

    .action-cell {
        white-space: nowrap;
    }

    .action-cell .button {
        margin: 2px 2px 2px 0;
        font-size: 12px;
        padding: 4px 8px;
    }

    .btn-deliver {
        background: #27ae60 !important;
        color: #fff !important;
        border: none;
    }

    .nowrap {
        white-space: nowrap;
    }

    #closeInvoiceTable th,
    #closeInvoiceTable td {
        vertical-align: middle;
    }
</style>

<div style="width:98%; float:left; margin:0 1%;">

    <h4 style="margin:12px 0 4px;">
        On-Transit Lorries
        <small class="text-muted" style="font-size:14px;">— Close these invoices once the lorry has delivered the
            goods</small>
    </h4>

    <?php if (isset($_GET['closed'])): ?>
        <div class="alert alert-success" style="font-size:13px; padding:8px 14px;">
            ✅ Invoice has been marked as <strong>Delivered / Closed</strong> successfully.
        </div>
    <?php endif; ?>

    <div id="invoiceAddDetails" class="w-100 px-1 float-left">
        <table class="table table-striped table-bordered" id="closeInvoiceTable" style="font-size:13px;">
            <thead style="background:#663399; color:#fff;">
                <tr>
                    <th style="width:70px;">Invoice #</th>
                    <th style="width:90px;">Date</th>
                    <th>Lorry #</th>
                    <th>Driver Name</th>
                    <th style="width:110px;">Driver Phone</th>
                    <th style="width:70px;">From</th>
                    <th style="width:90px;">To</th>
                    <th style="width:280px;">Actions</th>
                </tr>
            </thead>
            <tbody>

                <?php if (empty($invoice)): ?>
                    <tr>
                        <td colspan="8" align="center" style="padding:20px; color:#888;">
                            No On-Transit invoices found. All lorries have been delivered!
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($invoice as $val): ?>
                        <?php
                        $invoicedate = date('d-m-Y', strtotime($val['date']));
                        $lrCount = $lrCounts[$val['id']] ?? 0;  // instant lookup — no extra query
                        ?>
                        <tr>
                            <td class="nowrap"><strong><?= htmlspecialchars($val['invoice_no']) ?></strong></td>
                            <td class="nowrap"><?= $invoicedate ?></td>
                            <td class="nowrap" style="text-transform:uppercase;"><?= htmlspecialchars($val['lorry_no']) ?></td>
                            <td style="text-transform:uppercase;"><?= htmlspecialchars($val['driver_name']) ?></td>
                            <td class="nowrap"><?= htmlspecialchars($val['driver_phone']) ?></td>
                            <td><?= htmlspecialchars($val['fromcity']) ?></td>
                            <td><?= htmlspecialchars($val['tocity']) ?></td>
                            <td class="action-cell">
                                <div style="margin-bottom:4px;">
                                    <span class="badge-transit">🚛 On Transit</span>
                                </div>
                                <div style="display:flex; flex-wrap:nowrap; gap:4px; align-items:center;">
                                    <a href="assigned-invoice.php?id=<?= $val['id'] ?>">
                                        <button class="button" type="button" style="font-size:12px; padding:4px 8px;">View LR
                                            (<?= $lrCount ?>)</button>
                                    </a>
                                    <a target="_blank"
                                        href="print_invoice.php?ino=<?= $val['invoice_no'] ?>&userid=<?= $_SESSION['adminid'] ?>">
                                        <button class="button" type="button" style="font-size:12px; padding:4px 8px;">Print
                                            Invoice</button>
                                    </a>
                                    <form method="post" style="display:inline; margin:0;">
                                        <input type="hidden" name="close_invoice_id" value="<?= $val['id'] ?>">
                                        <button type="submit" class="button btn-deliver"
                                            style="font-size:12px; padding:4px 8px;"
                                            onclick="return confirm('Mark Invoice #<?= htmlspecialchars($val['invoice_no']) ?> as DELIVERED and close it?')">
                                            ✓ Mark Delivered
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>

            </tbody>
        </table>
    </div>
</div>