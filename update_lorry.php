<?php
require_once "header.php";
$obj = new user();

// Check admin session
if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Handle invoice actions
if (isset($_POST['addinvoice'])) {
    $obj->addinvoice();
}

$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];
$lno = $obj->getlno();
$name = $obj->getname();
$phn = $obj->getphone();
$invoice = $obj->getinvoicedetails();

// Fetch cities using mysqli
$cityQuery = "SELECT c.*, m.main_city FROM city m JOIN city_details c ON m.main_city = c.id";
$conn = $obj->getConnection();
$cityResult = $conn->query($cityQuery);

// Save lorry updates
if (isset($_POST['save'])) {
    $obj->updatesavelorry();
}

if (isset($_POST['saveandclose'])) {
    $obj->updatesavecloselorry();
}

// Delete invoice
if (isset($_GET['delid'])) {
    $delid = (int) $_GET['delid'];
    $stmt = $obj->conn->prepare("DELETE FROM add_invoice WHERE id = ?");
    $stmt->bind_param("i", $delid);
    $stmt->execute();
    $stmt->close();
    header("Refresh:0");
    exit;
}

// Set invoice to Ontransit
if (isset($_POST['invoiceid'])) {
    $invoiceid = (int) $_POST['invoiceid'];
    $stmt = $obj->conn->prepare("UPDATE add_invoice SET status='Ontransit', update_flag=0 WHERE id = ?");
    $stmt->bind_param("i", $invoiceid);
    $stmt->execute();
    $stmt->close();
    header("Refresh:0");
    exit;
}

// Fetch selected invoice and lorry details
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $select = $obj->select_invoice_details_id($id);
    $selectuser = $select->fetch_assoc();

    $selectlorry = $obj->select_closed_lorry($id);
    $selectlorrydetail = $selectlorry->fetch_assoc();

    $selectinvoice = $obj->select_invoice_date($id);
    $selectinvoiceresult = $selectinvoice->fetch_assoc();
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

<style>
    .closelorryli {
        background-color: #663399;
    }

    .closelorry {
        color: yellow !important;
        font-weight: bold !important;
    }
</style>

<head>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/jquery-ui.min.css">
</head>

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

