<?php
require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Fetch all branches/cities for the dropdown
$cities = $obj->getacc();
$selected_city = isset($_GET['city_id']) ? intval($_GET['city_id']) : 0;

$stock_data = [];
$total_topay = 0;

if ($selected_city > 0) {
    // Fetch pending TO PAY (pay_type=1) stocks destined for the selected city
    // Filter out 'Delivered' stocks to only show pending expectations
    $sql = "SELECT s.*, 
                   c.client_name as org_client, c.client_city as org_city_id,
                   dest.client_name as dest_client, dest.client_city as dest_city_id
            FROM stock s
            LEFT JOIN client_details c ON s.consignor_id = c.id
            LEFT JOIN client_details dest ON s.consignee_id = dest.id
            WHERE s.pay_type = 1 
              AND dest.client_city = ? 
              AND s.delivery_status != 'Delivered'
            ORDER BY s.id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $selected_city);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $stock_data[] = $row;
        $total_topay += floatval($row['total']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>To Pay Branch Report</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .report-header { background-color: #663399; color: white; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .data-table th { background-color: #f4f6f9; color: #663399; }
        .summary-box { border: 2px solid #663399; border-radius: 8px; padding: 15px; background: #fdfcff; text-align: center; }
        .summary-box h4 { margin: 0; color: #d9534f; font-weight: bold; }
    </style>
</head>
<body style="background-color: #f4f6f9;">

<div class="container-fluid mt-4 mb-5">
    <div class="bg-white p-4 shadow-sm" style="border-radius:8px;">
        
        <div class="report-header text-center">
            <h3 class="m-0">Expected Cash Collection (To Pay) Report</h3>
            <p class="m-0 pt-1" style="color:#d1c4e9;">View pending outstanding 'To Pay' LRs destined for a specific branch hub</p>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="form-inline mb-4 justify-content-center">
            <label class="mr-2 font-weight-bold">Select Destination Branch: </label>
            <select name="city_id" class="form-control mr-3" style="width: 250px;" required>
                <option value="">-- Select Branch --</option>
                <?php while ($city = mysqli_fetch_assoc($cities)): ?>
                    <option value="<?= $city['id'] ?>" <?= ($selected_city == $city['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($city['city']) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <button type="submit" class="btn text-white px-4" style="background-color:#663399;">Generate Report</button>
        </form>

        <?php if ($selected_city > 0): ?>
            
            <div class="row mb-4 justify-content-center">
                <div class="col-md-4">
                    <div class="summary-box">
                        <span class="text-muted font-weight-bold">Total Pending LRs</span>
                        <h4 class="mt-2 text-dark"><?= count($stock_data) ?> Parcels</h4>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="summary-box">
                        <span class="text-muted font-weight-bold">Expected "To Pay" Cash</span>
                        <h4 class="mt-2">₹ <?= number_format($total_topay, 2) ?></h4>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover data-table">
                    <thead>
                        <tr>
                            <th>S.No</th>
                            <th>LR Date</th>
                            <th>LR Number</th>
                            <th>Current Status</th>
                            <th>Consignee (Receiver)</th>
                            <th class="text-right">To Pay Amount (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($stock_data)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">No pending "To Pay" LRs found for this branch.</td>
                            </tr>
                        <?php else: ?>
                            <?php $sn = 1; foreach ($stock_data as $row): 
                                $date = date('d-m-Y', strtotime($row['created_on']));
                                $full_lr = htmlspecialchars($row['code'] . $row['stock_num']);
                                $consignee = htmlspecialchars($row['dest_client']);
                                $status = htmlspecialchars($row['delivery_status']);
                                $amt = number_format((float)$row['total'], 2);
                            ?>
                            <tr>
                                <td><?= $sn++ ?></td>
                                <td><?= $date ?></td>
                                <td><strong><?= $full_lr ?></strong></td>
                                <td>
                                    <?php if(strtolower($status) == 'ontransit'): ?>
                                        <span class="badge badge-warning text-dark px-2 py-1">On Transit</span>
                                    <?php else: ?>
                                        <span class="badge badge-info px-2 py-1"><?= ucfirst($status) ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $consignee ?></td>
                                <td class="text-right font-weight-bold text-danger"><?= $amt ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
        <?php endif; ?>

    </div>
</div>

</body>
</html>
