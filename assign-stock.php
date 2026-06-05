<?php
extract($_REQUEST);

require_once "header.php";
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

$stock = $obj->getallstocks();
$invoice = $obj->getinvoicestock();

if (isset($assignstock)) {
    $obj->assignstock();
}
?>

<style>
    .assignstockli{
        background-color:#663399;
    }
    .assignstock{
        color: yellow !important;
        font-weight:bold !important;
    }
</style>

<div class="wraper" style="width:100%;">
<div id="stockdetailAssign" class="w-100 float-left p-2 py-5">

<table class="table table-striped">
<tr>
<th width="12%">LR # / Date</th>
<th>Consignor Details</th>
<th>Consignee Details</th>
<th width="5%">Item</th>
<th width="5%">Weight</th>
<th width="10%">E-Way Bill #</th>
<th width="5%">Amount</th>
<th width="8%">Pay</th>
<th width="10%">Move Stock</th>
</tr>

<?php
if (!$stock || mysqli_num_rows($stock) == 0) {
?>
    <tr><td align="center" colspan="9">No Stock Pending</td></tr>
<?php
} else {

while ($val = mysqli_fetch_assoc($stock)) {

    $date = date('d-m-Y', strtotime($val['created_on']));

    switch ($val['pay']) {
        case 1: $pay = 'To Pay'; break;
        case 2: $pay = 'Paid'; break;
        case 3: $pay = 'A/C'; break;
        default: $pay = '';
    }

    // City lookup  
    $consignorCity = $obj->getCityName($val['consignorcity']);
    $consigneeCity = $obj->getCityName($val['consigneecity']);

    // Invoice list
   

    $invoicebycity = $obj->getinvoicestockbycity($val['consigneecity']);
    
?>

<tr>
<form method="post">
<input type="hidden" name="stock" value="<?= $val['id'] ?>">

<td>
    <b><?= $val['stock_num'] ?></b> / <?= $date ?><br>

    <a href="edit-stock.php?lrno=<?= $val['stock_num'] ?>">
        <img src="images/edit.png" width="15">
    </a> &nbsp;

    <font style="color:#999999">|</font>&nbsp;

    <a href="print-stock.php?lrno=<?= $val['stock_num'] ?>" target="_blank">
        <img src="images/Print.png" width="15">
    </a>

    <a data-toggle="modal" data-target="#add_consignor_modal"
       onclick="lridappend('<?= $val['stock_num'] ?>')">
       <img src="images/delete.png" width="21" style="float:right;">
    </a>
</td>

<td>
    <b><?= $val['consignorname'] ?></b><br>
    <i><?= $consignorCity ?></i>
</td>

<td>
    <b><?= $val['consigneename'] ?></b><br>
    <i><?= $consigneeCity ?></i>
</td>

<td>
<b>
<?php
$item = explode("~~~~", $val['desc_no_of_items']);
echo array_sum($item);
?>
</b>
</td>

<td style="text-align:center;"><?= round($val['weight'], 2) ?></td>
<td><?= $val['eway_bill'] ?></td>
<td align='right'><?= $val['total'] ?></td>
<td><?= $pay ?></td>

<td>
<select name="invoice" id="invoiceAssign" required>
    <option value="">Select Invoice</option>

    <?php foreach ($invoicebycity as $key => $vals) { ?>
        <option value="<?= $key ?>"><?= $vals ?></option>
    <?php } ?>
</select>

<br>
<input type="submit" name="assignstock" class="button p-1" value="Assign">
</td>

</form>
</tr>

<?php }} ?>
</table>

</div>
</div>


<!-- DELETE LR MODAL -->
<div id="add_consignor_modal" class="modal fade">
<div class="modal-dialog">
<div class="modal-content">

<div class="modal-header">
<h4 class="modal-title">Reason For Deletion</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">
<form method="post" id="insert_form">

<div class="w-100 float-left px-2">

<div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
LR Number
<label id="lrlabel"></label>
</div>

<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
Reason<br>
<input type="hidden" name="lrid" id="lrid">
<input type="text" name="deletereason" class="textbox" id="deletereason" style="width:90%;" required>
</div>

<div class="col-lg-4 col-xl-4 col-md-10 col-12 p-2 float-left">
<br>
<input type="submit" name="insert" id="save" value="Delete LR" class="button"
       onclick="return confirm('Are you sure want to Delete LR?')">
</div>

</div>
</form>
</div>

<div class="modal-footer">
<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
</div>

</div>
</div>
</div>


<script>
function lridappend(value){
    $("#lrlabel").text(value);
    $("#lrid").val(value);
}

$('#insert_form').on("submit", function(e){
    e.preventDefault();

    $.ajax({
        url:"insert.php",
        method:"POST",
        data: $(this).serialize(),
        success:function(){
            $('#insert_form')[0].reset();
            $('#add_consignor_modal').modal('hide');
            location.reload();
        }
    });
});
</script>

</body>
</html>
