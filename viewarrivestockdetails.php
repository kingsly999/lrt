<?
extract($_REQUEST);
require_once"header.php";
extract($_REQUEST);
$obj=new user();
$objj=new user();
$getstock=$obj->getadminlorrydetailsview($id);
$getstok=mysql_fetch_assoc($getstock);
$getlorry=$obj->getadminlorrydetails($city,$date,$id);
$lorry=mysql_fetch_assoc($getlorry);

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$date=date('d-m-Y',strtotime($getstok['created_on']));
?>
<div class="w-100  float-left  m-2">
     <div class="w-25  float-left"><b>Date</b> <?=$date;?></div>
     <div class="w-25  float-left"><b>Lorry</b> <?=$getstok['lorry_no'];?></div>
     <div class="w-25  float-left"><b>Name</b> <?=$getstok['driver_name'];?></div>
     <div class="w-25  float-left"><b>Phone</b> <?=$getstok['driver_phone'];?></div>
    </div>
<div class="wraper">
<div class="w-100  float-left  px-2">
<table class="table table-striped">
<tr>
<th>LR-NO #</th>
<th>Consigner Name</th>
<th>Consignee Name</th>

<th>Eway Bill</th>
<!--th style="text-align:right;width:90px;">Paid</th-->
<th style="text-align:right;width:90px;">To Pay</th>
<th>Received Amount</th>
<th>Edit</th>
</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivebill=0;

//while($val=mysql_fetch_assoc($getstock)){
 //  foreach($getstok as $val){ 
 $val=$getstok;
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
$getname=$obj->getconsignername($val['consignor_id']);
$getnamee=$objj->getconsigneename($val['consignee_id']);

?>

<tr>
<td><?=$val['code'].' '.$val['stock_num']?></td>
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
<td><?=$val['eway_bill']?></td>
<!--td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td-->
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>
<td align='right'><? $receivedamount=$val['received_amount']; echo ($receivedamount)?$receivedamount:'-';?></td>
<td><a href="updatereceivedamount.php?lrno=<?=$val['stock_num'];?>&id=<?=$id ?>&code=<?=$val['code']?>"><img src="images/edit.png" height="20"/></a></td>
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
$receivebill=$receivedamount+$receivebill;
//}?>
<tr><td colspan="3" style="border-top: 1px solid #333;"></td>
<td style="border-top: 1px solid #333;"><b>Total </b></td>
<!--td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td-->
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$receivebill;?></b></td><td style="border-top: 1px solid #333;"></td></tr>
</table>

</div>
</div>
</body>
</html>