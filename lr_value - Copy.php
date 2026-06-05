<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
if(isset($addinvoice)){
	$obj->addinvoice();
}
$admin=$obj->getprofile();
$adminid=$_SESSION['adminid'];
$lno=$obj->getlno();
$name=$obj->getname();
$phn=$obj->getphone();
$invoice=$obj->gettransitinvoicedetailsclose();

$select_invoice=$obj->select_invoice_details();

$city=mysql_query("select c.* from city_details c where c.id='".$_GET['city']."'");
$selectuser=mysql_fetch_assoc($city);

if(isset($updateinvoice)){
	$obj->updateinvoice($id);
}

if(isset($_GET["delid"])){
    
    $updateinvoice=mysql_query("Delete from  add_invoice where id='".$_GET["delid"]."'");
   header("Refresh:0");
    
}

if(isset($_POST["invoiceid"])){
    
    $updateinvoice=mysql_query("Update add_invoice set status='Ontransit' where id='".$_POST["invoiceid"]."'");
   header("Refresh:0");
    
}

if(isset($id)){
$select=$obj->select_invoice_details($id);
$selectuser=mysql_fetch_assoc($select);

}




$assignstock=mysql_query("SELECT * FROM `city` where main_city='".$_GET['city']."'");
$addinvoicedetail=array();
$stockdetails='';
$currentcity='';
 while($valstock=mysql_fetch_assoc($assignstock)){
   $explodecity=explode(",",$valstock['sub_city']);
  //echo $valstock['sub_city']."</br>";
   	  array_push($explodecity,$valstock['main_city']);
     
      $implodecity=implode("','",$explodecity);
       //echo "SELECT id FROM `client_details` where client_city in ('".$implodecity."')";
      $addinvoice=mysql_query("SELECT id FROM `client_details` where client_city in ('".$implodecity."')");
	  //echo "SELECT id FROM `client_details` where client_city in ('".$implodecity."')";
      $clientid=array();
     	 while($clientdetails=mysql_fetch_assoc($addinvoice)){
           
             //var_dump($clientdetails);
			 if($clientdetails["id"]!=''){
      		 array_push($clientid,$clientdetails["id"]);   
             }			 
     		$currentcity=$clientdetails["city"];
          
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
		 
		
		 
		//var_dump($assignstockdetail);
   		
     $assignstockcount=mysql_query("SELECT stock_id FROM `assign_stock` WHERE `stock_id` in ('".$implodestock."')");
     $assignstockdetail=mysql_fetch_assoc($assignstockcount);  
	 $stockidarray=array();
	 foreach($assignstockdetail as $singlestock){
		 array_push($stockidarray,$singlestock["stock_id"]);
	 }
      $implodearray=implode("','",	$stockidarray);
	 // echo "SELECT * FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."') and id not in ('".$implodestock."')";
     //$stockdetails=mysql_query("SELECT * FROM `stock` WHERE `delivery_status` LIKE 'Booked' and consignee_id in ('".$implodeclient."') ");
    

	//$stockdetails=mysql_query("SELECT * FROM `stock` WHERE  consignee_id in ('".$implodeclient."')  and `delivery_status` LIKE 'booked'   ");
	
	$stockdetails=mysql_query("SELECT * FROM `stock` WHERE `delivery_status` LIKE 'booked' and consignee_id in (SELECT id FROM `client_details` WHERE `client_city` IN ('".$implodecity."') ORDER BY `id` ASC) and code='MAS' and id not in (select stock_id from assign_stock)");
	// echo "SELECT * FROM `stock` WHERE `delivery_status` LIKE 'booked' and consignee_id in (SELECT id FROM `client_details` WHERE `client_city` IN ('".$implodecity."') ORDER BY `id` ASC) and code='MAS' and id not in (select stock_id from assign_stock)";
	// var_dump("SELECT * FROM `stock` WHERE  consignee_id in ('".$implodeclient."')  and `delivery_status` LIKE 'booked'  and id not in (SELECT stock_id FROM `assign_stock` WHERE `stock_id` in ('".$implodestock."')) group by consignee_id");
	 //and  id not in(SELECT stock_id FROM `assign_stock`)
   // echo "SELECT count(*),sum(total) as total FROM `stock` WHERE  consignee_id in ('".$implodeclient."') and  id not in(SELECT stock_id FROM `assign_stock`)";
	// echo "SELECT * FROM `stock` WHERE `delivery_status` LIKE 'booked' and code='MAS' and consignee_id in ('".$implodeclient."') and  id not in(SELECT stock_id FROM `assign_stock`)";
    // $addinvoicedetail=mysql_fetch_assoc($stockdetails);   
	//`delivery_status` LIKE 'booked' and code='MAS' and
	
	
	
   
 }

 















?>
<style>
    .select2-drop {
        width:184px!important;
    }
    #s2idspan_2 {
        margin-top:7px;
    }
