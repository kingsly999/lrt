<?
extract($_REQUEST);
error_reporting(1);
session_start();
require_once"Database/clsuser.php";


$obj=new user();
$objj=new user();
$getstock=$obj->viewcitystock($fromdate,$todate,$city,$delivery);
$getstock2=$obj->viewcitystock($fromdate,$todate,$city,$delivery);
$getstok=mysql_fetch_assoc($getstock);
$getlorry=$obj->getadminlorrydetails($city,$date,$id);
$lorry=mysql_fetch_assoc($getlorry);

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}

$date=date('d-m-Y',strtotime($getstok['created_on']));
?>
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
	 <script src="js/bootstrap.min.js"></script>
	 <script src="js/jquery-ui.min.js"></script>
	 <script src="js/myscript.js"></script>
	  <script src="js/select2.full.js"></script>
	<script src="js/select2.full.min.js"></script>
	  <script src="js/select2.min.js"></script>
	   <script src="js/select2.min_new.js"></script>
	   <script src="js/jquery.nicescroll.min.js"></script>
	   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
     <link rel="stylesheet" href="css/style.css">
	 <link rel="stylesheet" href="css/select2.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/jquery-ui.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css">

<div class="w-100  float-left" style="padding: 10px;text-align:center;">
     <div class="w-25  float-left"><b>From Date:</b> <?=$fromdate;?></div>
     <div class="w-25  float-left"><b>To Date:</b> <?=$todate;?></div>
     <div class="w-25  float-left"><b>City: </b> <?=$city;?> </div>
     <div class="w-25  float-left"><b>Status: <? if($delivery=='') { echo 'All'; } elseif($delivery=='1') { echo 'Delivery';} else { echo 'Not Delivery'; }?></b></div>
    </div>
    
<div class="wraper mt-3">
<div class="w-100  float-left  px-2">
<table class="table table-striped" style="width:100%!important;">
<tr>
<th>Date</th>
<th>LR-NO #</th>

<th>Consignor Name</th>
<th>Consignee Name</th>

<th>No of items</th>
<th style="text-align:right;width:90px;">Paid</th>
<th style="text-align:right;width:90px;">Account</th>
<th style="text-align:right;width:90px;">To Pay</th>
<th style="text-align:right;width:90px;">Received</th>
</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivedbill=0;
$val=mysql_fetch_assoc($getstock2);
do{
switch($val['pay_type']){
    case 2:
        $paid=$val['amount'];
        break;
    case 1:
        $pay=$val['amount'];
        break;
    case 3:
        $account=$val['amount'];
        break;
}
$receive=$val['received_amount'];
$getname=$obj->getconsignername($val['consignor_id']);
$getnamee=$objj->getconsigneename($val['consignee_id']);

?>
<tr style="text-align:center">
    <td><? echo date("d-m-Y", strtotime($val['stockdate']));?></td>
<td><?=$val['scode'].'-'.$val['stock_num']?></td>

<?
$num_rows = mysql_num_rows($getname);
if ($num_rows!=0) {
while($name=mysql_fetch_assoc($getname)){
?>
<td><?=$name['client_name']?></td>
<? } } else {?>
<td>-</td>

<? } 
$num_rowss = mysql_num_rows($getnamee);
if ($num_rowss!=0) {
while($namee=mysql_fetch_assoc($getnamee)){
?>
<td><?=$namee['client_name']?></td>
<? } } else {?>
<td>-</td>

<? } ?>
<td><? $items=explode("~~~~",$val['desc_no_of_items']); echo array_sum($items);?></td>
<td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td>
<td align='right'><?=($val['pay_type']==3)?$account:'-';?></td>
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>
<td align='right'><?=$val['received_amount'];?></td>
</tr>
<? if($val['pay_type']==2) {
$paidbill=$paid+$paidbill;
}
if($val['pay_type']==1) {
$paybill=$pay+$paybill;
}
if($val['pay_type']==3) {
$accountbill=$account+$accountbill;
}
$receivedbill=$receive+$receivedbill;
}while($val=mysql_fetch_assoc($getstock))?>
<tr><td colspan="4" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total </b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$accountbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$receivedbill;?></b></td>
</tr>
</table>

</div>
</div>
</body>
</html>