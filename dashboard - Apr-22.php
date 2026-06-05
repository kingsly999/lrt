<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
if (isset($submit)) {
$obj->receiveamountinsert();
}
$user=$obj->receivedlist();

//$stock=$obj->getallgroupbilling();
$stock=$obj->getallgroupstock();
$stocke=$obj->getallgroupstockconsignee();
 $fetch=mysql_query("SELECT * FROM `billing_details`");
 $bb=mysql_fetch_array($fetch);
 
 $receivedpayment=mysql_query("SELECT * FROM `received_payment`");
$assignstock=mysql_query("SELECT * FROM `city`");

$invoiceidarray=array();
$i=1;
 

//$implodeinvoice=implode("','",$invoiceidarray);

$addinvoice=mysql_query("SELECT count(id)as rowcount,tocity as city FROM `stock` group by tocity");

//echo "SELECT ad.*,cd.city,count(ad.id)as rowcount  FROM `add_invoice` ad join `city_details` cd on cd.id=ad.city_id where ad.id in ('".$implodeinvoice."') group by cd.city";
?>
<html>
		   <script> $( function() {
    $( "#datepicker" ).datepicker();
  } );</script>
  <style>
    .dashboardli{
        background-color:#663399;
    }
    .dashboard{
       color: yellow !important;
        font-weight:bold !important;
    }
    
</style>
  
<style>
.msg {
    margin: 30px auto; 
    padding: 10px; 
    border-radius: 5px; 
    color: #3c763d; 
    background: #dff0d8; 
    border: 1px solid #3c763d;
    width: 50%;
    text-align: center;
}
.modal {
  display: none; 
  position: fixed; 
  z-index: 1;
  padding-top: 100px; 
  left: 0;
  top: 0;
  width: 100%; 
  height: 100%; 
  overflow: auto; 
  background-color: rgb(0,0,0); 
  background-color: rgba(0,0,0,0.4); 
}
.modal-content {
  background-color: #fefefe;
  margin: auto;
  padding: 10px;
  border: 1px solid #888;
  width: 40%;
}
.clse {
  color: #aaaaaa;
  font-size: 20px;
  text-align:right;
}
.clse:hover,
.clse:focus {
  color: #000;
  text-decoration: none;
  cursor: pointer;
}
#myBtn{
  background: none!important;
  border: none;
  padding: 0!important;
  color: #069;
  text-decoration: underline;
  cursor: pointer;
}
</style>

</head>
<body>
	<div class="wraper">
<div class="w-100  float-left px-2">
<div class="w-100  float-left">
    <div class="col-lg-6 col-xl-6 col-md-6 col-6 float-left" style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
  <b>Outstanding Collection</b>
  </div>
    <div class="col-lg-6 col-xl-6 col-md-6 col-6 float-left" style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
  <b>Unloaded LRs</b>
  </div>
  </div>
<div class="w-100  float-left px-2">
  <div class="w-100 px-1 float-left" id="tablediv">
<table class="table table-striped" style="width:48%;float:left; margin-right: 1%;">
<tr>
<th>Sl No.</th>
<th>Consignor Details</th>

