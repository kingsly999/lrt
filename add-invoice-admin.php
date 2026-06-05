<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
}
if (isset($addinvoice)) {
    $obj->addinvoice();
}
$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];
$lno = $obj->getlno();
$name = $obj->getname();
$phn = $obj->getphone();
$invoice = $obj->getadmininvoicedetails();
$city = $obj->getConnection()->query("select c.*,m.main_city from city m join city_details c where m.main_city=c.id");
if (isset($updateinvoice)) {
    $obj->updateinvoice($id);
}

if (isset($_GET["delid"])) {

    $updateinvoice = $obj->getConnection()->query("Delete from  add_invoice where id='" . $_GET["delid"] . "'");
    header("Refresh:0");

}

if (isset($_POST["invoiceid"])) {

    $updateinvoice = $obj->getConnection()->query("Update add_invoice set status='Ontransit' where id='" . $_POST["invoiceid"] . "'");
    header("Refresh:0");

}

if (isset($id)) {
    $select = $obj->select_invoice_details($id);
    $selectuser = mysqli_fetch_assoc($select);

}
?>
<style>
    .select2-drop {
        width: 184px !important;
    }

    #s2idspan_2 {
        margin-top: 7px;
    }
</style>
<script>
    $(function () {
        $(".fromdate").change(function () {
            var date = $(this).val();
            var action = "getinvoicebydate";
            $.ajax({
                type: 'post',
                url: 'ajax_data.php',
                data: {
                    date: date,
                    action: action
                },
                success: function (response) {
                    $('#invoiceAddDetails').html(response);
                }
            });
        });
    });
    $(function () {
        // Auto-load today's invoices on page ready
        var today = new Date().toISOString().split('T')[0];
        $.ajax({
            type: 'post',
            url: 'ajax_data.php',
            data: { date: today, action: 'getinvoicebydate' },
            success: function (response) {
                $('#invoiceAddDetails').html(response);
            }
        });
    });
</script>
<div style="width:98%; float:left; margin: 0 1%;">

    <form method="post">
        <div class="col-lg-12 col-xl-12 col-md-12 col-12 float-left px-2">

            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
                Date<br />
                <input type="date" name="date" id="invoice-date" class="textbox fromdate"
                    max="<?php echo date('Y-m-d'); ?>" value="<?php echo date('Y-m-d'); ?>" required
                    style="width: 100% !important;" />
            </div>
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                Lorry Number<br />
                <input type="text" name="lorryno" class="textbox" placeholder="Lorry Number" required
                    style="width: 100% !important;">
                <!--<select name="lorryno"  class="select2"  style="width:100%;" required/>
<option value="0">Lorry Number</option>
<?php while ($val = mysqli_fetch_assoc($lno)) {
    $sel = '';
    if ($val['details'] == $selectuser['lorry_no']) {
        $sel = 'selected';
    }
    ?>
<option value="<?php echo $val['details']; ?>" <? echo $sel; ?>><?php echo ucfirst($val['details']); ?></option>
<?php } ?>
</select>-->
            </div>
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                Driver Name<br />
                <input type="text" name="driver_name" class="textbox" placeholder="Driver Name" required
                    style="width: 100% !important;">
                <!--<select name="driver_name"  class="select2"  style="width:100%;" required/>
<option value="0">Driver Name</option>
<?php while ($val = mysqli_fetch_assoc($name)) {
    $sel = '';
    if ($val['details'] == $selectuser['driver_name']) {
        $sel = 'selected';
    }
    ?>
<option value="<?php echo $val['details']; ?>" <? echo $sel; ?>><?php echo ucfirst($val['details']); ?></option>
<?php } ?>
</select>-->
            </div>
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                Driver Phone<br />
                <input type="text" name="phone" class="textbox" placeholder="Driver Phone" required
                    style="width: 100% !important;">
                <!--<select name="phone"  class="select2"  style="width:100%;" required/>
