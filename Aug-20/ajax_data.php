<?
error_reporting(1);
session_start();
require_once"Database/clsuser.php";
$obj=new user();
$objj=new user();
extract($_REQUEST);

if($action=='getstockdate'){	
	$lorry=$obj->getlorrybydate($date);
	$stock=$obj->getstockbydate($date);
	?>

<table class="table table-striped">
<tr>
<th>LR #</th>
<th>Consignor Details</th>
<th>Consignee Details</th>
<th>Weight</th>
<th>E-Way Bill #</th>
<th>Amount</th>
<th>Move Stock</th>
</tr>
<? while($val=mysql_fetch_assoc($stock)){?>

<tr>


<td><?=$val['stock_num'] ?></td>
<td><?=$val['consignorname']?><br/><?=$val['consignoraddress']?></td>
<td><?=$val['consigneename']?><br/><?=$val['consigneeaddress']?></td>
<td><?=$val['weight']?></td>
<td><?=$val['eway_bill']?></td>
<td><?=$val['amount']?></td>
<td><form method="post" action="assign-stock.php"><input type="hidden" name="date" id="hiddate" value="" />
<input type="hidden" name="stock" value="<?=$val['id']?>"><select name="lorry" id="lorryAssign"  REQUIRED>
<option value="">Select Lorry</option>
<?foreach($lorry as $key=>$val){
echo "<option value=".$key.">".$val." </option>";	
}?>
</select> <input type="submit" name="assignstock" class="button p-1" value="Assign" />  </form></td>

</tr>

<?}?>
</table>
	<?
}
if($action=='getlorrydet'){
	$lorry=$obj->getlorrydet2($id);

	?>
	<div class="w-100 float-left">
		
<table class="table table-striped">
<tr>
<th>lorry no</th>
<th>Driver Name</th>
<th>Driver phone</th>
<th>From </th>
<th>To</th>
</tr>
<? while($val=mysql_fetch_assoc($lorry)){?>

<tr>
<td><?=$val['lorry_no'];?></td>
<td><?=$val['driver_name'];?></td>
<td><?=$val['driver_phone'];?></td>
<td><?=$val['from'];?></td>
<td><?=$val['to'];?></td>
<? }
 ?>
</div>
<? } 
if($action=='citystatus'){ 
$city=$obj->citylist($fromdate,$todate,$deliverystatus);
?>
City<br/>
<select name="city" id="city" onchange="citystock()" class="select2" style="width:95%;height:45px!important">
<option value="0">Select city</option>
<?php while($val=mysql_fetch_assoc($city)){?>
<option value="<?php echo $val['client_city']; ?>"><?php echo ucfirst($val['client_city']); ?></option>

<?php } ?>
</select> 


<? }
if($action=='getlorrydate'){
	$am=0;
  
	$sql=$obj->getlorrybydate($date);

	foreach($sql as $key=>$val){
		$str[]=$key."~~~".$val;
	
	}
   
	echo json_encode($str);
}
if($action=='getstockdetailsAssign'){
	$sql=$obj->getstockbyid($id);
	$row = mysql_fetch_row($sql);
	$consigorname=$row[0];
	$consigeename=$row[1];
	$amount=$row[2];
	$weight=$row[3];
	$result=$row[0].'~~~'.$row[1].'~~~'.$row[2].'~~~'.$row[3];
	echo json_encode($result);
}
if($action=='getlorrystatus'){
	$sql=$obj->getlorrystatusbyid($id);
	$sqlcity=$obj->getlorrystatusbyid($id);
	$sqll=$obj->getlorrystatusbyidcity($id);
	$sql2=$obj->getlorrybyid($id);
		$cityname=$obj->getlorryorder($id);
	$cityorder=mysql_fetch_assoc($cityname);

    $citiesvalue=explode(",",$cityorder['sequence']);
   
     $lr=$id;
     
	?>
	<div class="w-100 float-left " id="lorrystockdata">
	<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left"><b><?=$sql2['from']?>  - <?=$sql2['to']?></b> </div>
	<div class="col-lg-9 col-xl-9 col-md-6 col-12 p-2 float-left">Driver: <b><?=$sql2['driver_name']?> - <i>(<?=$sql2['driver_phone']?>)</i></b> </div>
	<? while($val=mysql_fetch_assoc($sqlcity)){ 
	$city[]=$val['city'];
	}

	$city=array_unique($city);
	$cities=array_values($city);
		$cit=array_values($city);
	
	$cityname=implode(",",$cities);
	echo '<form method="post">';
	for($i=0;$i<count($cities);$i++){
	    echo '<div style="width:100%;float:left;"><div style="width:20%;float:left;">'.$cities[$i].'<input type="hidden" name="citiesname[]" value="'.$cities[$i].'" /></div><div style="width:30%;float:left;"><input type="text" name="orderbox[]" value=""  /></div></div><br/>';
	}
	if($cityorder['status']==0){
	    $open='checked';
	} else {
	    $close='checked';
	}
	echo '<input type="hidden" name="lorryid" value="'.$id.'" /><input type="radio" style="margin-left:20%;" name="status" value="0" '.$open.' >&nbsp;Open&nbsp;<input type="radio" name="status" value="1"'.$close.' >&nbsp;Close<br/><input type="submit" name="arrange" value="submit"/></form>';
	?>
</div><?		

}
if($action=='getlorrydetailsbydate'){
	$lorry=$obj->getlorrydetailsbydate($date);?>
	<table class="table table-striped">
<tr>
<th>Lorry #</th>
<th>Driver Name</th>
<th>Driver Phone</th>
<th>From</th>
<th>To</th>
</tr>
<? $count=mysql_num_rows($lorry);
if(!$count){?>
	<tr><td  align="center" colspan="5">No Lorry added for this date!</tr>
<?}else{ 
while($val=mysql_fetch_assoc($lorry)){?>
<tr>
<td><?=$val['lorry_no']?></td>
<td><?=$val['driver_name']?></td>
<td><?=$val['driver_phone']?></td>
<td><?=$val['from']?></td>
<td><?=$val['to']?></td>
</tr>
<?}?>

</table>
<?}}
if($action=='getinvoicebydate'){
	$invoice=$obj->getinvoicebydate($date);?>
<table class="table table-striped">
<tr>
<th>Invoice #</th>
<th>Lorry #</th>
<th>Driver Name</th>
<th>Driver Phone</th>
<th>From</th>
<th>To</th>
<th></th>
</tr>
<?$count=mysql_num_rows($invoice);
if(!$count){?>
	<tr><td  align="center" colspan="5">No Invoice added for this date!</tr>
<?}else{ 
while($val=mysql_fetch_assoc($invoice)){?>
<tr>
<td><?=$val['invoice_no']?></td>
<td><?=$val['lorry_no']?></td>
<td><?=$val['driver_name']?></td>
<td><?=$val['driver_phone']?></td>
<td><?=$val['fromcity']?></td>
<td><?=$val['tocity']?></td>
<td width="20%">
<a target="_blank" href="print_invoice.php?ino=<?=$val['invoice_no']?>&userid=<?php echo $_SESSION["adminid"];?>"><button class="button" >View / Print LR</button></a>
</td>
</tr>
<?}}?>
</table>
<?}
if($action=='account'){
    
	$cityuser=$obj->filteruser($city,$fromdate,$todate,$consignor);

	?>
	<form method="post">
	<table class="table table-striped" style="width:90% !important;" align="center">
<tr>
    <th width=10%>Date</th>
<th width=10%>LR-NO #</th>

<? //if (!is_numeric($consignor)) { ?>
<th>Consignor Name</th>
<? //} ?>
<th>Consignee Name</th>

<? //if (is_numeric($consignor)) { ?>
<th>Description</th>
<? //} ?>
<th style="text-align:center;">No Of Items</th>
<th>Weight</th>
<th width=10%>Rate</th>
<input type="hidden" name="city" onkeyup="totalrate()" value="<?=$city?>">
<input type="hidden" name="fromdate" onkeyup="totalrate()" value="<?=$fromdate?>">
<input type="hidden" name="todate" onkeyup="totalrate()" value="<?=$todate?>">
<input type="hidden" name="consignor" onkeyup="totalrate()" value="<?=$consignor?>">
</tr>
<? $count=mysql_num_rows($cityuser);
$total=$count*(5);

if(!$count){?>
	<tr><td  align="center" colspan="5">No consignee added for this date!</tr>
<?}else{ 
	$j=1;
while($val=mysql_fetch_assoc($cityuser)){
	$lrdate=date("d-m-Y",strtotime($val['created_on']));
	$box=explode('~~~~',$val['desc_no_of_items']);
	$desc=explode('~~~~',$val['desc_names']);
	$consigneeid=$val['consignee_id'];
	$consignorid=$val['consignor_id'];
	$consignee=mysql_fetch_assoc(mysql_query("select client_name from client_details where id='$consigneeid' "));
		$consignorr=mysql_fetch_assoc(mysql_query("select client_name from client_details where id='$consignorid' "));
	?>
<tr>
<input type="hidden" id="total" value="<? echo $total; ?>">
<td><?=$lrdate;?></td>
<td><?=$val['code'].' '.$val['stock_num']?></td>
	
<? //if (!is_numeric($consignor)) { ?>
<td><?=$consignorr['client_name']?></td>
<? //}?>
<td><?=$consignee['client_name']?></td>
<? //if (is_numeric($consignor)) { ?>
<td><? //for ($i=0;$i<count($desc);$i++) { echo $desc[$i].'<br/>'; }?><? echo implode("~~~~",$desc);?></td>
<? //} ?>
<td style="text-align:center;"><? //for ($i=0;$i<count($box);$i++) { echo $box[$i].'<br/>'; } ?><!--b style="border-top: 1px solid #333;"--><? echo array_sum($box); ?></b></td>

<input type="hidden" name="code[]" value="<? echo $val['stock_num']; ?>">
<td><? echo $val['weight'];?></td>
<td><input type="text" name="rate[]" class="rates" onkeyup="totalrate()" value="<?=$val['amount']?>"></td>

</tr>
<? $j++; }?>
<tr>
	<td colspan="6"></td>
	<td>Total LR: <b><?=$count; ?></b></td>
	<td><b><? echo $total;?></b></td>
</tr>
<tr>
	<td colspan="6"></td>
	<td>Total Amount:</td>
	<td><b><div class="rate"></div></b></td>
</tr>
<tr>
	<td colspan="7"></td>
	<td align=center><input type="submit" name="ratesave" value="Save Details"></td>
	
</tr>
</table>
</form>
<script>
totalrate();
function totalrate(){
    var sum = 0;
	var total=$("#total").val();
		var action="useraccount";
    $(".rates").each(function(){
        sum += +$(this).val();
    });
    $.ajax({
        type:'post',
        url:'ajax_lorry.php',
        data:{
		  sum:sum,
		  total:total,
		  action:action
        },
        success:function(response) {
		$('.rate').html(response);
        }
      });
}

	/*	$(document).on("keyup", ".rates", function() {
    var sum = 0;
	var total=$("#total").val();
		var action="useraccount";
    $(".rates").each(function(){
        sum += +$(this).val();
    });
    $.ajax({
        type:'post',
        url:'ajax_lorry.php',
        data:{
		  sum:sum,
		  total:total,
		  action:action
        },
        success:function(response) {
		$('.rate').html(response);
        }
      });
});*/
</script>
<?}}
if($action=='account2'){
    
	
	$cityuser=$obj->filteruser2($city,$fromdate,$todate,$consignee);
	
	?>
	<form method="post">
	<table class="table table-striped" style="width:90% !important;" align="center">
<tr>
<th width=10%>LR-NO #</th>
<th width=10%>Date</th>

<th>Consignee Name</th>
<? if (!is_numeric($consignor)) { ?>
<th>Consignor Name</th>
<? } ?>
<th>Description</th>
<th style="text-align:center;">No Of Items</th>
<? if (is_numeric($consignor)) { ?>
<th>Description</th>
<? } ?>
<th width=10%>Rate</th>
<input type="hidden" name="city" onkeyup="totalrate()" value="<?=$city?>">
<input type="hidden" name="fromdate" onkeyup="totalrate()" value="<?=$fromdate?>">
<input type="hidden" name="todate" onkeyup="totalrate()" value="<?=$todate?>">
<input type="hidden" name="consignor" onkeyup="totalrate()" value="<?=$consignor?>">
</tr>
<? $count=mysql_num_rows($cityuser);
$total=$count*(5);

if(!$count){?>
	<tr><td  align="center" colspan="5">No consignee added for this date!</tr>
<?}else{ 
	$j=1;
while($val=mysql_fetch_assoc($cityuser)){
	$lrdate=date("d-m-Y",strtotime($val['created_on']));
$items=explode("~~~~",$val['desc_no_of_items']);
  $names=explode("~~~~",$val['desc_names']);
  $name=implode(",",$names);
  
    $item=array_sum($items);
	$consigneeid=$val['consignee_id'];
	$consignorid=$val['consignor_id'];
	$consignee=mysql_fetch_assoc(mysql_query("select client_name from client_details where id='$consigneeid' "));
		$consignorr=mysql_fetch_assoc(mysql_query("select client_name from client_details where id='$consignorid' "));
	?>
<tr>
<input type="hidden" id="total" value="<? echo $total; ?>">
<td><?=$val['code'].' '.$val['stock_num']?></td>
<td><?=$lrdate;?></td>	

<td><?=$consignee['client_name']?></td>
<? if (!is_numeric($consignor)) { ?>
<td><?=$consignorr['client_name']?></td>
<? }?>
<td style="text-align:left;"><?=$name;?></td>
<td style="text-align:center;"><?=$item;?></td>
<input type="hidden" name="code[]" value="<? echo $val['stock_num']; ?>">
<td><input type="text" name="rate[]" class="rates" onkeyup="totalrate()" value="<?=$val['amount']?>"></td>

</tr>
<? $j++; }?>
<tr>
	<td colspan="5"></td>
	<td>Total LR: <b><?=$count; ?></b></td>
	<td><b><? echo $total;?></b></td>
</tr>
<tr>
	<td colspan="5"></td>
	<td>Total Amount:</td>
	<td><b><div class="rate"></div></b></td>
</tr>
<tr>
	<td colspan="5"></td>
	<td align=center><input type="submit" name="ratesave" value="Save Details"></td>
	
</tr>
</table>
</form>
<script>
totalrate();
function totalrate(){
    var sum = 0;
	var total=$("#total").val();
		var action="useraccount";
    $(".rates").each(function(){
        sum += +$(this).val();
    });
    $.ajax({
        type:'post',
        url:'ajax_lorry.php',
        data:{
		  sum:sum,
		  total:total,
		  action:action
        },
        success:function(response) {
		$('.rate').html(response);
        }
      });
}

	/*	$(document).on("keyup", ".rates", function() {
    var sum = 0;
	var total=$("#total").val();
		var action="useraccount";
    $(".rates").each(function(){
        sum += +$(this).val();
    });
    $.ajax({
        type:'post',
        url:'ajax_lorry.php',
        data:{
		  sum:sum,
		  total:total,
		  action:action
        },
        success:function(response) {
		$('.rate').html(response);
        }
      });
});*/
</script>
<?}}