<!--<th width="8%">LR Value</th>
<th width="12%">Received Value</th>-->
<th width="8%">Balance</th>
</tr>
<? $count=mysql_num_rows($stock);
if(!$count){?>
	<tr><td  align="center" colspan="8">No Bills</tr>
<?}else{
$k=0;
  $totalbalanceconsignor=0;
 while($val=mysql_fetch_assoc($stock)){
   
 $k++;
  if($val['consignor_id']!='0'){  
 $usernew=$obj->receivedlistconsignor($val['consignor_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignor_id']."'"); $rs=mysql_fetch_assoc($row1);
  }
  if(!empty($rs)){
 ?>
<tr>

<td><?php echo $k;?></td>
<td><?php //echo $val['consignor_id']."43243";
 if($val['consignor_id']!='0'){  
	$usernew=$obj->receivedlistconsignor($val['consignor_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignor_id']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['client_name']." (".$val['consignor_id'].")";
 }
  /* else{
 $usernew=$obj->receivedlistconsignee($val['consignee_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignee_id']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['client_name'];
 } */
?></i></td>
<?php $total=$val['total_value'];
   //echo $val['total_value']; ?>
<!--<td><?php $total=$val['total_value'];echo $val['total_value'];?></td>
<td><?php
   ?></td>-->
    <?php 
    $valreceive=array();
  $totalreceived='';
while($valreceive=mysql_fetch_assoc($usernew)){
//echo $valreceive["totalreceived"];
  if($valreceive["totalreceived"]!=""){
$totalreceived=$valreceive["totalreceived"];
  }
} 
   //echo $totalreceived;
    ?>
<td style="text-align:right;"><?php $balanceconsignor=$total-$totalreceived;
   echo $balanceconsignor; 
   
   $totalbalanceconsignor=$totalbalanceconsignor+$balanceconsignor; ?></td>

</tr>
  <? }}}?>
</table>





  <table class="table table-striped" style="float:right; width: 50%;">
 	 <tr>
    	<td><b>City</b></td>
    	<td align=right><b>LR Count</b></td>
       <td align=right><b>Weight</b></td>
       <td align=right><b>Total Amount</b></td>
    </tr>
    
 <?php  
    $k=0;
    $s=1;
    
    while($valstock=mysql_fetch_assoc($assignstock)){
   //array_push($invoiceidarray,$valstock['sub_city']);
   $explodecity=explode(",",$valstock['sub_city']);
  //echo $valstock['sub_city']."</br>";
   	  array_push($explodecity,$s);
     
      $implodecity=implode("','",$explodecity);
       //echo "SELECT id FROM `client_details` where client_city in ('".$implodecity."')";
      $addinvoice=mysql_query("SELECT id FROM `client_details` where client_city in ('".$implodecity."')");
      $clientid=array();
     	 while($clientdetails=mysql_fetch_assoc($addinvoice)){
           
             //var_dump($clientdetails);
      		 array_push($clientid,$clientdetails["id"]);         
     		
           
   		 }	
         //var_dump($clientid);
       $implodeclient=implode("','",$clientid);
        
		$stockdetailsfirst=mysql_query("SELECT id FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."')");
        $stockidsarray=array();
		 while($stockids=mysql_fetch_assoc($stockdetailsfirst)){
           
             //var_dump($clientdetails);
      		 array_push($stockidsarray,$stockids["id"]);         
     		
           
   		 }	
		 $implodestock=implode("','",$stockidsarray);
		 
		
		 
		//echo "SELECT count(*) as count,sum(total) as total,sum(weight) as total_weight,id FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."')";
   		//$stockdetails=mysql_query("SELECT count(*) as count,sum(total) as total,sum(weight) as total_weight,id FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."') and code='MAS'");
       // $addinvoicedetail=mysql_fetch_assoc($stockdetails);
     
         $assignstockcount=mysql_query("SELECT count(*) as countval,stock_id FROM `assign_stock` WHERE `stock_id` in ('".$implodestock."')");
        $assignstockdetail=mysql_fetch_assoc($assignstockcount);   
	  
	  $stockdetails=mysql_query("SELECT  count(*) as count,sum(total) as total,sum(weight) as total_weight FROM `stock` WHERE `delivery_status` LIKE 'booked' and consignee_id in (SELECT id FROM `client_details` WHERE `client_city` IN ('".$implodecity."') ORDER BY `id` ASC) and code='MAS' and id not in (select stock_id from assign_stock)");
	  $addinvoicedetail=mysql_fetch_assoc($stockdetails);
	  
	  
	  //echo "SELECT count(*) as count,sum(total) as total,sum(weight) as total_weight,id FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."')";
     // echo "SELECT count(*) as countval,stock_id FROM `assign_stock` WHERE `stock_id` in ('".$implodestock."')";
	  ?>
     	 <tr>
              <td><?php  if($s==1){echo "Tirunelveli";}elseif($s==2){ echo "Nagercoil"; }elseif($s==3){ echo "Tuticorin";}?></td>
				  <td style="text-align:right;"><a href="lr_value.php?city=<?php echo $valstock["main_city"];?>" target="_blank"><?php $lrcount=$addinvoicedetail["count"];echo $lrcount; //-$assignstockdetail["countval"];?></a></td>
          	  <td style="text-align:right;"><?php $splitstr=explode(".",$addinvoicedetail["total_weight"]); echo $splitstr[0];?></td>
           	  <td style="text-align:right;"><?php echo $addinvoicedetail["total"];?></td>
    		</tr>
      
<?php 	$s++;}

  ?>
  
<?php  
  $i++;
 //}
  ?>  
    
      
    </table>

</div>
<div class="w-100 px-1 float-left">
<table class="table table-striped" style="width:48%;float:left; margin-right: 1%;">
<tr>
<th>Sl No.</th>
<th>Consignee Details</th>

<!--<th width="8%">LR Value</th>
<th width="12%">Received Value</th>-->
<th width="8%">Balance</th>
</tr>
<? $count=mysql_num_rows($stocke);
if(!$count){?>
	<tr><td  align="center" colspan="8">No Bills</tr>
<?}else{
$k=0;
  $totalbalance=0;
 while($val=mysql_fetch_assoc($stocke)){
   
 $k++;
  if($val['consignee_id']!='0'){  
 $usernew=$obj->receivedlistconsignor($val['consignor_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignor_id']."'"); $rs=mysql_fetch_assoc($row1);
  }
  if(!empty($rs)){
 ?>
<tr>

<td><?php echo $k;?></td>
<td><?php //echo $val['consignor_id']."43243";
 if($val['consignee_id']!='0'){  
$usernew=$obj->receivedlistconsignee($val['consignee_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignee_id']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['client_name']." (".$val['consignee_id'].")";
 }
  /* else{
 $usernew=$obj->receivedlistconsignee($val['consignee_id']);
   $row1=mysql_query("SELECT * from client_details where id='".$val['consignee_id']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['client_name'];
 } */
?></i></td>
<?php $total=$val['total_value'];
   //echo $val['total_value']; ?>
<!--<td><?php $total=$val['total_value'];echo $val['total_value'];?></td>
<td><?php
   ?></td>-->
    <?php 
    $valreceive=array();
  $totalreceived='';
while($valreceive=mysql_fetch_assoc($usernew)){
//echo $valreceive["totalreceived"];
  if($valreceive["totalreceived"]!=""){
$totalreceived=$valreceive["totalreceived"];
  }
} 
   //echo $totalreceived;
    ?>
<td style="text-align:right;"><?php $balance=$total-$totalreceived;
   echo $balance; 
   
   $totalbalance=$totalbalance+$balance; ?></td>

</tr>
  <? }}}?>
</table>  
	 <table class="table table-striped" style="float:right; width: 50%;">
	 <tr>
	 <td style="border-bottom: 2px solid #663399; border-top: 2px solid #663399;"><b style="color: #663399;">Total Outstanding Collection</b></td>
	 <td style="text-align:right; font-weight: bold; color: #663399;border-bottom: 2px solid #663399; border-top: 2px solid #663399;"><?php $finaltotal=$totalbalance+$totalbalanceconsignor; echo $finaltotal; ?></td>
       
	 </tr>
	 </table>
 </div> 
  <!--<script src="https://code.highcharts.com/highcharts.js"></script>
<script src="https://code.highcharts.com/modules/exporting.js"></script>
<script src="https://code.highcharts.com/modules/export-data.js"></script>
<script src="https://code.highcharts.com/modules/accessibility.js"></script>

<figure class="highcharts-figure">
  <div id="container"></div>
  
</figure>-->
  
<!-- <table class="table table-striped">
 <thead>
	<th>Number Of Bills</th>
	<th>Total Amount</th>
	<th>Received Amount</th>
 </thead>
	 <tr>
	 <?php 
	 $i=0;
		$totalval=0;
	 while($val=mysql_fetch_assoc($fetch)){ 
		$totalval+=$val["total_value"];
		$i++;
	  } 
	  while($receivedval=mysql_fetch_assoc($receivedpayment)){ 
		$totalreceived+=$receivedval["total_value"];
		
	  } 
	  
	  
	  $totalunpaid=$totalval-$totalreceived;
	  ?>
		<td><?php echo $i;?></td>
		<td><?php echo $totalval;?></td>
		<td><?php echo $totalreceived;?></td>
	 </tr>
 
 
 </table>-->


</div>
  <script>
  		Highcharts.chart('container', {
  chart: {
    plotBackgroundColor: null,
    plotBorderWidth: null,
    plotShadow: false,
    type: 'pie'
  },
  title: {
    text: 'Total Account'
  },
  tooltip: {
    pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
  },
  accessibility: {
    point: {
      valueSuffix: '%'
    }
  },
  plotOptions: {
    pie: {
      allowPointSelect: true,
      cursor: 'pointer',
      dataLabels: {
        enabled: true,
        format: '<b>{point.name}</b>: {point.percentage:.1f} %'
      }
    }
  },
  series: [{
    name: 'Brands',
    colorByPoint: true,
    data: [{
      name: 'Paid Amount',
      y: <?php echo $totalval;?>,
      sliced: true,
      selected: true
    }, {
      name: 'Unpaid Amount',
      y: <?php echo $totalunpaid;?>
    }]
  }]
});
  
  
  
  
  
  
  
  
  
  </script>
  
  
  

</body>
</html>