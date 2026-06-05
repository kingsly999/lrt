<?php
require_once "header.php";
require_once "Database/clsuser.php";

session_start();
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// ============================
// ADD / UPDATE FLOW
// ============================

// Add invoice
if (isset($_POST['addinvoice'])) {
    $obj->addinvoice($_POST);
    header("Location: add-invoice.php");
    exit;
}

// Update invoice (based on invoice_no – OLD FLOW)
if (isset($_POST['updateinvoice']) && isset($_POST['invoice_no'])) {
    $obj->updateinvoice($_POST['invoice_no'], $_POST);
    header("Location: add-invoice.php");
    exit;
}

// Set On-Transit
if (isset($_POST['invoiceid'])) {
    $obj->setInvoiceOnTransit($_POST['invoiceid'], $_POST['advance_given'], $_POST['freight_charges']);
    header("Location: add-invoice.php");
    exit;
}

// Delete invoice (by ID – old logic)
if (isset($_GET['delid'])) {
    $obj->deleteInvoice($_GET['delid']);
    $deleted_invno = isset($_GET['invno']) ? $_GET['invno'] : '';
    if ($deleted_invno) {
        echo "<script>alert('Deleted invoice#$deleted_invno'); window.location='add-invoice.php';</script>";
    } else {
        header("Location: add-invoice.php");
    }
    exit;
}

// ============================
// FETCH DEFAULT DATA
// ============================

$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];
$lno = $obj->getlno();
$name = $obj->getname();
$phn = $obj->getphone();
$invoice = $obj->getinvoicedetails() ?: [];
$cityList = $obj->getCities() ?: [];

// ============================
// EDIT MODE (OLD FLOW)
// -> GET VALUE USING invoice_no
// ============================

$selectuser = null;
if (isset($_GET['id'])) {
    // id = invoice_no (old system flow)
    $select = $obj->select_invoice_details($_GET['id']);
    $selectuser = $select ? $select->fetch_assoc() : null;
}

?>
<!-- HTML remains same -->
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/jquery-ui.min.css">
<style>
    .invoiceli {
        background-color: #663399;
    }

    .invoice {
        color: yellow !important;
        font-weight: bold !important;
    }

    .select2-drop {
        width: 184px !important;
    }

    .button {
        padding: 5px 10px;
        margin: 2px;
    }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(function () {
        $(".fromdate").change(function () {
            $.post('ajax_data.php', { date: $(this).val(), action: 'getinvoicebydate' }, function (response) {
                $('#invoiceAddDetails').html(response);
            });
        });
    });
</script>