if ($action=='currentstatus') {
    $getstock=$obj->getcurrentstatus($city,$date);
     $amountbalpaid=$obj->getpaidamount($city,$date);
    $balamountpaid= mysql_fetch_assoc($amountbalpaid);
    $amountbalpay=$obj->gettopayamount($city,$date);
    $balamountpay= mysql_fetch_assoc($amountbalpay);
    $lrcount=mysql_num_rows($getstock);
    
    ?>
    <div class="w-25 float-left">
        <h5><i>Date:</i> <b><? echo $date ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>LR Count:</i> <b><? echo $lrcount;?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>Paid:</i> Rs <b><? echo $balamountpaid['bal']; ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>To Pay:</i> Rs <b><? echo $balamountpay['bal']; ?></b></h5>
    </div>
    

     <div class="w-100 float-left">
    <table class="table table-striped">
<tr>
<th>LR-NO #</th>
<th>Delete</th>
<th>Consigner Name</th>
<th>Consignee Name</th>

<th>Eway Bill</th>
<th>No Of Items</th>
<th style="text-align:right;width:90px;">Paid</th>
<th style="text-align:right;width:90px;">Account</th>
<th style="text-align:right;width:90px;">To Pay</th>

</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivedbill=0;
  $title='';
while($val=mysql_fetch_assoc($getstock)){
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


if ($title!=$val['city']) {
?>
<tr>
    <td colspan="7"><b><? echo $val['city'];?></b></td>
</tr>
<? } ?>
<tr>
<td><?=$val['stock_num']?></td>
<td><a href="currentstatus.php?del=<?=$val['id']?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a></td>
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
<td><?

$item=explode("~~~~",$val['desc_no_of_items']);
echo array_sum($item);
?></td>
<td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td>
<td align='right'><?=($val['pay_type']==3)?$account:'-';?></td>
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>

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
$title=$val['city'];
}?>
<tr><td colspan="5" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total </b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$accountbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>

</tr>
</table>
</div>
<? }

