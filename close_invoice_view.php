<?php

extract($_REQUEST);

require_once"header.php";

require_once"Database/clsuser.php";

$obj=new user();

$ind=$_GET['ino'];

$invo=mysql_query("select * from add_invoice where invoice_no=$ind");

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

  and stock.code='$code' order by cdd.client_city desc");

  

  //stock.id in (select stock_id from assign_stock where invoice_id='$id')

 



 

  

 	$sql1=mysql_query("SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay 

FROM   stock

left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id

  WHERE stock.id in (select stock_id from assign_stock where invoice_id='$id') and cdd.client_city in ('".implode("','",$subcity)."')

  and stock.code='$code' order by cdd.client_city desc");

	$dat=date('d-m-Y',strtotime($date));

	

  if(isset($_POST["saveinvoice"])){

    $datereplace=str_replace("/","-",$_POST["deposited_date"]);

    $depositdate=date('Y-m-d',strtotime($datereplace));

    

    $updateinvoice=mysql_query("Update add_invoice set deposited_to_bank='".$_POST["deposited_bank"]."',bank_date='".$depositdate."',bank_expense='".$branch_expense."',description='".$description."',actual_deposit='".$_POST['actual_deposit']."' where id='".$_POST["invoiceid"]."'");

   echo "<script>window.location='close_invoice.php'</script>";

    

}	

	

  if(isset($_POST["closeinvoice"])){

    $datereplace=str_replace("/","-",$_POST["deposited_date"]);

    $depositdate=date('Y-m-d',strtotime($datereplace));

    

    $updateinvoice=mysql_query("Update add_invoice set deposited_to_bank='".$_POST["deposited_bank"]."',bank_date='".$depositdate."',bank_expense='".$branch_expense."',description='".$description."',status='Closed',actual_deposit='".$_POST['actual_deposit']."' where id='".$_POST["invoiceid"]."'");

   echo "<script>window.location='close_invoice.php'</script>";

    

}	

	

	

$stocktopay=$obj->gettopaystock($id);

$paydetails=mysql_fetch_assoc($stocktopay);	

	

$topay=$paydetails["topay"];	

	

?><head>

     <link rel="stylesheet" href="css/bootstrap.min.css">

     <link rel="stylesheet" href="css/jquery-ui.min.css">

</head>

 <script>

     window.onload = function () {

   // window.print();

}

 </script>

 

<style>

    .closeinvoiceli{

        background-color:#663399;

    }

    .closeinvoice{

        color: yellow !important;

        font-weight:bold !important;

    }

    

</style>

 

<body>
<div class="col-lg-12 col-xl-12 col-md-12 col-12 float-left px-2" style="padding: 15px 0;">
<input type="hidden" class="topay" value="<?php echo $topay;?>">
<input type="hidden" class="freightbalance" value="<?php echo $freight_balance;?>">
<input type="hidden" class="forwardfreight" value="<?php echo $forward;?>">
<table width="90%" align="center" style="margin-top:10px;">
<tr>
<td><b>Invoice #</b><br><?php echo $inno;?></td>
<td><b>Lorry #</b><br><?php echo $lno;?></td>
<td><b>Date</b><br><?php echo $dat;?></td>
<td><b>Driver Name</b><br><?php echo $dname;?></td>
<td><b>Driver Phone #</b><br><?php echo $dphone;?></td>
<td><b>From-To </b><br><?php echo $from;?> - <?php echo $to;?></td>
</tr>
</table>
</div>

 

<div class="col-lg-12 col-xl-12 col-md-12 col-12 float-left p-2" style="border-top: 1px solid #666;">
<form method="post" style="">   
<div class="col-lg-1 col-xl-1 col-md-1 col-1 float-left">&nbsp;</div>


<!--<b style="font-size:30px;">LRT Logistics</b>-->

<div class="col-lg-3 col-xl-3 col-md-3 col-3 p-2 float-left">
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">Collection (To Pay)</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right"><b><?php if($topay!=''){ echo $topay;}else{echo 0;}?></b></div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left"><br>Lorry Freight</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right"><br><b><?php if($freight!=''){ echo $freight;}else{echo 0;}?></b></div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">Lorry Advance</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right" style="border-bottom:1px solid #333 !important;"><b><?php if($advance!=''){echo $advance;}else{echo 0;}?></b></div>
    <div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">Freight Balance</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right"><b><?php if($freight_balance!=''){ echo $freight_balance;}else{echo 0;}?></b></div>
    <div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">Forward Freight</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right" style="border-bottom:1px solid #333 !important;"><b><?php if($forward!=''){echo $forward;}else{echo 0;}?></b></div>
    <div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">Total Receivable</div>
	<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left text-right"><b><?php 
	$freighttotal=$freight_balance+$forward;
	$totalreceive=$topay-$freighttotal;
	echo $totalreceive;
	?></b></div>
</div>



<div class="col-lg-1 col-xl-1 col-md-1 col-1 float-left">&nbsp;</div>

<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">Branch Expenses</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
<input type="number"  name="branch_expense" class="textbox" onKeyUp="calbranchexpense(this)" value="<?php echo $invoice['bank_expense'];?>" style="width: 90% !important;"/>
</div>

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">To be Deposited in Bank</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
    <input type="hidden" name="deposited_bank" class="deposited_bank" value="<?php echo $invoice['deposited_to_bank'];?>">
    <b class="deposited_bank_text" style="width: 90% !important;"><?php echo $invoice['deposited_to_bank'];?></b>
    &nbsp;&nbsp;
<!--<input type="text"  name="deposited_bank" class="textbox deposited_bank"  value="" style="width: 90% !important;"/>-->
</div>
<br>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">Actual Deposit</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
<input type="number"  name="actual_deposit" class="textbox"  value="<?php echo $invoice['actual_deposit'];?>" style="width: 90% !important;"/>
</div> 
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">Date</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
<input type="text"  name="deposited_date" class="textbox date fromdate"  value="<?php $depositdatedisplay=date('d/m/Y',strtotime($invoice['bank_date']));echo $depositdatedisplay;?>" style="width: 40% !important;"/>
</div> 

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">Description</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">
<input type="text"  name="description" class="textbox"  value="<?php echo $invoice['description'];?>" style="width: 90% !important;"/>
</div> 
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">&nbsp;</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-1 float-left">  
<input type="hidden" name="invoiceid" value="<?php echo $id;?>">
<button type="submit" class="button" name="saveinvoice" style="margin-top: 8%;">Save Details</button>
<button type="submit" class="button" name="closeinvoice" onClick="return confirm('Are you sure want to Close The Invoice?')" style="margin-top: 8%;">Close Invoice</button>
</div>

</div>

</form>







<div>

<!--<table class="table" width="90%" align="center">

<tr>

<th width="15%">LR # / Date</th>

<th width="15%">Consignor Details</th>

<th width="15%">Consignee Details</th>

<th width="5%">Item</th>

<th width="5%">Weight</th>

<th width="10%">E-Way Bill #</th>

<th width="5%">Amount</th>

<th width="5%">Pay</th>

</tr>

<? $count=mysql_num_rows($sql);

$count1=mysql_num_rows($sql1);

if(!$count && !$count1){?>

	<tr><td  align="center" colspan="8">No Stock Pending</td></tr>

<?}else{

 while($val=mysql_fetch_assoc($sql)){

 $date=date('d-m-Y',strtotime($val['created_on']));

 switch ($val['pay']) {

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

<input type="hidden" name="stock" value="<?=$val['id']?>">

<td><?=$val['stock_num']?> / <?=$date?></td>

<td><b><?=$val['consignorname']?></b><br/><i><?

//=$val['consignorcity']

$consignorcity=mysql_fetch_assoc($obj->selectcity($val['consignorcity']));



echo $consignorcity['city'];

?></i></td>

<td><b><?=$val['consigneename']?></b><br/><i><?

//=$val['consigneecity']

$consigneecity=mysql_fetch_assoc($obj->selectcity($val['consigneecity']));



echo $consigneecity['city'];

?></i></td>

<td><b><? $item=explode("~~~~",$val['desc_no_of_items']);

$items=array_sum($item); echo $items;

?></b></td>

<td style= text-align:center;><?=round($val['weight'],2)?></td>

<td><?=$val['eway_bill']?></td>

<td  align='right'><?=$val['amount']?></td>

<td ><?=$pay;?></td>

</tr>

<?}?>

<hr>

<?while($val=mysql_fetch_assoc($sql1)){

 $date=date('d-m-Y',strtotime($val['created_on']));

 switch ($val['pay']) {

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

<!--<tr>

<input type="hidden" name="stock" value="<?=$val['id']?>">

<td><?=$val['stock_num']?> / <?=$date?></td>

<td><b><?=$val['consignorname']?></b><br/><i><?=$val['consignorcity']?></i></td>

<td><b><?=$val['consigneename']?></b><br/><i><?=$val['consigneecity']?></i></td>

<td><b><? $item=explode("~~~~",$val['desc_no_of_items']);

$items=array_sum($item); echo $items;

?></b></td>

<td style= text-align:center;><?=round($val['weight'],2)?></td>

<td><?=$val['eway_bill']?></td>

<td  align='right'><?=$val['amount']?></td>

<td ><?=$pay;?></td>

</tr> removed to close comment

 <?}}?>

</table>-->

</div>



</body>

</html>

<script>

     $( function() {

    $( "#datepicker" ).datepicker();

  } );

    function calbranchexpense(html){

        var branchexpense=$(html).val();

        var freightbalance=$(".freightbalance").val();

         var forwardfreight=$(".forwardfreight").val();

        $(".deposited_bank_text").text('');

        var topay=$(".topay").val();

        var totalexpense=Number(branchexpense)+Number(freightbalance)+Number(forwardfreight);

        var deposited_bank=Number(topay)-Number(totalexpense);

        

        $(".deposited_bank").val(deposited_bank);
        $(".deposited_bank_text").append(deposited_bank);
        

    }

</script>



