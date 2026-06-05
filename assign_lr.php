<?php
extract($_REQUEST);

require_once "header.php";
require_once "Database/clsuser.php";

$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Invoice ID
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Invoice ID missing.");
}

// Fetch invoice details from database
$mysqli = $obj->getConnection();
$invoiceQuery = $mysqli->prepare("SELECT * FROM add_invoice WHERE id = ?");
$invoiceQuery->bind_param("i", $id);
$invoiceQuery->execute();
$invoiceResult = $invoiceQuery->get_result();
$invoiceData = $invoiceResult->fetch_assoc();

if (!$invoiceData) {
    die("Invoice not found.");
}

// Extract invoice info
$inno = $invoiceData['invoice_no'];
$lno = $invoiceData['lorry_no'];
$dname = $invoiceData['driver_name'];
$dphone = $invoiceData['driver_phone'];
$to = $invoiceData['tocity'];
$from = $invoiceData['fromcity'];
$cid = $invoiceData['city_id'];
$code = $invoiceData['code'];
$freight = $invoiceData['freight_charges'];
$freight_balance = $invoiceData['freight_balance'];
$advance = $invoiceData['advance_given'];

// Fetch stocks
$stocks = $obj->getinstocks($id); // make sure this returns an array
$stocktopay = $obj->gettopaystock($id);
$paydetails = ($stocktopay instanceof mysqli_result) ? $stocktopay->fetch_assoc() : [];

$stockforwardfreight = $obj->gettoforwardfreight($id);
$forwardfreight = ($stockforwardfreight instanceof mysqli_result) ? $stockforwardfreight->fetch_assoc() : [];
$forwardfreightpercent = ($forwardfreight['topay'] ?? 0) * 0.25;

// Handle delete action
if (isset($del)) {
    $obj->delete_invoice_stock_assign($del, $id);
    header("Location: assign_lr.php?id=$id");
    exit;
}

// Handle adding extra invoice
if (isset($addextra)) {
    $obj->addinvoicee($inno);
    header("Location: assign_lr.php?id=$id");
    exit;
}



?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Assign LR</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        .invoiceli {
            background-color: #663399;
        }

        .invoice {
            color: yellow !important;
            font-weight: bold !important;
        }

        .textbox {
            width: 100%;
            padding: 5px;
        }
    </style>
</head>

<body>
    <div class="wraper" style="width:100%;">
        <div class="col-sm-12"><br>
            <b class="pl-4">Invoice Number: </b><?= $inno ?><input type="hidden" value="<?= $id ?>" id="invoicevalue">
            <b class="pl-4">Lorry Number: </b>
            <font style="text-transform: uppercase;"><?= $lno ?></font>
            <b class="pl-4">Driver Name: </b>
            <font style="text-transform: uppercase;"><?= $dname ?></font>
            <b class="pl-4">Driver Phone No: </b><?= $dphone ?>
            <b class="pl-4">From </b><?= $from ?>
            <b class="p-2"> - </b><?= $to ?>
        </div>

        <div class="col-sm-6 p-2" style="float:left;text-align: center;">
            <b>Include New LR </b>
            <input type="text" name="lr" id="lr" class="textbox" autofocus />
        </div>
        <div class="col-sm-6 p-2" style="text-align: center;float: right;">
            <b>Total LR Count: <?= count($stocks) ?></b>
        </div>

        <div id="stockdetailAssign" class="w-100 float-left p-2 py-2">
            <table class="table table-striped">
                <tr>
                    <th width="5%">Edit</th>
                    <th width="15%">LR # / Stock Date</th>
                    <th>Consignor Details</th>
                    <th>Consignee Details</th>
                    <th width="5%">Item</th>
                    <!--<th width="5%">Weight</th>-->
                    <th width="10%">E-Way Bill #</th>
                    <th width="5%">Amount</th>
                    <th width="5%">Payment</th>
                </tr>

                <?php if (empty($stocks)): ?>
                    <tr>
                        <td align="center" colspan="8">No Stock Pending</td>
                    </tr>
                <?php else:
                    foreach ($stocks as $val):
                        $date = date('d-m-Y', strtotime($val['created_on']));
                        $pay = match ($val['pay'] ?? 0) {
                            1 => 'To Pay',
                            2 => 'Paid',
                            3 => 'A/C',
                            default => ''
                        };
                        $consignorcity = $obj->selectcity($val['consignorcity']);
                        $consignorcityname = ($consignorcity instanceof mysqli_result) ? ($consignorcity->fetch_assoc()['city'] ?? '') : '';
                        $consigneecity = $obj->selectcity($val['consigneecity']);
                        $consigneecityname = ($consigneecity instanceof mysqli_result) ? ($consigneecity->fetch_assoc()['city'] ?? '') : '';
                        $items = array_sum(explode("~~~~", $val['desc_no_of_items']));
                        ?>
                        <tr>
                            <form method="post">
                                <input type="hidden" name="stock" value="<?= $val['id'] ?>">
                                <td align="center">
                                    <a href="assign_lr.php?id=<?= $id ?>&del=<?= $val['id'] ?>"
                                        onclick="return confirm('Are you sure want to delete?')">
                                        <i class="fa fa-close" style="font-size:20px;color:red"></i>
                                    </a>
                                </td>
                                <td><?= $val['stock_num'] ?> / <?= $date ?></td>
                                <td><b><?= $val['consignorname'] ?></b><br /><i><?= $consignorcityname ?></i></td>
                                <td><b><?= $val['consigneename'] ?></b><br /><i><?= $consigneecityname ?></i></td>
                                <td><b><?= $items ?></b></td>
                                <td><?= $val['eway_bill'] ?></td>
                                <td align='right'><?= $val['total'] ?></td>
                                <td align="center"><?= $pay ?></td>
                            </form>
                        </tr>
                    <?php endforeach; endif; ?>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        var isProcessingLR = false;

        $('#lr').on('keypress keyup', function (e) {
            var lr = $(this).val().trim();
            var invoiceid = $('#invoicevalue').val();
            var action = "assign_barcode_lr";

            // Trigger on Enter key (most barcode scanners append an Enter keystroke down)
            // or if they type exactly 6 digits (modern LR numbering format common fallback).
            if (e.which === 13 || (e.type === 'keyup' && lr.length === 6)) {
                if (e.type === 'keypress') {
                    e.preventDefault();
                }

                if (lr !== '' && !isProcessingLR) {
                    isProcessingLR = true;
                    $.ajax({
                        type: 'post',
                        url: 'ajax_lorry.php',
                        data: { id: lr, action: action, invoiceid: invoiceid },
                        success: function (data) {
                            if (data.trim() !== "Success") {
                                alert(data);
                            }
                            location.reload();
                        },
                        complete: function () {
                            setTimeout(function () { isProcessingLR = false; }, 1000);
                        }
                    });
                }
            }
        });
    </script>
</body>

</html>