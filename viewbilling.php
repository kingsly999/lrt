<?php
extract($_REQUEST);

require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();  // FIXED — SAFE ACCESS TO CONNECTION

// SESSION CHECK
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// FETCH BILLING DATA
$stock = $obj->getallbilling();

// DELETE BILL
if (isset($_POST["deleteid"])) {
    $obj->deletebilling($_POST["deleteid"]);
    header("Location: viewbilling.php");
    exit;
}
?>
<style>
    .assignstockli {
        background-color: #663399;
    }

    .assignstock {
        color: yellow !important;
        font-weight: bold !important;
    }
</style>

<div class="wraper" style="width:100%;">
    <div id="stockdetailAssign" class="w-100 float-left p-2 py-5">
        <table class="table table-striped">
            <tr>
                <th width="8%">Bill No</th>
                <th width="8%">Bill Date</th>
                <th width="10%">From Date</th>
                <th width="10%">To Date</th>
                <th>Client Details</th>
                <th width="8%">LR Value</th>
                <th width="8%">Print With GST</th>
                <th width="8%">Print Without GST</th>
                <th width="8%">Action</th>
            </tr>

            <?php
            $count = mysqli_num_rows($stock);

            if ($count == 0) { ?>
                <tr>
                    <td align="center" colspan="9">No Bills</td>
                </tr>
            <?php
            } else {
                while ($val = mysqli_fetch_assoc($stock)) {

                    $bill_date = ($val['bill_date'] != "0000-00-00") ? date("d/m/Y", strtotime($val['bill_date'])) : "";
                    $fromdate = date("d/m/Y", strtotime($val['from_date']));
                    $todate = date("d/m/Y", strtotime($val['to_date']));

                    // FETCH CLIENT NAME USING $conn
                    $clientId = ($val['consignor_id'] == 0) ? $val['consignee_id'] : $val['consignor_id'];
                    $query = mysqli_query($conn, "SELECT client_name FROM client_details WHERE id='$clientId'");
                    $rs = mysqli_fetch_assoc($query);
                    $clientName = $rs['client_name'];
                    ?>
                    <tr>
                        <td><b><?= $val['bill_no']; ?></b></td>
                        <td><?= $bill_date; ?></td>
                        <td><?= $fromdate; ?></td>
                        <td><?= $todate; ?></td>
                        <td><?= $clientName; ?></td>
                        <td><?= $val['total_value']; ?></td>

                        <!-- PRINT WITH GST -->
                        <td align="center">
                            <form action="billing_print_gst.php" method="post" target="_blank">
                                <input type="hidden" name="total_value" value="<?= $val['total_value']; ?>">
                                <input type="hidden" name="selecteddate" value="<?= $val['bill_date']; ?>">
                                <input type="hidden" name="fromdate" value="<?= $fromdate; ?>">
                                <input type="hidden" name="todate" value="<?= $todate; ?>">
                                <input type="hidden" name="bill_no" value="<?= $val['bill_no']; ?>">
                                <input type="hidden" name="<?= ($val['consignor_id'] == 0) ? 'consignee' : 'consignor'; ?>"
                                    value="<?= ($val['consignor_id'] == 0) ? $val['consignee_id'] : $val['consignor_id']; ?>">
                                <input type="submit" class="button" value="View/Print">
                            </form>
                        </td>

                        <!-- PRINT WITHOUT GST -->
                        <td align="center">
                            <form action="billing_print.php" method="post" target="_blank">
                                <input type="hidden" name="total_value" value="<?= $val['total_value']; ?>">
                                <input type="hidden" name="selecteddate" value="<?= $val['bill_date']; ?>">
                                <input type="hidden" name="fromdate" value="<?= $fromdate; ?>">
                                <input type="hidden" name="todate" value="<?= $todate; ?>">
                                <input type="hidden" name="bill_no" value="<?= $val['bill_no']; ?>">
                                <input type="hidden" name="<?= ($val['consignor_id'] == 0) ? 'consignee' : 'consignor'; ?>"
                                    value="<?= ($val['consignor_id'] == 0) ? $val['consignee_id'] : $val['consignor_id']; ?>">
                                <input type="submit" class="button" value="View/Print">
                            </form>
                        </td>

                        <!-- DELETE BILL -->
                        <td>
                            <form action="" method="post">
                                <input type="hidden" name="deleteid" value="<?= $val['id']; ?>">
                                <input type="submit" onclick="return confirm('Are You Sure Want To Delete?');" class="button"
                                    value="Delete">
                            </form>
                        </td>
                    </tr>

                <?php
                }
            }
            ?>
        </table>
    </div>
</div>

</body>

</html>