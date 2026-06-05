<?php

extract($_REQUEST);

require_once"Database/clsuser.php";

$obj=new user();

$id=$_GET['id'];

$invo=mysql_query("select * from add_invoice where id=$id");

$invoice=mysql_fetch_assoc($invo);

$id=$invoice['id'];

$inno=$invoice['invoice_no'];

$lno=$invoice['lorry_no'];

$dname =$invoice['driver_name'];

$dphone =$invoice['driver_phone'];

$to=$invoice['tocity'];

$from =$invoice['fromcity'];

$cid=$invoice['city_id'];

$code=$invoice['code'];

$date=$invoice['date'];

$freight=$invoice['freight_charges'];

$freight_balance=$invoice['freight_balance'];

$advance=$invoice['advance_given'];

$forward=$invoice['forward_freight'];

	$addin=mysql_query("select * from add_invoice where id='$id'");

	$invoice=mysql_fetch_assoc($addin);

	$cid=$invoice['city_id'];



	$sub=mysql_query("select sub_city from city where 	main_city='$cid'");

	$subc=mysql_fetch_assoc($sub);

	$subcity=explode(",",$subc['sub_city']);









	$sql=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 

FROM   stock

left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id

  WHERE stock.id  in (select stock_id from assign_stock where invoice_id='$id') and (cdd.client_city in (select main_city from city where id='$cid')  or cdd.client_city in ('".implode("','",$subcity)."'))

  and stock.code='$code' order by stock.stock_num desc");

  

  /*$paydetails=0;

  while($valtotal=mysql_fetch_assoc($sql)){ 

     $paydetails=$paydetails+$valtotal['total'];

  }*/

$stocktopay=$obj->gettopaystock($id,$code);	

$paydetails=mysql_fetch_assoc($stocktopay);

$lorryquery=$obj->getcloselorry($id);	
$lorrydetails=mysql_fetch_assoc($lorryquery);



$stockforwardfreight=$obj->gettoforwardfreight($id);

$forwardfreight=mysql_fetch_assoc($stockforwardfreight);

$forwardfreightpercent=($forwardfreight['topay']*25)/100;

  

  //stock.id in (select stock_id from assign_stock where invoice_id='$id')

 
//var_dump($_SESSION['company_address']);


 

  

 	$sql1=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 

FROM   stock

left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id

  WHERE stock.id in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('".implode("','",$subcity)."')

  and stock.code='$code' order by cdd.client_city desc");

	$dat=date('d-m-Y',strtotime($date));
	

   //SELECT * FROM `admin`
   $adminuser=mysql_query("SELECT * FROM `admin` where id='".$_GET['userid']."'");
	$adminuserdetails=mysql_fetch_assoc($adminuser);
   
   
   
 
   
   

?>

<head>

     <link rel="stylesheet" href="css/bootstrap.min.css">

     <link rel="stylesheet" href="css/jquery-ui.min.css">
 <script>

     window.onload = function () {

    window.print();

}

 </script>
</head>
<body>

<div class="col-lg-4 col-xl-4 col-md-4 col-4 float-left p-2" style="height: 110px;">
<img src="images/LRT-Print-Logo.jpg" hspace=10 align="left">
<b style="font-size:30px;">LRT Logistics</b><br>
<?=$adminuserdetails['company_address']?></br>
Phone: <?=$adminuserdetails['company_phone']?>
</div>
<div class="col-lg-8 col-xl-8 col-md-8 col-8 float-left p-2" style="height: 110px;">
<table width="100%" cellspacing="2" cellpadding="2">
<tr>
<td width="20%" style="line-height: 30px; text-align:right;">
Invoice Number:<br>Lorry Number:<br>Date:</td>
<td width="30%" style="line-height: 30px; font-weight: bold;">
<?php echo $inno;?><br><?php echo $lno;?><br><?php echo $dat;?></td>
<td width="20%" style="line-height: 30px; text-align:right;">
Driver Name:<br>Driver Phone Number:<br>From-To:</td>
<td width="30%" style="line-height: 30px; font-weight: bold;">
<?php echo $dname;?><br><?php echo $dphone;?><br><?php echo $from;?> - <?php echo $to;?></td></tr>
</table>
</div>
<div class="col-lg-12 col-xl-12 col-md-12 col-12 pl-12 p-2 float-left" style="border-top: 1px #666 solid;">
  
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Lorry Freight<br/>
<b><? echo $lorrydetails['lorry_freight'];?></b>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 pl-4 p-2 float-left">
Lorry Advance<br/>
<b><? echo $lorrydetails['advance_given'];?></b>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 pl-4 p-2 float-left">
Return Freight<br/>
<b><? echo $lorrydetails['return_freight'];?></b>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Toll Expense<br/>
<b><? echo $lorrydetails['toll_expense'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Diesel Expense<br/>
<b><? echo $lorrydetails['diesel_expense'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Kilometer Travelled<br/>
<b><? echo $lorrydetails['kilometer_travelled'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Litres Used<br/>
<b><? echo $lorrydetails['litres_used'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Driver And Cleaner Salary<br/>
<b><? echo $lorrydetails['cleaner_driver_salary'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Lorry Maintenance<br/>
<b><? echo $lorrydetails['lorry_maintenance'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Others<br/>
<b><? echo $lorrydetails['others'];?></b>
</div>

<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Total Balance<br/>
<b><? echo $lorrydetails['total_balance'];?></b>
</div>

</div>







</body>

</html>