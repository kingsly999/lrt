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
if(isset($lrno)){
	$stock=mysql_fetch_assoc($obj->getstockdetailsbylrno($lrno));
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);
	$descnames=explode("~~~~",$stock['desc_names']);
	$headprofile=$obj->getprofile();
}
else{
	header('Location:add-stock.php');
}

?>
<body>
<div class="w-100 float-left">
<div class="w-100 text-center float-left" style="background-color: #fff; height:135px;">
<!--<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>-->
</div>

</div>
<div class="float-left px-4" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
<tr>
<td width="49%" style="padding-left:9%; line-height:30px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consignorname']?></b><br>
<i><?=$stock['consignormob']?></i> - <?=$stock['consignoraddress']?><br>
<?=$stock['consignorgst']?></td>

<td width="33%" style="padding-left:2%; line-height:32px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consigneename']?></b><br>
<i><?=$stock['consigneemob']?></i> - <?=$stock['consigneeaddress']?><br>
<?=$stock['consigneegst']?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br>LR <b><?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 35px; height:120px;">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><?=$noofitems[$i]?></td><td><?=$descnames[$i]?></td><td></td><td></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td></td><td></td><td><b>&nbsp; &nbsp; &nbsp; 5</b></td></tr>
<tr>
<td width="33%"></td>
<td width="32%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><?=$stock['weight']?></b></td><td width="13%"><b><?=$stock['amount']?></b></td></tr>
</table> 
</div>
</div>


<div class="w-100 float-left" style="margin-top:55px;">
<div class="w-100 text-center float-left" style="background-color: #fff; height:135px;">
<!--<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>-->
</div>

</div>
<div class="float-left px-4" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
<tr>
<td width="49%" style="padding-left:9%; line-height:30px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consignorname']?></b><br>
<i><?=$stock['consignormob']?></i> - <?=$stock['consignoraddress']?><br>
<?=$stock['consignorgst']?></td>

<td width="33%" style="line-height:35px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consigneename']?></b><br>
<i><?=$stock['consigneemob']?></i> - <?=$stock['consigneeaddress']?><br>
<?=$stock['consigneegst']?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br>LR <b><?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 35px; height:120px;">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><?=$noofitems[$i]?></td><td><?=$descnames[$i]?></td><td></td><td></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 20px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr>
<td width="33%"></td>
<td width="32%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><?=$stock['weight']?></b></td><td width="13%"><b><?=$stock['amount']?></b></td></tr>
</table> 
</div>
</div>



<div class="w-100 float-left" style="margin-top:55px;">
<div class="w-100 text-center float-left" style="background-color: #fff; height:135px;">
<!--<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>-->
</div>

</div>
<div class="float-left px-4" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
<tr>
<td width="49%" style="padding-left:9%; line-height:30px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consignorname']?></b><br>
<i><?=$stock['consignormob']?></i> - <?=$stock['consignoraddress']?><br>
<?=$stock['consignorgst']?></td>

<td width="33%" style="line-height:35px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consigneename']?></b><br>
<i><?=$stock['consigneemob']?></i> - <?=$stock['consigneeaddress']?><br>
<?=$stock['consigneegst']?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br>LR <b><?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 35px; height:120px;">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><?=$noofitems[$i]?></td><td><?=$descnames[$i]?></td><td></td><td></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top: 20px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr>
<td width="33%"></td>
<td width="32%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>

<td  width="22%"><b><?=$stock['weight']?></b></td><td width="13%"><b><?=$stock['amount']?></b></td></tr>
</table> 
</div>
</div>



</body>
</html>