</script>
<div style="width:90%; float:left; margin: 0 5%;">

    <form method="post">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($_GET['id'] ?? ''); ?>" />
        <div class="col-lg-12 col-xl-12 col-md-12 col-12 float-left px-1" style="margin-top: 20px;">

            <div class="col-lg-3 col-xl-3 col-md-3 col-3 p-1 float-left">

                <div class="col-lg-9 col-xl-9 col-md-9 col-9 p-1 float-left">
                    Invoice Date: <b class="float-right" style="text-transform: uppercase;"><?php $invoicedateformat = date("d/m/Y", strtotime($selectinvoiceresult['date']));
                    echo $invoicedateformat; ?></b>
                </div>
                <div class="col-lg-9 col-xl-9 col-md-9 col-9 p-1 float-left">
                    Date <input type="text" name="date" class="textbox date fromdate" required
                        style="width: 60% !important; float:right;" /></div>
                <div class="col-lg-9 col-xl-9 col-md-9 col-9 p-1 float-left">
                    Lorry: <b class="float-right"
                        style="text-transform: uppercase;"><?php echo $selectuser['lorry_no']; ?></b></div>
                <div class="col-lg-9 col-xl-9 col-md-9 col-9 p-1 float-left">
                    Driver: <b class="float-right"
                        style="text-transform: uppercase;"><?php echo $selectuser['driver_name']; ?></b></div>
            </div>

            <div class="col-lg-9 col-xl-9 col-md-9 col-9 p-1 float-left">
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    <b>Lorry Advance</b> <input type="text" name="advance_given" class="textbox advance_given"
                        placeholder="Advance Given" value="<?php echo $selectuser['advance_given']; ?>" required
                        style="width: 40% !important; float:right;" readonly>
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    <b>Freight Balance</b> <input type="text" name="freight_balance" class="textbox freight_balance"
                        placeholder="Freight Balance" value="<?php echo $selectuser['freight_balance']; ?>" required
                        style="width: 40% !important; float:right;" readonly>
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    Return Freight
                    <input type="number" name="return_freight" class="textbox return_freight" onkeyup="calc()"
                        value="<?php echo round($selectlorrydetail['return_freight']); ?>" required
                        style="width: 40% !important; float:right;">
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left" style="border-top: 1px dashed #666;">
                    Toll Expenses
                    <input type="number" name="toll_expense" class="textbox toll_expense" onkeyup="calc()"
                        value="<?php echo round($selectlorrydetail['toll_expense']); ?>" required
                        style="width: 40% !important; float:right;">
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    Diesel Expenses
                    <input type="number" name="diesel_expense" class="textbox diesel_expense" onkeyup="calc()"
                        value="<?php echo round($selectlorrydetail['diesel_expense']); ?>" required
                        style="width: 40% !important; float:right;">
                </div>

                <div class="col-lg-3 col-xl-3 col-md-3 col-3 p-1 float-left text-center">
                    <input type="number" name="kilometer_travel" class="textbox kilometer_travel"
                        placeholder="Kilometers" value="<?php echo round($selectlorrydetail['kilometer_travelled']); ?>"
                        onkeyup="calc()" value="" style="width: 50% !important;" /> Kms
                </div>
                <div class="col-lg-3 col-xl-3 col-md-3 col-3 p-1 float-left text-center">
                    <input type="number" name="litres_used" class="textbox litres_used" placeholder="Litres"
                        value="<?php echo round($selectlorrydetail['litres_used']); ?>" onkeyup="calc()"
                        style="width: 50% !important;" /> Ltr
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    Driver &amp; Cleaner Salary
                    <input type="number" name="cleaner_driver_salary" class="textbox cleaner_driver_salary"
                        value="<?php echo round($selectlorrydetail['cleaner_driver_salary']); ?>" onkeyup="calc()"
                        style="width: 40% !important; float:right;" />
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    Lorry Maintenance
                    <input type="number" name="lorry_maintenance" class="textbox lorry_maintenance"
                        value="<?php echo round($selectlorrydetail['lorry_maintenance']); ?>" onkeyup="calc()"
                        style="width: 40% !important; float:right;" />
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
                    Other Expenses
                    <input type="number" name="others" class="textbox others"
                        value="<?php echo round($selectlorrydetail['others']); ?>" onkeyup="calc()"
                        style="width: 40% !important; float:right;" />
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left" style="border-top: 1px dashed #666;">
                    <b>TOTAL BALANCE</b>
                    <input type="number" name="total_balance" class="textbox total_balance"
                        value="<?php echo round($selectlorrydetail['total_balance']); ?>" onkeyup="calc()"
                        style="width: 40% !important; float:right;" readonly />
                </div>
                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">&nbsp;</div>

                <div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left text-right">
                    <input type="submit" name="save" value="Save" class="button" />
                    <input type="submit" name="saveandclose" value="Save And Close"
                        onclick="return confirm('Are you sure want to close lorry?')" class="button" />
                </div>
            </div>
        </div>
    </form>
    <!-- <div id="invoiceAddDetails" class="w-100 px-1 float-left">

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
<? $count = mysql_num_rows($invoice);
if (!$count) { ?>
    <tr><td  align="center" colspan="8">No Invoice added today!</tr>
<? } else {
    while ($val = mysql_fetch_assoc($invoice)) { ?>
<tr>
<td><a href="add-invoice.php?id=<?= $val['invoice_no'] ?>"><img src="images/edit.png" width="15px"></a>
<?php
                $assign_stock = mysql_query("SELECT * FROM `assign_stock` where invoice_id='" . $val['id'] . "'");

                $assign_stock_result = mysql_fetch_assoc($assign_stock);
                if ($assign_stock_result == '') {
                    ?>
<a href="add-invoice.php?delid=<?= $val['id'] ?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a>
<?php } ?>
</td>
<td><?= $val['invoice_no'] ?></td>
<td><?= $val['lorry_no'] ?></td>
<td><?= $val['driver_name'] ?></td>
<td><?= $val['driver_phone'] ?></td>
<td><?= $val['fromcity'] ?></td>
<td><?= $val['tocity'] ?></td>
<td width="20%"><a href="assign-invoice.php?id=<?= $val['id'] ?>"><button class="button" >Assign LR</button></a>
<a href="assigned-invoice.php?id=<?= $val['id'] ?>"><button class="button" >View LR</button></a>
<a target="_blank" href="print_invoice.php?ino=<?= $val['invoice_no'] ?>"><button class="button" >Print Invoice</button></a>

<form method="post" style="float: right;">
<input type="hidden" name="invoiceid" value="<?php echo $val['id']; ?>">
<button type="submit" class="button" onclick="return confirm('Are you sure want to Transit?')">On Transit</button>
</form>

</td>
</tr>
<? }
} ?>
</table>
</div> -->

</div>

</body>

</html>
<script>
    function calc() {

        var advance = $(".advance_given").val();
        if (advance == '') {
            advance = 0;
        }
        var freightbalance = $(".freight_balance").val();
        if (freightbalance == '') {
            freightbalance = 0;
        }
        var returnfreight = $(".return_freight").val();
        if (returnfreight == '') {
            returnfreight = 0;
        }
        var toll_expense = $(".toll_expense").val();
        if (toll_expense == '') {
            toll_expense = 0;
        }
        var diesel_expense = $(".diesel_expense").val();
        if (diesel_expense == '') {
            diesel_expense = 0;
        }
        //var kilometer_travel=$(".kilometer_travel").val();
        //var litres_used=$(".litres_used").val();
        var cleaner_driver_salary = $(".cleaner_driver_salary").val();
        if (cleaner_driver_salary == '') {
            cleaner_driver_salary = 0;
        }
        var lorry_maintenance = $(".lorry_maintenance").val();
        if (lorry_maintenance == '') {
            lorry_maintenance = 0;
        }
        var others = $(".others").val();
        if (others == '') {
            others = 0;
        }
        var calculationaddition = parseFloat(advance) + parseFloat(freightbalance) + parseFloat(returnfreight);
        var calculationminus = parseFloat(toll_expense) + parseFloat(diesel_expense) + parseFloat(cleaner_driver_salary) + parseFloat(lorry_maintenance) + parseFloat(others);
        var totalbalance = parseFloat(calculationaddition) - parseFloat(calculationminus);
        $(".total_balance").val(totalbalance);


    }   
</script>