<div style="width:98%; float:left; margin:0 1%;">

    <form method="post">
        <div class="col-lg-12 float-left px-2">

            <div class="col-lg-2 float-left p-2">
                Date<br />
                <input type="text" name="date" class="textbox date fromdate" value="<?= $selectuser['date'] ?? '' ?>"
                    style="width:100%;" required>
            </div>

            <div class="col-lg-3 float-left p-2">
                Lorry Number<br />
                <input type="text" name="lorryno" class="textbox" value="<?= $selectuser['lorry_no'] ?? '' ?>"
                    placeholder="Lorry Number" style="width:100%; text-transform:uppercase;" required>
            </div>

            <div class="col-lg-3 float-left p-2">
                Driver Name<br />
                <input type="text" name="driver_name" class="textbox" value="<?= $selectuser['driver_name'] ?? '' ?>"
                    placeholder="Driver Name" style="width:100%; text-transform:uppercase;" required>
            </div>

            <div class="col-lg-3 float-left p-2">
                Driver Phone<br />
                <input type="number" name="phone" class="textbox" value="<?= $selectuser['driver_phone'] ?? '' ?>"
                    placeholder="Driver Phone" style="width:100%;" required>
            </div>

            <div class="col-lg-3 float-left p-2">
                From<br />
                <input type="text" name="from_city" class="textbox"
                    value="<?= htmlspecialchars($admin['city'] ?? $selectuser['fromcity'] ?? '') ?>" readonly
                    style="width:100%;">
            </div>

            <div class="col-lg-3 float-left p-2">
                To<br />
                <select name="to_city" class="select2" style="width:100%;" required>
                    <option value="">Select To City</option>
                    <?php foreach ($cityList as $c):
                        $sel = ($selectuser && $selectuser['tocity'] == $c['city']) ? 'selected' : '';
                        ?>
                        <option value="<?= htmlspecialchars($c['city']) ?>" <?= $sel ?>>
                            <?= ucfirst(htmlspecialchars($c['city'])) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-lg-2 float-left p-2"><br />
                <!-- IMPORTANT: use invoice_no for updating -->
                <input type="hidden" name="invoice_no" value="<?= $selectuser['invoice_no'] ?? '' ?>">

                <?php if ($selectuser): ?>
                    <input type="submit" name="updateinvoice" value="Update Invoice" class="button">
                <?php else: ?>
                    <input type="submit" name="addinvoice" value="Add Invoice" class="button">
                <?php endif; ?>
            </div>

        </div>
    </form>

    <!-- ============================ -->
    <!-- Invoice Table                -->
    <!-- ============================ -->

    <div id="invoiceAddDetails" class="w-100 px-1 float-left">

        <table class="table table-striped">
            <tr>
                <th>Edit</th>
                <th>Invoice #</th>
                <th>LRs</th>
                <th>Lorry #</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>To</th>
                <th>Actions</th>
            </tr>

            <?php if (empty($invoice)): ?>
                <tr>
                    <td colspan="9" align="center">No Invoice added today!</td>
                </tr>

            <?php else:
                foreach ($invoice as $val): ?>
                    <tr>
                        <td>
                            <!-- OLD FLOW: edit using invoice_no -->
                            <a href="add-invoice.php?id=<?= $val['invoice_no'] ?>">
                                <img src="images/edit.png" width="15px">
                            </a>

                            <?php if (!$obj->hasAssignedStock($val['id'])): ?>
                                <a href="add-invoice.php?delid=<?= $val['id'] ?>&invno=<?= $val['invoice_no'] ?>"
                                    onclick="return confirm('Are you sure want to delete?')">
                                    <img src="images/delete.png">
                                </a>
                            <?php endif; ?>
                        </td>

                        <td><?= $val['invoice_no'] ?></td>

                        <td><?= count($obj->getinstocks($val['id']) ?? []) ?></td>

                        <td style="text-transform:uppercase;"><?= $val['lorry_no'] ?></td>
                        <td style="text-transform:uppercase;"><?= $val['driver_name'] ?></td>
                        <td><?= $val['driver_phone'] ?></td>
                        <td><?= $val['fromcity'] ?></td>
                        <td><?= $val['tocity'] ?></td>

                        <td width="38%">
                            <a href="assign-invoice.php?id=<?= $val['id'] ?>"><button class="button">Assign LR</button></a>
                            <a href="assigned-invoice.php?id=<?= $val['id'] ?>"><button class="button">View LR</button></a>
                            <a target="_blank"
                                href="print_invoice.php?ino=<?= $val['invoice_no'] ?>&userid=<?= $_SESSION['adminid'] ?>"><button
                                    class="button">Print Invoice</button></a>
                            <a target="_blank" href="assign_lr.php?id=<?= $val['id'] ?>"><button
                                    class="button">Barcode</button></a>
                            <form method="post" style="float:right;">
                                <input type="hidden" name="advance_given" value="<?= $val['advance_given'] ?>">
                                <input type="hidden" name="freight_charges" value="<?= $val['freight_charges'] ?>">
                                <input type="hidden" name="invoiceid" value="<?= $val['id'] ?>">
                                <button type="submit" class="button"
                                    onclick="return confirm('Are you sure want to Transit?')">On Transit</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>

        </table>
    </div>

</div>