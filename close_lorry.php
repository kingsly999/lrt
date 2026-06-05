<?php
require_once "header.php";
require_once "Database/clsuser.php";

session_start();
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Fetch data
$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];

// Get all invoices that are ready to close (already returns array)
$invoice = $obj->gettransitinvoicedetailsclose();

// Fetch cities (if needed)
$cityList = $obj->getCities(); // assuming it returns array

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Close Lorry Account</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
    <style>
        .closelorryli { background-color:#663399; }
        .closelorry { color: yellow !important; font-weight:bold !important; }
        .select2-drop { width:184px!important; }
        #s2idspan_2 { margin-top:7px; }
    </style>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div style="width:98%; float:left; margin: 0 1%;">
    <h2>Close Lorry Account</h2>
    <div id="invoiceAddDetails" class="w-100 px-1 float-left">
        <table class="table table-striped">
            <tr>
                <th>Invoice Date</th>
                <th>Lorry #</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>To</th>
                <th width="30%">Actions</th>
            </tr>
            <?php if(empty($invoice)): ?>
                <tr>
                    <td align="center" colspan="7">No Lorry Account to Close!</td>
                </tr>
            <?php else: ?>
                <?php foreach($invoice as $val):
                    $invoicedate = date('d-m-Y', strtotime($val['date']));
                ?>
                <tr>
                    <td><?= htmlspecialchars($invoicedate) ?></td>
                    <td style="text-transform: uppercase;"><?= htmlspecialchars($val['lorry_no']) ?></td>
                    <td style="text-transform: uppercase;"><?= htmlspecialchars($val['driver_name']) ?></td>
                    <td><?= htmlspecialchars($val['driver_phone']) ?></td>
                    <td><?= htmlspecialchars($val['fromcity']) ?></td>
                    <td><?= htmlspecialchars($val['tocity']) ?></td>
                    <td width="30%">
                        <a href="update_lorry.php?id=<?= $val['id'] ?>">
                            <button class="button">Update Lorry Account</button>
                        </a>
                        <!-- Optional print button -->
                        <!--
                        <a target="_blank" href="print_lorry.php?id=<?= $val['id'] ?>&userid=<?= $_SESSION['adminid'] ?>">
                            <button class="button">Print Lorry</button>
                        </a>
                        -->
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