if ($action=='currentstatus1') {
    $getstock=$obj->getcurrentstatus1($city,$date);
     $amountbalpaid=$obj->getpaidamount($city,$date);
    $balamountpaid= mysql_fetch_assoc($amountbalpaid);
    $amountbalpay=$obj->gettopayamount($city,$date);
    $balamountpay= mysql_fetch_assoc($amountbalpay);
    $lrcount=mysql_num_rows($getstock);
    
    ?>
    <div class="w-25 float-left">
        <h5><i>Date:</i> <b><? echo $date ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>LR Count:</i> <b><? echo $lrcount;?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>Paid:</i> Rs <b><? echo $balamountpaid['bal']; ?></b></h5>
    </div>
    <div class="w-25 float-left">
        <h5><i>To Pay:</i> Rs <b><? echo $balamountpay['bal']; ?></b></h5>
    </div>
    

     <div class="w-100 float-left">
    <table class="table table-striped">
<tr>
<th>LR-NO #</th>
<th>Delete</th>
<th>Consigner Name</th>
<th>Consignee Name</th>

<th>Eway Bill</th>
<th>No Of Items</th>
<th style="text-align:right;width:90px;">Paid</th>
<th style="text-align:right;width:90px;">Account</th>
<th style="text-align:right;width:90px;">To Pay</th>

</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivedbill=0;

while($val=mysql_fetch_assoc($getstock)){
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
<tr>
<td><?=$val['stock_num']?></td>
<td><a href="currentstatus.php?del=<?=$val['id']?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a></td>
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
<td><?

$item=explode("~~~~",$val['desc_no_of_items']);
echo array_sum($item);
?></td>
<td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td>
<td align='right'><?=($val['pay_type']==3)?$account:'-';?></td>
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>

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

}?>
<tr><td colspan="5" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total </b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$accountbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>

</tr>
</table>
</div>
<? }

