<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

$conn = $obj->getConnection();  // ⭐ NEW — mysqli connection

if (isset($submit)) {
    $obj->receiveamountinsert();
}

$user = $obj->receivedlist();

// Replace all mysql_* with mysqli_*
$stock = $obj->getallgroupstock();
$stocke = $obj->getallgroupstockconsignee();

$fetch = mysqli_query($conn, "SELECT * FROM billing_details");
$bb = mysqli_fetch_assoc($fetch);

$receivedpayment = mysqli_query($conn, "SELECT * FROM received_payment");
$assignstock = mysqli_query($conn, "SELECT * FROM city");

$invoiceidarray = [];
$i = 1;
?>

<html>
<script>
    $(function() {
        $("#datepicker").datepicker();
    });
</script>

<style>
    .dashboardli {
        background-color: #663399;
    }

    .dashboard {
        color: yellow !important;
        font-weight: bold !important;
    }
</style>

<style>
    .msg {
        margin: 30px auto;
        padding: 10px;
        border-radius: 5px;
        color: #3c763d;
        background: #dff0d8;
        border: 1px solid #3c763d;
        width: 50%;
        text-align: center;
    }

    .modal {
        display: none;
        position: fixed;
        z-index: 1;
        padding-top: 100px;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }

    .modal-content {
        background-color: #fefefe;
        margin: auto;
        padding: 10px;
        border: 1px solid #888;
        width: 40%;
    }

    .clse {
        color: #aaaaaa;
        font-size: 20px;
        text-align: right;
    }

    .clse:hover,
    .clse:focus {
        color: #000;
        cursor: pointer;
    }
</style>

