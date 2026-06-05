<?php
session_start();
require_once "Database/clsuser.php";

$obj = new user();
$conn = $obj->getConnection();

// URL params: city, fromdate, todate, consignor (= the consignee filter), paytype
extract($_GET);
$city = $city ?? '';
$fromdate = $fromdate ?? '';
$todate = $todate ?? '';
$consignor = $consignor ?? '';   // used as consignee search in getclientstatus2()
$paytype = $paytype ?? '';

// Main data — filtered by consignee name
$getstock = $obj->getclientstatus2($city, $fromdate, $todate, $consignor, $paytype);

// Admin header info
$admin = $obj->getadmin();
$headprofile = $obj->getprofile(); // may be null if no session

// Summary totals
$amountbalpaid = $obj->getpaidamount($city, $fromdate);
$balamountpaid = $amountbalpaid ? mysqli_fetch_assoc($amountbalpaid) : [];

$amountbalpay = $obj->gettopayamount($city, $fromdate);
$balamountpay = $amountbalpay ? mysqli_fetch_assoc($amountbalpay) : [];

$lrcount = $getstock ? mysqli_num_rows($getstock) : 0;

// Collect rows into array
$rows = [];
if ($getstock) {
    while ($row = mysqli_fetch_assoc($getstock)) {
        $rows[] = $row;
    }
}

// Running totals
$paidbill = 0;
$paybill = 0;
$accountbill = 0;

// Logo
$logoFile = $admin['company_logo'] ?? '';
$logoSrc = !empty($logoFile) ? 'images/Logo/' . htmlspecialchars($logoFile) : 'images/logo.png';

// City label
if ($city === 'MAS' || $city === 'mas') {
    $cityLabel = 'Chennai';
} elseif (!empty($city)) {
    $cityLabel = ucfirst($city);
} else {
    $cityLabel = 'All';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Print Client Status (Consignee) – <?php echo htmlspecialchars($admin['company_name'] ?? 'ABC Transports'); ?>
    </title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }

        body {
            font-size: 13px;
        }

        table {
            width: 100%;
        }

        table th,
        table td {
            padding: 4px 8px;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>

    <!-- Company Header -->
    <div class="w-100 px-0 float-left">
        <div class="col-lg-4 col-xl-4 col-md-4 col-4 text-center float-left px-2">
            <img src="<?php echo $logoSrc; ?>" height="80" alt="Logo" />
        </div>
        <div class="col-lg-8 col-xl-8 col-md-8 col-8 text-center float-left p-2">
            <b
                style="font-size:18px;"><?php echo htmlspecialchars($admin['company_name'] ?? 'ABC Transports'); ?></b><br />
            <?php echo htmlspecialchars($admin['company_address'] ?? ''); ?><br />
            Phone: <?php echo htmlspecialchars($admin['company_phone'] ?? ''); ?>
        </div>
        <div style="clear:both;"></div>
    </div>

    <!-- Filter summary bar -->
    <div style="width:100%; float:left; padding:10px 30px 0; border-top:1px dashed #ccc; margin-top:8px;">
        <div class="w-25 float-left">City: <b><?php echo htmlspecialchars($cityLabel); ?></b></div>
        <div class="w-50 float-left">
            Date: <b><?php echo htmlspecialchars($fromdate ?: '-'); ?></b>
            &nbsp;–&nbsp;
            <b><?php echo htmlspecialchars($todate ?: '-'); ?></b>
        </div>
        <div class="w-25 float-left">Consignee: <b><?php echo htmlspecialchars($consignor); ?></b></div>
        <div style="clear:both;"></div>
    </div>

    <!-- LR Table -->
    <div style="width:100%; float:left; padding:10px 30px;">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>LR-NO #</th>
                    <th>Consignee Name</th>
                    <th>Consignor Name</th>
                    <th>Eway Bill</th>
                    <th style="text-align:center;">Box Count</th>
                    <th class="text-right" style="width:90px;">Paid</th>
                    <th class="text-right" style="width:90px;">Account</th>
                    <th class="text-right" style="width:90px;">To Pay</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rows)): ?>
                    <tr>
                        <td colspan="8" style="text-align:center;">No records found.</td>
                    </tr>
                <?php else:
                    foreach ($rows as $val):
                        // Reset per row to avoid bleed from previous row
                        $paid = 0;
                        $pay = 0;
                        $account = 0;

                        switch ((int) $val['pay_type']) {
                            case 2:
                                $paid = floatval($val['amount']);
                                break;
                            case 1:
                                $pay = floatval($val['amount']);
                                break;
                            case 3:
                                $account = floatval($val['amount']);
                                break;
                        }

                        $paidbill += $paid;
                        $paybill += $pay;
                        $accountbill += $account;

                        $items = explode("~~~~", $val['desc_no_of_items'] ?? '');
                        $boxCount = array_sum($items);
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars(($val['code'] ?? '') . ' ' . ($val['stock_num'] ?? '')); ?></td>
                            <td><?php echo htmlspecialchars($val['consignee_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($val['consignor_name'] ?? '-'); ?></td>
                            <td><?php echo htmlspecialchars($val['eway_bill'] ?? '-'); ?></td>
                            <td style="text-align:center;"><?php echo $boxCount; ?></td>
                            <td class="text-right"><?php echo ($val['pay_type'] == 2) ? number_format($paid, 2) : '-'; ?></td>
                            <td class="text-right"><?php echo ($val['pay_type'] == 3) ? number_format($account, 2) : '-'; ?>
                            </td>
                            <td class="text-right"><?php echo ($val['pay_type'] == 1) ? number_format($pay, 2) : '-'; ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <!-- Totals row -->
                    <tr>
                        <td colspan="4" style="border-top:1px solid #333;"></td>
                        <td style="border-top:1px solid #333;"><b>Total (<?php echo $lrcount; ?> LR)</b></td>
                        <td class="text-right" style="border-top:1px solid #333;">
                            <b><?php echo number_format($paidbill, 2); ?></b></td>
                        <td class="text-right" style="border-top:1px solid #333;">
                            <b><?php echo number_format($accountbill, 2); ?></b></td>
                        <td class="text-right" style="border-top:1px solid #333;">
                            <b><?php echo number_format($paybill, 2); ?></b></td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="js/jquery-3.3.2.min.js"></script>
    <script>
        window.onload = function () {
            window.print();
        };
    </script>
</body>

</html>