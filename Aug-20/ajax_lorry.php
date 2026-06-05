<?
error_reporting(1);
session_start();
require_once"Database/clsuser.php";
$obj=new user();
extract($_REQUEST);

if($action=='getlorrydet') {
	$sq3=mysql_query("select ass.*,st.*,cd.client_name as consignorname,cd.client_address as consignoraddress,cdd.client_name as consigneename,cdd.client_address as consigneeaddress from assign_stock ass left outer join stock st on st.id=ass.stock_id left join client_details cd on st.consignor_id=cd.id left join client_details cdd on st.consignee_id=cdd.id where st.stock_num=$id and ass.lorry_id=$lid");
		
if(mysql_num_rows($sq3)==0)
	{
	$loor=$obj->getlorrydet2($lid);
	while($lor=mysql_fetch_array($loor)){
			 $lorry=$lor['id'];
	}
	$st=$obj->getstockdetailsbylrno($id);
		while($sto=mysql_fetch_array($st)){
			 $stock=$sto['id'];
		}	
		if($stock){
 	$bar=$obj->insertstock($stock,$lid);
		}
	
		$sql=$obj->getlorrystatusbyid($lid);
	
	?>
	<div class="w-100 float-left">
<table class="table table-striped" align="center" style="width:80% !important;">
<tr>
<th>Stock #</th>
<th>Consignor Name</th>
<th>Consignee Name</th>
<th>Weight (Kg)</th>
<th>E-Way #</th>
<th>Amount (Rs.)</th>
</tr><?$count=mysql_num_rows($sql);
if(!$count){?>
	<tr><td  align="center" colspan="6">No Stocks assigned for this lorry!</tr>
<?}else{ 
while($val=mysql_fetch_assoc($sql)){?>
<tr>
<td><?=$val['stock_num']?></td>
<td><?=$val['consignorname']?><br/><?=$val['consignoraddress']?></td>
<td><?=$val['consigneename']?><br/><?=$val['consigneeaddress']?></td>
<td><?=$val['weight']?></td>
<td><?=$val['eway_bill']?></td>
<td><?=$val['amount']?></td>
<?

$am=$val['amount']+$am;
?>
</tr>
<?}}?>
<tr><td colspan="5">Total Amount</td><td><b><?=$am;?></b></td></tr>
</table></div>
<? 
}
 else{ 
 if($lid){
 $sql=$obj->getlorrystatusbyid($lid);
 ?>
	<div class="w-100 float-left">
<table class="table table-striped">
<tr>
<th>Stock #</th>
<th>Consignor Name</th>
<th>Consignee Name</th>
<th>Weight (Kg)</th>
<th>E-Way #</th>
<th>Amount (Rs.)</th>
</tr><?$count=mysql_num_rows($sql);
if(!$count){?>
	<tr><td  align="center" colspan="6">No Stocks assigned for this lorry!</tr>
<?}else{ 
while($val=mysql_fetch_assoc($sql)){?>
<tr>
<td><?=$val['stock_num']?></td>
<td><?=$val['consignorname']?></td>
<td><?=$val['consigneename']?></td>
<td><?=$val['weight']?></td>
<td><?=$val['eway_bill']?></td>
<td><?=$val['amount']?></td>
<?

$am=$val['amount']+$am;
?>
</tr>
<?}}?>
<tr><td colspan="5">Total Amount</td><td><b><?=$am;?></b></td></tr>
</table></div>
<?
 }
 }
}

if ($action=='useraccount') {
	$add=$sum+$total;
	echo $add;
}

?>