if ($action=='clientstatus') {
    $getstock=$obj->getclientstatus($city,$fromdate,$todate,$consignor,$paytype);
     $amountbalpaid=$obj->getpaidamount($city,$date);
    $balamountpaid= mysql_fetch_assoc($amountbalpaid);
    $amountbalpay=$obj->gettopayamount($city,$date);
    $balamountpay= mysql_fetch_assoc($amountbalpay);
    $lrcount=mysql_num_rows($getstock);
    
    ?>
  
    

     <div class="w-100 float-left">
    <table class="table table-striped">
<tr>
<th>LR-NO #</th>

<th>Consignor Name</th>
<th>Consignee Name</th>

<th>Eway Bill</th>
<th>No of Items</th>
<th style="text-align:right;width:90px;">Paid</th>
<th style="text-align:right;width:90px;">Account</th>
<th style="text-align:right;width:90px;">To Pay</th>

</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivedbill=0;
while($val=mysql_fetch_assoc($getstock)){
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
<tr>
<td><?=$val['stock_num']?></td>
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
<td><?

$item=explode("~~~~",$val['desc_no_of_items']);
echo array_sum($item);
?></td>
<td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td>
<td align='right'><?=($val['pay_type']==3)?$account:'-';?></td>
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>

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
}?>
<tr><td colspan="4" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total </b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$accountbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>

</tr>
</table>

<div class="w-100 float-left text-right"><b style="margin:50px;"><a href="printclientstatus.php?city=<? echo $city?>&fromdate=<?echo $fromdate?>&todate=<? echo $todate?>&consignor=<? echo $consignor?>&paytype=<? echo $paytype?>"target="_blank">Print Client Status</a></b></div>
</div>
<? }
if ($action=='cashc') 
{
$dateformatchange=str_replace("/","-",$_POST['fromdate']);
	$fromdate=date('Y-m-d',strtotime($dateformatchange));
//	$getcity=$obj->getcashstatus($city,$fromdate);
//	    $citynam=mysql_fetch_assoc($getcity);
//	$admid=$city;
//	$d=$fromdate;
    //$getc=mysql_fetch_assoc(mysql_query("select * from account where date='{$d}' and loc_id='{$c}'"));
    //$admid=$getc['loc_id'];
    $codeid=mysql_query("select * from admin where id=$city");
 $codee=mysql_fetch_assoc($codeid);
 $co=$codee['code'];
 
 $acc_balance=mysql_query("select sum(amount) as balance,stock_num from stock where  pay_type='2'  and code='{$co}' and created_on='{$fromdate}'");
 $acc_bal=mysql_fetch_array($acc_balance);
 $balance1=$acc_bal['balance'];
 $avai=mysql_query("select * from balance where city_id='{$city}' and date<'{$fromdate}' order by id DESC limit 1");
 $avail=mysql_fetch_array($avai);
 $balance2=$avail['balance'];
 $d=$avail['date'];
 $da=date_create($d);
 $balance=$balance1+$balance2;
 $tran=mysql_query("select sum(amount) as amount from account where type='1' and date='{$fromdate}' and loc_id=$city");
 while($trans=mysql_fetch_array($tran)){
 $amont=$trans['amount'];
     $balan1=$balance+$amont;
 }  
 $tran1=mysql_query("select sum(amount) as amount from account where type='0' and date='{$fromdate}' and loc_id=$city");
 while($trans1=mysql_fetch_array($tran1)){
 $amont1=$trans1['amount'];
     $balan2=$balan1-$amont1;
 } 
    ?>
  
     <div class="w-100 float-left">
         <br>
         <div style="width:20%; float:left;">Available Balance: <b><?php echo $balance; ?></b></div>
<div style="width:20%; float:left; text-align:center;">Expenses: <b><?php if($amont1!=''){ echo $amont1;} else {echo 0;}?></b></div>
<div style="width:20%; float:left; text-align:center;">Cash In: <b><?php  if($amont!=''){ echo $amont;} else {echo 0;}?></b></div>
<div style="width:20%; float:left; text-align:center;">Current Balance: <b><input type="text" name="cbalance" 
value="<?php if($balan2!=''){ echo $balan2;} else {echo 0;}?>" style="border:0px;font-weight:bold;width:100px"></b></div>
<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
<a href="print_cashstatus.php?city=<?php echo $city;?>&date=<?php echo $fromdate; ?>" target="_blank"><img src="images/Print.png" style="width:30px"></a>
</div><br><br>
<div style="width:20%; float:left;"><p><a href="#ex1" rel="modal:open">View Details</a></p>
<!--<button id="myBtn">View Details</button>--></div>
<div id="ex1" class="modal">
  <table width=90% align="center">
    <tr>
    <td width="70%">Closing Balance (<?php  if($d!=''){ echo date_format($da,"d-m-Y");} else {echo '--';}?> )</td>
    <td align="right"><b><?php if($balance2!=''){ echo $balance2;} else {echo 0;}?></b></td>
    </tr>
<?  $st=mysql_query("select amount,stock_num from stock where pay_type='2' and code='{$co}' and created_on='{$fromdate}'");
$count=mysql_num_rows($st);
                                if(!$count){?>
	                            <tr><td colspan="2" style="border-top: 1px dotted #666;">No LR Paid on this date!</td></tr>
                                <?php }else{ 
	while ($stock = mysql_fetch_array($st)) { 
	 ?>
     <tr>
    <td style="border-top: 1px dashed #666;">LR # <? echo $stock['stock_num']; ?></td>
    <td align="right" style="border-top: 1px dashed #666;"><? echo $stock['amount']; ?></td></tr><? }}?>
    <tr><td align="right" colspan="2" style="border-top: 1px solid #666;">
        LR Balance : <b><?php if($balance1!=''){ echo $balance1;} else {echo 0;}?></b></td></tr>
   </table>
</div>

    <table class="table table-striped">
    <thead>
		<tr>
			<th>Date</th>
			<th>Description</th>
			<th>Type</th>
			<th>Amount</th>
		</tr>
	</thead>
	<?php
	$res=mysql_query("select * from account where date='{$fromdate}' and loc_id=$city");
                                $count=mysql_num_rows($res);
                                if(!$count){?>
	                            <tr><td  align="center" colspan="5">No Transaction added on this date!</td></tr>
                                <?php }else{ 
	while ($row1 = mysql_fetch_array($res)) { 
	 ?>
		<tr>
		    
<?	$cdate=date('d-m-Y',strtotime($row1['date']));?>
			<td><?php echo $cdate; ?></td>
			<td><?php echo $row1['description'];?></td>
<td><?php if($row1["type"]==1){echo "Cash In";}else { echo "Cash Out";} ?></td>
<td><?php echo $row1['amount'];?></td>
		</tr>
	<?php } }?>
</table>
</div>
<? }
if ($action=='cat') 
{
?>
 <table class="table table-striped">
    <thead>
		<tr>
		    <th>Category</th>
			<th>Goods Type</th>
			<th align="center">Action</th>
		</tr>
	</thead>
	<?php
    $res=mysql_query("select * from category where category='$category'");                       
	while ($row = mysql_fetch_array($res)) { 
	 ?>
		<tr>
			<td><?php echo $row['category'];?></td>
			<td><?php echo $row['goods_description'];?></td>
            <td width="10%"><a href="category.php?id=<?=$row['id']?>"><img src="images/edit.png" width="20%"></a> <a href="category.php?del=<?=$row['id']?>" onclick="return confirm('Are you sure to delete !');"><img src="images/delete.png" ></a></td>
		</tr>
	<?php } ?>
</table>

<? }
if ($action=='viewrate') 
{$rid=$employee_id;
$select=$obj->selectrate($rid);
$selectuser=mysql_fetch_assoc($select);
$name=preg_split( " (,|~) ",$selectuser['category_rate']);
$cat=$selectuser['category'];
$iid=$selectuser['client_city'];
$ro=mysql_query("SELECT * from city_details where id='$iid'");
$row=mysql_fetch_array($ro);
$cityy=$row['city'];
?>
<table><tr>
        <td><b>Client City</b></td><td><b>:</b></td>
        <td><span><?=$cityy;?></span></td>
    </tr>
    <tr>
        <td><b>Category</b></td><td><b>:</b></td>
        <td> <span id="category"><?=$cat;?></span> </td>
    </tr>
</table><?
$ss=mysql_query("select * from category where category='$cat'");?>
<div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
<?while($ss1=mysql_fetch_assoc($ss)){?>
<input type="text" value="<?=$ss1['goods_description']?>" class="textbox"  style="width: 100% !important;" readonly/>
<?}?>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left">
<?if($selectuser['category_rate']!=''){
    for($j=1;$j<=count($name);$j+=2){?>
     <input type="text" name="rate[]" class="textbox w-100" value="<?echo $name[$j];?>" required><br/> 
<?}
}
else if($selectuser['category_rate']==''){

    for($i=0;$i<mysql_num_rows($ss);$i++){
    
    ?>
      <input type="text" name="rate[]" class="textbox w-100" value="<?echo 0;?>" required><br/> 
<?
}}?>
<!--<input type="text" name="rate[]" class="textbox w-100" value="<? if($name[$i]==''){echo 0;}else{echo $name[$i];}?>" readonly><br/> -->

</div>
<center> 
<?}
if ($action=='rates') 
{?>
<div class="col-lg-4 col-xl-4 col-md-6 col-6 p-2 float-left">
<br/>	<?php
$res=mysql_query("select * from category where category='$category'"); 
                                
	while ($ro = mysql_fetch_array($res)) { 
	 ?>
<input type="text"   value="<?=$ro['goods_description']?>" class="textbox"  style="width: 100% !important;" readonly/>
<?}?>
</div>
<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-2 float-left"><br>
<?for($i=0;$i<mysql_num_rows($res);$i++){
    ?>
   <input type="text" name="rate[]" class="textbox w-100" value="<? if($name[$i]==''){echo 0;}else{echo $name[$i];}?>" required><br/> <?
}?>
</div>
<?}
if ($action=='clientstatus2') {
    $getstock=$obj->getclientstatus2($city,$fromdate,$todate,$consignor,$paytype);
     $amountbalpaid=$obj->getpaidamount($city,$date);
    $balamountpaid= mysql_fetch_assoc($amountbalpaid);
    $amountbalpay=$obj->gettopayamount($city,$date);
    $balamountpay= mysql_fetch_assoc($amountbalpay);
    $lrcount=mysql_num_rows($getstock);
    
    ?>
    
    

     <div class="w-100 float-left">
    <table class="table table-striped">
<tr>
<th>LR-NO #</th>

<th>Consignee Name</th>
<th>Consignor Name</th>
<th>Eway Bill</th>
<th>No Of Items</th>
<th style="text-align:right;width:90px;">Paid</th>
<th style="text-align:right;width:90px;">Account</th>
<th style="text-align:right;width:90px;">To Pay</th>

</tr>
<? 
$paidbill=0;
$paybill=0;
$accountbill=0;
$receivedbill=0;
while($val=mysql_fetch_assoc($getstock)){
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
<tr>
<td><?=$val['stock_num']?></td>


<? 
$num_rowss = mysql_num_rows($getnamee);
if ($num_rowss!=0) {
while($namee=mysql_fetch_assoc($getnamee)){
?>
<td><?=$namee['client_name']?></td>
<? } } else {?>
<td>-</td>

<? } 
$num_rows = mysql_num_rows($getname);
if ($num_rows!=0) {
while($name=mysql_fetch_assoc($getname)){
?>
<td><?=$name['client_name']?></td>
<? } } else {?>
<td>-</td>
<? } ?>
<td><?=$val['eway_bill']?></td>
<td><?

$item=explode("~~~~",$val['desc_no_of_items']);
echo array_sum($item);
?></td>
<td align='right'><?=($val['pay_type']==2)?$paid:'-';?></td>
<td align='right'><?=($val['pay_type']==3)?$account:'-';?></td>
<td align='right'><?=($val['pay_type']==1)?$pay:'-';?></td>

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
}?>
<tr><td colspan="4" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total </b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paidbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$accountbill;?></b></td>
<td style="border-top: 1px solid #333;text-align:right;"><b><?=$paybill;?></b></td>

</tr>
</table>
<div class="w-100 float-left text-right"><b style="margin:50px;"><a href="printclientstatus2.php?city=<? echo $city?>&fromdate=<?echo $fromdate?>&todate=<? echo $todate?>&consignor=<? echo $consignor?>&paytype=<? echo $paytype?>" target="_blank">Print Client Status</a></b></div>
</div>
<? }
if($action=='adminlorrydetails'){
    $obj=new user();
	$lorrydet=$obj->getadminlorrydetails($city,$date);
	
	?>
 <div class="w-100 float-left">
	<table class="table table-striped" style="width:90% !important;" align="center">
<tr>
<th>LR-NO #</th>
<th>Date</th>
<th>Driver Name</th>
<th>Driver Phone</th>
<th>From</th>
<th>To</th>
<th>View</th>
<th>Edit</th>
<th>Delete</th>
</tr>
<? $count=mysql_num_rows($lorrydet);


if(!$count){?>
	<tr><td  align="center" colspan="5">No lorry details added for this date!</tr>
<?}else{ 

while($val=mysql_fetch_assoc($lorrydet)){
	$lrdate=date("d-m-Y",strtotime($val['created_on']));
	
	?>
<tr>
<td><?=$val['lorry_no'];?></td>
<td><?=$lrdate;?></td>	
<td><?=$val['driver_name']?></td>
<td><?=$val['driver_phone']?></td>
<td><?=$val['from']?></td>
<td><?=$val['to']?></td>
<td><a href='viewstockdetails.php?id=<? echo $val['id'] ;?>'>View</a></td>
<td><a href="add-lorry.php?id=<?=$val['id']?>"><img src="images/edit.png"></a></td>
<td>
    <? 
    $lorryid=$val['id'];
    $lorry=mysql_fetch_assoc(mysql_query("select id from assign_stock where lorry_id='$lorryid' ")); 
    if ($lorry['id']=='') {
    ?>
    <a href="adminlorrydetails.php?del=<?=$val['id']?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a>
    <? } ?>
    </td>
</tr>
<? }?>

</table>
</div>
<?}}
if($action=='arrivelorry'){
	$lorry=$obj->getarrivelorry($date);
	
	?>
 <div class="w-100 float-left">
	<table class="table table-striped" style="width:90% !important;" align="center">
<tr>
<th>Lorry No</th>
<th>Date</th>
<th>Driver Name</th>
<th>Driver Phone</th>
<th>From</th>

<th>View</th>
</tr>
<? $count=mysql_num_rows($lorry);


if(!$count){?>
	<tr><td  align="center" colspan="5">No lorry details added for this date!</tr>
<?}else{ 

while($val=mysql_fetch_assoc($lorry)){
	$lrdate=date("d-m-Y",strtotime($val['created_on']));
	
	?>
<tr>
<td><?=$val['lorry_no'];?></td>
<td><?=$lrdate;?></td>	
<td><?=$val['driver_name']?></td>
<td><?=$val['driver_phone']?></td>
<td><?=$val['from']?></td>
<td><a href='viewarrivestockdetails.php?id=<? echo $val['id'] ;?>'>View</a></td>

</tr>
<? }?>

</table>
</div>
<?}}
?>