<option value="0">Driver Phone</option>
<?php while ($val = mysqli_fetch_assoc($phn)) {
    $sel = '';
    if ($val['details'] == $selectuser['driver_phone']) {
        $sel = 'selected';
    }
    ?>
<option value="<?php echo $val['details']; ?>" <? echo $sel; ?>><?php echo ucfirst($val['details']); ?></option>
<?php } ?>
</select>-->
            </div>
            <?php if (isset($_GET['id'])) { ?>
                <!--<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">Status<br>
<select name="status"  class="select2"  style="width:100%;" required/>
<?php if ($selectuser['status'] == "Open") { ?>
<option value="Open" selected>Open</option>
<option value="Ontransit">On Transit</option>
<option value="Closed">Closed</option>
<?php } ?>
<?php if ($selectuser['status'] == "Ontransit") { ?>
<option value="Open">Open</option>
<option value="Ontransit" selected>On Transit</option>
<option value="Closed">Closed</option>
<?php } ?>
<?php if ($selectuser['status'] == "Closed") { ?>
<option value="Open">Open</option>
<option value="Ontransit">On Transit</option>
<option value="Closed" selected>Closed</option>
<?php } ?>
</select>
<!--<input type="text" name="status" value="<? $selectuser['status']; ?>" class="textbox" placeholder="Status" required style="width: 100% !important;">

</div>-->
            <?php } ?>

            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                From<br />
                <input type="text" name="from_city" class="textbox"
                    value="<?= ($admin['city'] != '') ? $admin['city'] : ($selectuser['fromcity'] ?? ''); ?>"
                    style="width: 100% !important;" readonly />
            </div>
            <div class="col-lg-3 col-xl-3 col-md-4 col-6 p-2 float-left">
                To<br />
                <select name="to_city" class="select2" style="width:100%;" required>
                    <option value="">-- Select To City --</option>
                    <?php while ($val = mysqli_fetch_assoc($city)) {
                        $sel = '';
                        if ($val['city'] == ($selectuser['tocity'] ?? '')) {
                            $sel = 'selected';
                        }
                        ?>
                        <option value="<?php echo $val['city']; ?>" <? echo $sel; ?>><?php echo ucfirst($val['city']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left"><br />
                <?php if (isset($id)) { ?>
                    <input type="submit" name="updateinvoice" value="Update Invoice" class="button" />
                <?php } else { ?>
                    <input type="submit" name="addinvoice" value="Add Invoice" class="button" />
                <?php } ?>
            </div>
        </div>
    </form>
    <div id="invoiceAddDetails" class="w-100 px-1 float-left">

        <table class="table table-striped">
            <tr>
                <th>Edit</th>
                <th>Invoice #</th>
                <th>Lorry #</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>To</th>
                <th width="30%"></th>
            </tr>
            <?php $count = mysqli_num_rows($invoice);
            if (!$count) { ?>
                <tr>
                    <td align="center" colspan="8">No Invoice added today!
                </tr>
            <?php } else {
                while ($val = mysqli_fetch_assoc($invoice)) { ?>
                    <tr>
                        <td><a href="add-invoice.php?id=<?= $val['invoice_no'] ?>"><img src="images/edit.png" width="15px"></a>
                            <?php
                            $assign_stock = $obj->getConnection()->query("SELECT * FROM `assign_stock` where invoice_id='" . $val['id'] . "'");

                            $assign_stock_result = mysqli_fetch_assoc($assign_stock);
                            if (!$assign_stock_result) {
                                ?>
                                <a href="add-invoice.php?delid=<?= $val['id'] ?>"
                                    onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a>
                            <?php } ?>
                        </td>
                        <td><?= $val['invoice_no'] ?></td>
                        <td><?= $val['lorry_no'] ?></td>
                        <td><?= $val['driver_name'] ?></td>
                        <td><?= $val['driver_phone'] ?></td>
                        <td><?= $val['fromcity'] ?></td>
                        <td><?= $val['tocity'] ?></td>
                        <td width="20%"><a href="assign-invoice.php?id=<?= $val['id'] ?>"><button class="button">Assign
                                    LR</button></a>
                            <a href="assigned-invoice.php?id=<?= $val['id'] ?>"><button class="button">View LR</button></a>
                            <a target="_blank" href="print_invoice.php?ino=<?= $val['invoice_no'] ?>"><button
                                    class="button">Print
                                    Invoice</button></a>

                            <form method="post" style="float: right;">
                                <input type="hidden" name="invoiceid" value="<?php echo $val['id']; ?>">
                                <button type="submit" class="button"
                                    onclick="return confirm('Are you sure want to Transit?')">On Transit</button>
                            </form>

                        </td>
                    </tr>
                <?php }
            } ?>
        </table>
    </div>

</div>

</body>

</html>