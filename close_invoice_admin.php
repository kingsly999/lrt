<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

if (isset($addinvoice)) {
    $obj->addinvoice();
}

$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];
$invoice = $obj->getadmintransitinvoicedetails();

if (isset($updateinvoice)) {
    $obj->updateinvoice($id);
}

if (isset($_GET['delid'])) {
    $delid = intval($_GET['delid']);
    $obj->getConnection()->query("DELETE FROM add_invoice WHERE id='$delid'");
    header("Refresh:0");
    exit;
}

if (isset($_POST['invoiceid'])) {
    $invoiceid = intval($_POST['invoiceid']);
    $obj->getConnection()->query("UPDATE add_invoice SET status='Ontransit' WHERE id='$invoiceid'");
    header("Refresh:0");
    exit;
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

<div style="width:98%; float:left; margin: 0 1%;">

    <div id="invoiceAddDetails" class="w-100 px-1 float-left">

        <table class="table table-striped">
            <tr>
                <th>Delete</th>
                <th>Invoice #</th>
                <th>Lorry #</th>
                <th>Driver Name</th>
                <th>Driver Phone</th>
                <th>From</th>
                <th>To</th>
                <th width="30%"></th>
            </tr>
            <?php
            $count = mysqli_num_rows($invoice);
            if (!$count): ?>
                <tr>
                    <td align="center" colspan="8">No Invoice added today!</td>
                </tr>
            <?php else:
                while ($val = mysqli_fetch_assoc($invoice)): ?>
                    <tr>
                        <td>
                            <?php
                            $assign_stock = $obj->getConnection()->query(
                                "SELECT * FROM assign_stock WHERE invoice_id='" . intval($val['id']) . "'"
                            );
                            $assign_stock_result = mysqli_fetch_assoc($assign_stock);
                            if (!$assign_stock_result): ?>
                                <a href="add-invoice.php?delid=<?= intval($val['id']) ?>"
                                    onclick="return confirm('Are you sure want to delete?')">
                                    <img src="images/delete.png">
                                </a>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($val['invoice_no']) ?></td>
                        <td><?= htmlspecialchars($val['lorry_no']) ?></td>
                        <td><?= htmlspecialchars($val['driver_name']) ?></td>
                        <td><?= htmlspecialchars($val['driver_phone']) ?></td>
                        <td><?= htmlspecialchars($val['fromcity']) ?></td>
                        <td><?= htmlspecialchars($val['tocity']) ?></td>
                        <td width="20%">
                            <a target="_blank" href="close_invoice_view.php?ino=<?= intval($val['invoice_no']) ?>">
                                <button class="button">Close Invoice</button>
                            </a>
                        </td>
                    </tr>
                <?php endwhile;
            endif; ?>
        </table>

    </div><!-- /#invoiceAddDetails -->

</div>

</body>

</html>