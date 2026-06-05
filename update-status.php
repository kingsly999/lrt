<?php
extract($_REQUEST);

require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

// Fetch stock list (make sure getstocksdeli returns mysqli_result OR array)
$stock = $obj->getstocksdeli();
?>

<body>
<div class="wraper" style="width:100%;">

<div id="stockdetailAssign" class="w-100 float-left p-2 py-5">
<table class="table table-striped">
<tr>
    <th width="12%">LR # / Date</th>
    <th>Consignee Details</th>
    <th>Consignor Details</th>
    <th width="5%">Item</th>
    <th width="5%">Weight</th>
    <th width="10%">E-Way Bill #</th>
    <th width="5%">Amount</th>
    <th width="13%">Payment Mode</th>
    <th></th>
</tr>

<?php  
// If result is mysqli_result
if ($stock && mysqli_num_rows($stock) > 0) {

    while ($val = mysqli_fetch_assoc($stock)) {

        $date = date('d-m-Y', strtotime($val['created_on']));

        // Payment mode mapping
        $pay = match ($val['pay']) {
            1 => 'To Pay',
            2 => 'Paid',
            3 => 'A/C',
            default => 'Unknown'
        };

        // Calculate items
        $itemPieces = explode("~~~~", $val['desc_no_of_items']);
        $items = array_sum($itemPieces);
?>
    <tr>
        <input type="hidden" name="stock" value="<?= $val['id'] ?>">

        <td><b><?= $val['stock_num'] ?></b><br><?= $date ?></td>

        <td><b><?= $val['consignorname'] ?></b><br><i><?= $val['consignorcity'] ?></i></td>

        <td><b><?= $val['consigneename'] ?></b><br><i><?= $val['consigneecity'] ?></i></td>

        <td><b><?= $items ?></b></td>

        <td style="text-align:center;"><?= round($val['weight'], 2) ?></td>

        <td><?= $val['eway_bill'] ?></td>

        <td align="right"><?= $val['amount'] ?></td>

        <td><?= $pay ?></td>

        <td>
            <a href="statuslrno.php?searchlrno=<?= $val['stock_num'] ?>">
                <button class="button p-1">Update Status</button>
            </a>
        </td>
    </tr>

<?php  
    } // end while

} else { 
?>
    <tr>
        <td align="center" colspan="9">No Stock Pending</td>
    </tr>
<?php  
} 
?>
</table>
</div>
</div>
</body>