</style>

<style>
    .closelorryli{
        background-color:#663399;
    }
    .closelorry{
       color: yellow !important;
        font-weight:bold !important;
    }
    
</style>
<head>
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/jquery-ui.min.css">
</head>

<script>
$(function(){
	$(".fromdate").change(function(){
	var date=$(this).val();
	var action="getinvoicebydate";
	$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          date:date,
		  action:action
        },
        success:function(response) {
			$('#invoiceAddDetails').html(response);
        }
      });
	});
});

</script>
<div style="width:98%; float:left; margin: 0 1%;">
   

<div id="invoiceAddDetails" class="w-100 px-1 float-left">
<div class="col-lg-6 col-xl-6 col-md-6 col-6 float-left" style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
  <b>Unloaded LRs for <?php echo $selectuser["city"];?></b>
  </div>
<table class="table table-striped">
<tr>
<th>Sl No.</th>
<th>Consignee Name</th>
<th>Consignor Name</th>
<th>Type</th>
<th style="text-align:right;">Weight</th>  
<th style="text-align:right;">Amount</th>
</tr>
<?
 
 $count=mysql_num_rows($stockdetails);
 
if(!$count){?>
	<tr><td  align="center" colspan="8">No Data!</tr>
<?}else{ 
  $k=1;
  $pay='';
  $weighttotal=0;
   $amounttotal=0;
 while($valstock=mysql_fetch_assoc($stockdetails)){
	switch ($valstock['pay_type']) {
	    case 1:
	        $pay='To Pay';
	        break;
	    case 2:
	        $pay='Paid';
	        break;
	    case 3:
	        $pay='A/C';
	        break;
	} 
	 
	 ?>
<tr>
  <td><?php echo $k;?></td>
  <td><?php 
  $row1=mysql_query("SELECT * from client_details where id='".$valstock['consignee_id']."'");
  $rs=mysql_fetch_assoc($row1);
  echo $rs["client_name"];?></td>
  <td><?php 
       $row1=mysql_query("SELECT * from client_details where id='".$valstock['consignor_id']."'");
  	   $rs=mysql_fetch_assoc($row1);
  	echo $rs["client_name"]; 
    ?></td>
	<td><?php echo $pay;?></td>
  <td align="right"><?php echo number_format((float)$valstock["weight"], 2, '.', '');?></td>
  
  <td align="right"><?php echo $valstock["total"];?></td>
</tr>

<? $weighttotal=$weighttotal+$valstock["weight"];
   $amounttotal=$amounttotal+$valstock["total"];
$k++;                                                }}?>
<tr>
<td colspan="4" align="right" style="font-weight:bold;">Total</td>
<td colspan="" align="right" style="font-weight:bold;"><?php echo number_format((float)$weighttotal, 2, '.', '');?></td>
<td colspan="" align="right" style="font-weight:bold;" ><?php echo $amounttotal;?></td>
</tr>
</table>
</div>

</div>

</body>
</html>