<?php
extract($_REQUEST);

require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

$stock = $obj->getinvoicestocksassign($id);

// Fetch invoice details safely
$mysqli = $obj->getConnection();  // Assuming your user class has $conn
$stmt = $mysqli->prepare("SELECT * FROM add_invoice WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$invoice = $result->fetch_assoc();
$inno = $invoice['invoice_no'];
$lno = strtoupper($invoice['lorry_no']);
$dname = strtoupper($invoice['driver_name']);
$dphone = $invoice['driver_phone'];
$to = $invoice['tocity'];
$from = $invoice['fromcity'];

$invoiceStock = $obj->getinvoicestock();

// Handle stock assignment
if (isset($_POST['submit_stock'])) {
    $checkbox = $_POST['check'] ?? [];
    $ldate = date('Y-m-d');

    $admin_id = $_SESSION['adminid'] ?? 1;

    foreach ($checkbox as $stock_id) {
        if ($stock_id != 0) {
            // Assign stock to invoice
            $stmt = $mysqli->prepare("INSERT INTO assign_stock(stock_id, invoice_id, assigned_date, lorry_id) VALUES (?, ?, ?, 0)");
            $stmt->bind_param("iis", $stock_id, $id, $ldate);
            $stmt->execute();

            // Fetch LR number for tracking
            $lr_stmt = $mysqli->prepare("SELECT CONCAT(code, stock_num) AS full_lr FROM stock WHERE id = ?");
            $lr_stmt->bind_param("i", $stock_id);
            $lr_stmt->execute();
            $lr_result = $lr_stmt->get_result()->fetch_assoc();
            
            if ($lr_result) {
                // Insert ORDER_CONFIRMED tracking event
                $lr_number = $lr_result['full_lr'];
                $location = "Booking Office";
                $tracking_stmt = $mysqli->prepare("INSERT INTO tracking_events (lr_number, event_type, location_name, scanned_by) VALUES (?, 'ORDER_CONFIRMED', ?, ?)");
                $tracking_stmt->bind_param("ssi", $lr_number, $location, $admin_id);
                $tracking_stmt->execute();
            }
        }
    }
    echo "<script>window.location='add-invoice.php';</script>";
    exit;
}
?>

<style>
    .invoiceli {
        background-color: #663399;
    }

    .invoice {
        color: yellow !important;
        font-weight: bold !important;
    }

    .checkmark {
        position: absolute;
        top: 0;
        left: 0;
        height: 25px;
        width: 25px;
        background-color: #eee;
    }
</style>

<div class="wraper" style="width:100%; float:left;">
    <b class="pl-4">Invoice Number: </b><?= htmlspecialchars($inno) ?>
    <b class="pl-4">Lorry Number: </b><?= htmlspecialchars($lno) ?>
    <b class="pl-4">Driver Name: </b><?= htmlspecialchars($dname) ?>
    <b class="pl-4">Driver Phone No: </b><?= htmlspecialchars($dphone) ?>
    <b class="pl-4">From </b><?= htmlspecialchars($from) ?> <b class="p-2">-</b> <?= htmlspecialchars($to) ?>
</div>

<div id="stockdetailAssign" class="w-100 float-left p-2" style="padding-top:50px;">
    <label id="labelcount" style="display:none; font-size:18px; color:#663399;"></label>

    <?php $count = mysqli_num_rows($stock); ?>
    <?php if (!$count): ?>
        <table class="table table-striped">
            <tr>
                <td align="center" colspan="8">No Stock Pending</td>
            </tr>
        </table>
    <?php else: ?>
        <form method="post">
            <table class="table table-striped">
                <tr>
                    <th width="35"></th>
                    <th width="15%">LR # / Date</th>
                    <th>Consignor Details</th>
                    <th>Consignee Details</th>
                    <th width="5%">Item</th>
                    <th width="10%">E-Way Bill #</th>
                    <th width="5%">Amount</th>
                    <th width="5%">Payment</th>
                </tr>

                <?php while ($val = mysqli_fetch_assoc($stock)):
                    $date = date('d-m-Y', strtotime($val['created_on']));
                    $pay = match ($val['pay']) {
                        1 => 'To Pay',
                        2 => 'Paid',
                        3 => 'A/C',
                        default => 'Unknown'
                    };

                    $consignorcity = mysqli_fetch_assoc($obj->selectcity($val['consignorcity']));
                    $consigneecity = mysqli_fetch_assoc($obj->selectcity($val['consigneecity']));
                    $itemCount = array_sum(explode("~~~~", $val['desc_no_of_items']));
                    ?>
                    <tr>
                        <td align="center">
                            <input type="checkbox" name="check[]" class="inputtypecheckbox" value="<?= $val['id'] ?>"
                                onclick="updateCheckboxCount()" style="height:25px;width:25px;background-color:#eee;">
                        </td>
                        <td><?= htmlspecialchars($val['stock_num']) ?> / <?= $date ?></td>
                        <td><b><?= htmlspecialchars($val['consignorname']) ?></b><br /><i><?= htmlspecialchars($consignorcity['city']) ?></i>
                        </td>
                        <td><b><?= htmlspecialchars($val['consigneename']) ?></b><br /><i><?= htmlspecialchars($consigneecity['city']) ?></i>
                        </td>
                        <td><b><?= $itemCount ?></b></td>
                        <td><?= htmlspecialchars($val['eway_bill']) ?></td>
                        <td align="right"><?= htmlspecialchars($val['total']) ?></td>
                        <td><?= $pay ?></td>
                    </tr>
                <?php endwhile; ?>

                <tr>
                    <td colspan="8" align="center">
                        <input type="submit" name="submit_stock" value="Submit" class="button">
                    </td>
                </tr>
            </table>
        </form>
    <?php endif; ?>
</div>

<script>
    function updateCheckboxCount() {
        let count = 0;
        document.querySelectorAll(".inputtypecheckbox").forEach(cb => { if (cb.checked) count++; });
        let label = document.getElementById("labelcount");
        label.textContent = "LR Count: " + count;
        label.style.display = count > 0 ? "block" : "none";
    }
</script>
</body>

</html>