</head>
<body>
    <div class="wraper">

        <div class="w-100 float-left px-2">
            <div class="w-100 float-left">
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 float-left"
                    style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
                    <b>Outstanding Collection</b>
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 float-left"
                    style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
                    <b>Unloaded LRs</b>
                </div>
            </div>

            <div class="w-100 float-left px-2">

                <!-- LEFT TABLE -->
                <table class="table table-striped" style="width:48%; float:left; margin-right:1%;">
                    <tr>
                        <th>Sl No.</th>
                        <th>Consignor Details</th>
                        <th width="8%">Balance</th>
                    </tr>

                    <?php
                    $count = mysqli_num_rows($stock);
                    if (!$count) { ?>
                        <tr><td colspan="8" align="center">No Bills</td></tr>
                    <?php } else {
                        $k = 0;
                        $totalbalanceconsignor = 0;

                        while ($val = mysqli_fetch_assoc($stock)) {

                            if ($val['consignor_id'] != '0') {
                                $usernew = $obj->receivedlistconsignor($val['consignor_id']);
                                $row1 = mysqli_query($conn, "SELECT * FROM client_details WHERE id='".$val['consignor_id']."'");
                                $rs = mysqli_fetch_assoc($row1);
                            }

                            if (!empty($rs)) {
                                $totalreceived = 0;

                                while ($valreceive = mysqli_fetch_assoc($usernew)) {
                                    if ($valreceive["totalreceived"] != "") {
                                        $totalreceived = $valreceive["totalreceived"];
                                    }
                                }

                                $total = $val['total_value'];
                                $balanceconsignor = $total - $totalreceived;

                                if ($balanceconsignor != 0) {
                                    $k++;
                    ?>
                                    <tr>
                                        <td><?= $k; ?></td>
                                        <td><?= $rs['client_name'] . " (" . $val['consignor_id'] . ")"; ?></td>
                                        <td align="right"><?= $balanceconsignor; ?></td>
                                    </tr>
                    <?php
                                    $totalbalanceconsignor += $balanceconsignor;
                                }
                            }
                        }
                    } ?>
                </table>

                <!-- RIGHT TABLE (CITY TOTALS) -->
                <table class="table table-striped" style="float:right; width:50%;">
                    <tr>
                        <td><b>City</b></td>
                        <td align="right"><b>LR Count</b></td>
                        <td align="right"><b>Weight</b></td>
                        <td align="right"><b>Total Amount</b></td>
                    </tr>

                    <?php
                    $s = 1;

                    while ($valstock = mysqli_fetch_assoc($assignstock)) {

                        $explodecity = explode(",", $valstock['sub_city']);
                        array_push($explodecity, $s);

                        $implodecity = implode("','", $explodecity);

                        $addinvoice = mysqli_query($conn, "SELECT id FROM client_details WHERE client_city IN ('".$implodecity."')");
                        $clientid = [];

                        while ($clientdetails = mysqli_fetch_assoc($addinvoice)) {
                            $clientid[] = $clientdetails["id"];
                        }

                        if (empty($clientid)) continue;

                        $implodeclient = implode("','", $clientid);

                        $stockdetails = mysqli_query(
                            $conn,
                            "SELECT count(*) as count, sum(total) as total, sum(weight) as total_weight
                             FROM stock
                             WHERE delivery_status LIKE 'booked'
                             AND consignee_id IN ('".$implodeclient."')
                             AND code = 'MAS'
                             AND id NOT IN (SELECT stock_id FROM assign_stock)"
                        );

                        $addinvoicedetail = mysqli_fetch_assoc($stockdetails);
                    ?>
                        <tr>
                            <td>
                                <?php
                                echo ($s == 1 ? "Tirunelveli" :
                                     ($s == 2 ? "Nagercoil" :
                                     ($s == 3 ? "Tuticorin" : "City")));
                                ?>
                            </td>

                            <td align="right">
                                <a href="lr_value.php?city=<?= $valstock["main_city"]; ?>" target="_blank">
                                    <?= $addinvoicedetail["count"]; ?>
                                </a>
                            </td>

                            <td align="right">
                                <?= explode(".", $addinvoicedetail["total_weight"])[0]; ?>
                            </td>

                            <td align="right">
                                <?= $addinvoicedetail["total"]; ?>
                            </td>
                        </tr>

                    <?php
                        $s++;
                    }
                    ?>
                </table>

            </div>

            <!-- CONSIGNEE TABLE -->
            <div class="w-100 float-left px-1">

                <table class="table table-striped" style="width:48%; float:left; margin-right:1%;">
                    <tr>
                        <th>Sl No.</th>
                        <th>Consignee Details</th>
                        <th width="8%">Balance</th>
                    </tr>

                    <?php
                    $count = mysqli_num_rows($stocke);

                    if (!$count) { ?>
                        <tr><td colspan="8" align="center">No Bills</td></tr>
                    <?php } else {
                        $k = 0;
                        $totalbalance = 0;

                        while ($val = mysqli_fetch_assoc($stocke)) {

                            if ($val['consignee_id'] != '0') {
                                $row1 = mysqli_query($conn, "SELECT * FROM client_details WHERE id='".$val['consignee_id']."'");
                                $rs = mysqli_fetch_assoc($row1);
                            }

                            if (!empty($rs)) {

                                $usernew = $obj->receivedlistconsignee($val['consignee_id']);
                                $totalreceived = 0;

                                while ($valreceive = mysqli_fetch_assoc($usernew)) {
                                    if ($valreceive["totalreceived"] != "") {
                                        $totalreceived = $valreceive["totalreceived"];
                                    }
                                }

                                $balance = $val['total_value'] - $totalreceived;

                                if ($balance != 0) {
                                    $k++;
                    ?>
                                    <tr>
                                        <td><?= $k; ?></td>
                                        <td><?= $rs['client_name'] . " (" . $val['consignee_id'] . ")"; ?></td>
                                        <td align="right"><?= $balance; ?></td>
                                    </tr>
                    <?php
                                    $totalbalance += $balance;
                                }
                            }
                        }
                    } ?>
                </table>

                <!-- FINAL TOTAL -->
                <table class="table table-striped" style="float:right; width:50%;">
                    <tr>
                        <td style="border-bottom:2px solid #663399; border-top:2px solid #663399;">
                            <b style="color:#663399;">Total Outstanding Collection</b>
                        </td>
                        <td align="right" style="font-weight:bold; color:#663399; border-bottom:2px solid #663399; border-top:2px solid #663399;">
                            <?php
                            $finaltotal = $totalbalance + $totalbalanceconsignor;
                            echo $finaltotal;
                            ?>
                        </td>
                    </tr>
                </table>

            </div>

        </div>
    </div>
</body>
</html>
