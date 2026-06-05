<? session_start();
ob_start();
ob_flush();
error_reporting(1);
$code=$_SESSION['admincode'];

?>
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
if(empty($code)) {
$code=$_SESSION['admincode'];
} else {
    $code=$code;
}
if (!empty($searchlrno)) {
    $lrno = $searchlrno;
} else {
    $lrno=$lrno;
}
if(isset($lrno)){
	$stock=mysql_fetch_assoc($obj->getstockdetailsbylrno($lrno,$code));
	
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);

	if (strpos($stock['desc_names'], '~~~~') !== false) {
	    	$descnames=explode("~~~~",$stock['desc_names']);
	}else{
	    $descnames[]=$stock['desc_names'];
	}

	$ratearray=explode("~~~~",$stock['rate']);
	//var_dump($stock['desc_names']);
	$additional_charges=$stock['additional_charges'];
	
	$headprofile=$obj->getprofile();
	switch ($stock['pay_type']) {
	    case 1:
	        $pay='To Pay';
	        break;
	    case 2:
	        $pay='Paid';
	        break;
	    case 3:
	        $pay='Account';
	        break;
	}
}


?>
<body>
    
<div class="w-100 float-left text-right" style="background-color: #fff; height:105px;">&nbsp;</div>
<div class="float-left w-100" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center valign=top height=30px width=220><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
</table></div>
<div class="float-left w-100" style="width:100%;  padding-top: 35px">
    <table width="100%" align="center" cellpadding="3">
<tr>
<td width="49%" style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;" valign="top">
<b style="font-size:16px;"><?=$stock['consignorname']?></b><br>
<b><?php
$consignorcity=mysql_fetch_assoc($obj->selectcity($stock['consignorcity']));

echo $consignorcity['city'];

?> </b>- <i><?=$stock['consignormob']?></i><br>
<?=$stock['consignorgst']?></td>

<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
<b style="font-size:18px;"><?=$stock['consigneename']?></b><br>
<b><?php $consigneecity=mysql_fetch_assoc($obj->selectcity($stock['consigneecity']));

echo $consigneecity['city'];?></b> - <i><?=$stock['consigneemob']?></i><br>
<?=$stock['consigneegst']?></td>

<td align=center style="padding-top:25px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="80%" /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
<table border="0" width="100%" align="center" cellpadding="5">
<?  $ratetotal=0;
for($i=0;$i<sizeof($descnames);$i++){ $rateval=$noofitems[$i]*$ratearray[$i]; $ratetotal=$ratetotal+$rateval;?><tr><td width="11%" style="font-weight:bold;text-align:center;"><?=$noofitems[$i]?></td>
<td width="55%"><b>
<?php
   $categoryarray=array(); 
   $descarray=array(); 
 //$row1=mysql_query("SELECT * from client_details where id='".$stock['consignor_id']."'");
 
 $rowconsignee=mysql_query("SELECT * from client_details where id='".$stock['consignee_id']."'");
 	
    $rsconsignee=mysql_fetch_assoc($rowconsignee);
    $caconsignee=$rsconsignee['category'];
    
    $resconsignee=mysql_query("select * from category where category='$caconsignee'");
    
                              
	while ($resultconsignee = mysql_fetch_array($resconsignee)) { 
    
       $categoryarray[]=$resultconsignee['id'];
       $descarray[]=$resultconsignee['goods_description'];
       
	/*if($descnames[$i]==$row['id']){
		$description=$row['goods_description'];
	}*/
	
	
	}
 
 
   $row1=mysql_query("SELECT * from client_details where id='".$stock['consignor_id']."'");
 	
    $rs=mysql_fetch_assoc($row1);
    $ca=$rs['category'];
    
    $res=mysql_query("select * from category where category='$ca'");
    
                              
	while ($row = mysql_fetch_array($res)) { 
    
       $categoryarray[]=$row['id'];
       $descarray[]=$row['goods_description'];
	/*if($descnames[$i]==$row['id']){
		$description=$row['goods_description'];
	}*/
	
	
	}
	
	 $otherscategory=mysql_query("SELECT * from category where category='Others'");
	 while ($othersrow = mysql_fetch_array($otherscategory)) { 
	      $categoryarray[]=$othersrow['id'];
	      $descarray[]=$othersrow['goods_description'];
	 }
	
    $k=0;
	foreach($categoryarray as $singlecategory){
	    if($descnames[$i]==$singlecategory){
		    $description=$descarray[$k];
    	}
     $k++;
	}
   
	echo $description."</br>";
?></b></td><td WIDTH="15%" align=right><?php  echo $ratearray[$i]."</br>"; ?></td><?}?> 
<td width="10%" style="text-align:right;"><b><? {
	//echo $stock['amount'];
	echo $ratetotal;
	
	} ?> &nbsp;</b></td><td width="9%"></td></tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top:10px;">
