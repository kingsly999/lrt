<? session_start();
ob_start();
ob_flush();
error_reporting(1);?>
<html>
<head>
<title>Print Stock </title>
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
	 <script src="js/bootstrap.min.js"></script>
	 <script src="js/jquery-ui.min.js"></script>
	 <script src="js/myscript.js"></script>
     <link rel="stylesheet" href="css/style.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/jquery-ui.min.css">
     </head>
	 <style>
	/* table { border: none; border-collapse: collapse; }
table td,th { border-left: 1px solid #000; }
table td:first-child { border-left: none; }
table th{ border:1px solid #000; }*/
	 </style>
	 
<?
require_once"Database/clsuser.php";
extract($_REQUEST);
$obj=new user();
$am=0;
	$cityname=$obj->getlorryorder($lorry);
	$sql=$obj->getlorrystatusbyid($lorry);
	
	$sql1=$obj->getlorrystatusbyidd($lorry);
	$sql2=$obj->getlorrybyid($lorry);
	
	$headprofile=$obj->getprofile();
$sqll=mysql_fetch_assoc($sql);
//print_r($sqll);
$cityorder=mysql_fetch_assoc($cityname);

    $cities=explode(",",$cityorder['sequence']);

?>
<body>
<div class="w-100 float-left">
<div class="w-100 text-center float-left py-3" style="background:rgba(0,0,0,.05);">
<div class="w-25 float-left">
  <b>SHREENIVASA LORRY SERVICE</b>
</div>
<div class="w-25 float-left">
  <b><?=$headprofile['city']?></b>
</div>
<div class="w-25 float-left">
   <b><?=$headprofile['company_address']?></b>
</div>
<div class="w-25 float-left">
    <b><?=$headprofile['company_phone']?></b>
</div>
</div>


	<div class="w-100  mx-auto p-4" id="lorrystockdata" style="padding-top:20px;">
	<div class="col-lg-3 col-xl-3 col-md-4 col-4 p-2 float-left"><b><?=$sql2['from']?>  - <?=$sql2['to']?></b> </div>
	<div class="col-lg-3 col-xl-3 col-md-4 col-4 p-2 float-left">Driver: <b><?=$sql2['driver_name']?></b> - (<?=$sql2['driver_phone']?>)  </div>
	<div class="col-lg-3 col-xl-3 col-md-4 col-4 p-2 float-left">Lorry: <b><?=$sql2['lorry_no']?></b>  </div>
	<div class="col-lg-3 col-xl-3 col-md-4 col-4 p-2 float-left"><b><? echo date ("d/m/Y",strtotime( $sqll['assigned_date'])); ?></b></div>
<table class="table table-striped">
<tr>
<th>LR #</th>
<th>Consignor Name</th>
<th>Consignee Name</th>
<th style="text-align:center;">Description Name</th>
<th style="text-align:center;">Items</th>
<th>Weight</th>
<th>E-Way #</th>
<th style="text-align:right;">Amount (Rs.)</th>
</tr><?$count=mysql_num_rows($sql);
if(!$count){?>
	<tr><td  align="center" colspan="8">No Stocks assigned for this lorry!</tr>
<?}else{
	  
   $title='';
$val=mysql_fetch_assoc($sql1); 
for($i=0;$i<count($cities);$i++) {
do{ 
    if($cities[$i]==$val['city']) {
 $items=explode("~~~~",$val['desc_no_of_items']);
  $names=explode("~~~~",$val['desc_names']);
  $name=implode(", ",$names);
  
 
    $item=array_sum($items);
switch ($val['pay_type']) {
    case 1 :
        $amounts=$val['amount'];
        break;
    case 2 :
        $amount='Paid';
        break;
    case 3 :
        $amount='A/C';
        break;
} 
if ($title!=$val['city']) {
?>
<tr>
    <td colspan="8"><b><? echo $val['city'];?></b></td>
</tr>
<? } ?>
<tr>
<td><b><?=$val['stock_num']?></b></td>
<td><?=$val['consignorname']?></td>
<td><?=$val['consigneename']?></td>
<td style="text-align:center;"><?=$name;?></td>
<td style="text-align:center;"><b><?=$item;?></b></td>
<td><?=$val['weight']?></td>
<td><?=$val['eway_bill']?></td>
<? if($val['pay_type']==1) {?>
<td align='right'><b><?=$amounts;?></b></td>
<? } else { ?>
<td  align='right'><b><?=$amount;?></b></td>
<? } ?>
<?
if($val['pay_type']==1) {
$am=$amounts+$am;
}
?>
</tr>


<?
$title=$val['city'];
}}while($val=mysql_fetch_assoc($sql)); mysql_data_seek($sql, 0);}}?>
<tr><td colspan="6" style="border-top: 1px solid #333;"></td><td style="border-top: 1px solid #333;"><b>Total Amount</b></td><td style="border-top: 1px solid #333;text-align:right;"><b><?=$am;?></b></td></tr>
</table></div><?		

 ?>
 
 </div>
 <script>
     window.onload = function () {
    window.print();
}
 </script>