<table border="0" width="100%" align="center" cellpadding="5">
 <tr><td></td><td colspan=2></td><td width=15%><b>Additional charge</b></td><td style="text-align:right;" width=10%><b><?php echo $additional_charges;?> &nbsp;</b></td><td width=9%></td></tr>
<tr>

<td width="11%" style="text-align:center;"><div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;"><b><? echo array_sum($noofitems); ?></b></div></td>
<td width="24%"><b><? if ($stock['private_Mark']!='') { echo $stock['private_Mark']; } ?></b></td>
<td width="31%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?></b> &nbsp; &nbsp; &nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>

<td width="15%"><b><? if ($stock['weight']!=0){ echo round($stock['weight'],3);}?></b></td>
<td width="10%" style="padding-left:20px;" align=right><b><? if($stock['pay_type']!=3){echo $stock['total'];} ?>  &nbsp;</b></td>
<td width="9%"></td>
</tr>
</table>
</div>
</div>


<div class="w-100 float-left text-right" style="background-color: #fff; height:140px;">&nbsp;</div>
<div class="float-left w-100" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center valign=top height=30px width=220><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
</table></div>
<div class="float-left w-100" style="width:100%;  padding-top: 35px">
    <table width="100%" align="center" cellpadding="3">
<tr>
<td width="49%" style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;" valign="top">
<b style="font-size:16px;"><?=$stock['consignorname']?></b><br>
<b><?php
$consignorcity=mysql_fetch_assoc($obj->selectcity($stock['consignorcity']));

echo $consignorcity['city'];

?> </b>- <i><?=$stock['consignormob']?></i><br>
<?=$stock['consignorgst']?></td>

<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
<b style="font-size:18px;"><?=$stock['consigneename']?></b><br>
<b><?php $consigneecity=mysql_fetch_assoc($obj->selectcity($stock['consigneecity']));

echo $consigneecity['city'];?></b> - <i><?=$stock['consigneemob']?></i><br>
<?=$stock['consigneegst']?></td>

<td align=center style="padding-top:25px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="80%" /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
<table border="0" width="100%" align="center" cellpadding="5">
<?  $ratetotal=0;
for($i=0;$i<sizeof($descnames);$i++){ $rateval=$noofitems[$i]*$ratearray[$i]; $ratetotal=$ratetotal+$rateval;?><tr><td width="11%" style="font-weight:bold;text-align:center;"><?=$noofitems[$i]?></td>
<td width="55%"><b>
<?php

 //$row1=mysql_query("SELECT * from client_details where id='".$stock['consignor_id']."'");
   $row1=mysql_query("SELECT * from client_details where id='".$stock['consignee_id']."'");
 	
    $rs=mysql_fetch_assoc($row1);
    $ca=$rs['category'];
    $res=mysql_query("select * from category where category='$ca'");
                                
	while ($row = mysql_fetch_array($res)) { 
	
	if($descnames[$i]==$row['id']){
		$description=$row['goods_description'];
	}
	
	
	}

	echo $description;
?></b></td><td WIDTH="15%" align=right><?php echo $ratearray[$i]."</br>"; ?></td><?}?> 
<td width="10%" style="text-align:right;"><b><? {
	//echo $stock['amount'];
	echo $ratetotal;
	
	} ?> &nbsp;</b></td><td width="9%"></td></tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top:10px;">
<table border="0" width="100%" align="center" cellpadding="5">
 <tr><td></td><td colspan=2></td><td width=15%><b>Additional charge</b></td><td style="text-align:right;" width=10%><b><?php echo $additional_charges;?> &nbsp;</b></td><td width=9%></td></tr>
<tr>

<td width="11%" style="text-align:center;"><div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;"><b><? echo array_sum($noofitems); ?></b></div></td>
<td width="24%"><b><? if ($stock['private_Mark']!='') { echo $stock['private_Mark']; } ?></b></td>
<td width="31%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?></b> &nbsp; &nbsp; &nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>

<td width="15%"><b><? if ($stock['weight']!=0){ echo round($stock['weight'],3);}?></b></td>
<td width="10%" style="padding-left:20px;" align=right><b><? if($stock['pay_type']!=3){echo $stock['total'];} ?>  &nbsp;</b></td>
<td width="9%"></td>
</tr>
</table>
</div>
</div>


<div class="w-100 float-left text-right" style="background-color: #fff; height:145px;">&nbsp;</div>
<div class="float-left w-100" style="width:100%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center valign=top height=30px width=220><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
</table></div>
<div class="float-left w-100" style="width:100%;  padding-top: 35px">
    <table width="100%" align="center" cellpadding="3">
<tr>
<td width="49%" style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;" valign="top">
<b style="font-size:16px;"><?=$stock['consignorname']?></b><br>
<b><?php
$consignorcity=mysql_fetch_assoc($obj->selectcity($stock['consignorcity']));

echo $consignorcity['city'];

?> </b>- <i><?=$stock['consignormob']?></i><br>
<?=$stock['consignorgst']?></td>

<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
<b style="font-size:18px;"><?=$stock['consigneename']?></b><br>
<b><?php $consigneecity=mysql_fetch_assoc($obj->selectcity($stock['consigneecity']));

echo $consigneecity['city'];?></b> - <i><?=$stock['consigneemob']?></i><br>
<?=$stock['consigneegst']?></td>

<td align=center style="padding-top:25px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="80%" /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
<table border="0" width="100%" align="center" cellpadding="5">
<?  $ratetotal=0;
for($i=0;$i<sizeof($descnames);$i++){ $rateval=$noofitems[$i]*$ratearray[$i]; $ratetotal=$ratetotal+$rateval;?><tr><td width="11%" style="font-weight:bold;text-align:center;"><?=$noofitems[$i]?></td>
<td width="55%"><b>
<?php

 //$row1=mysql_query("SELECT * from client_details where id='".$stock['consignor_id']."'");
   $row1=mysql_query("SELECT * from client_details where id='".$stock['consignee_id']."'");
 	
    $rs=mysql_fetch_assoc($row1);
    $ca=$rs['category'];
    $res=mysql_query("select * from category where category='$ca'");
                                
	while ($row = mysql_fetch_array($res)) { 
	
	if($descnames[$i]==$row['id']){
		$description=$row['goods_description'];
	}
	
	
	}

	echo $description;
?></b></td><td WIDTH="15%" align=right><?php echo $ratearray[$i];?></td><? } ?> 
<td width="10%" style="text-align:right;"><b><? {
	//echo $stock['amount'];
	echo $ratetotal;
	
	} ?> &nbsp;</b></td><td width="9%"></td></tr>
</table>
</div>
<div class="float-left w-100" style="width:100%; margin-top:10px;">
<table border="0" width="100%" align="center" cellpadding="5">
 <tr><td></td><td colspan=2></td><td width=15%><b>Additional charge</b></td><td style="text-align:right;" width=10%><b><?php echo $additional_charges;?> &nbsp;</b></td><td width=9%></td></tr>
<tr>

<td width="11%" style="text-align:center;"><div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;"><b><? echo array_sum($noofitems); ?></b></div></td>
<td width="24%"><b><? if ($stock['private_Mark']!='') { echo $stock['private_Mark']; } ?></b></td>
<td width="31%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?></b> &nbsp; &nbsp; &nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>

<td width="15%"><b><? if ($stock['weight']!=0){ echo round($stock['weight'],3);}?></b></td>
<td width="10%" style="padding-left:20px;" align=right><b><? if($stock['pay_type']!=3){echo $stock['total'];} ?>  &nbsp;</b></td>
<td width="9%"></td>
</tr>
</table>
</div>
</div>


</body>
</html>
<script>
    $(document).ready(function(){
        window.print();
    });
</script>