<?
extract($_REQUEST);

require_once"header.php";
$obj=new user();

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$stock=$obj->getinvoicestocksassign($id);

$addin=mysql_query("select * from add_invoice where id='$id'");
	$invoice=mysql_fetch_assoc($addin);
	$inno=$invoice['invoice_no'];
	$lno=$invoice['lorry_no'];
	$dname =$invoice['driver_name'];
	$dphone =$invoice['driver_phone'];
	$to=$invoice['tocity'];
	$from =$invoice['fromcity'];
	
$invoice=$obj->getinvoicestock();
if(isset($submit_stock)){
    $checkbox = $_POST['check'];     
    $chk="";  
    $ldate=date('Y-m-d',time());
    	
foreach($checkbox as $chk1)  
   {  
      $chk .= $chk1.",";  
   }
$chkk=explode(",",$chk);
    foreach ($chkk as $key => $value) {
        
if($value!=0){
mysql_query("insert into assign_stock(stock_id,invoice_id,assigned_date) values ('$value','$id','$ldate')") or die('error');
}}
    echo "<script>window.location='add-invoice.php';</script>";
}


?>
<!--script>
$(function(){
	
	/*$('#hiddate').val($('#date').val());
	$("#date").change(function(){
		$('#hiddate').val($('#date').val());
		var date=$(this).val();
		var action="getstockdate";
		$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          date:date,
		  action:action
        },
        success:function(response) {
			$('#stockdetailAssign').html(response);
        }
      });
	  var action="getlorrydate";
		$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          date:date,
		  action:action
        },
        success:function(response) {
			if(response){
				$('#lorryAssign').html('<option value="">Select Lorry</option>');
				  var responses=eval(response);
		  for(var i=0;i<responses.length;i++){
			
          var data=responses[i].split('~~~');
		  $('#lorryAssign').append('<option value ="'+data[0]+'">'+data[1]+'</option>');
			}
			}
			else{
			 $('#lorryAssign').html('<option value="">Select Lorry</option>');
			}
        }
      });
	});
});*/
</script-->
<style>
    .invoiceli{
        background-color:#663399;
    }
    .invoice{
       color: yellow !important;
        font-weight:bold !important;
    }
    
</style>
<div class="wraper" style="width:100%; float: left;">
<div class="wraper" style="width:100%; float: left;">
<b class="pl-4">Invoice Number: </b><?php echo $inno;?>
<b class="pl-4">Lorry Number: </b><font style="text-transform:uppercase;"><?php echo $lno;?></font>
<b class="pl-4">Driver Name: </b><font style="text-transform:uppercase;"><?php echo $dname;?></font>
<b class="pl-4">Driver Phone No: </b><?php echo $dphone;?>
<b class="pl-4">From  </b><?php echo $from;?>
<b class="p-2">-</b> <?php echo $to;?></div>
<div id="stockdetailAssign" class="w-100 float-left p-2 py-5">
<table class="table table-striped">
<tr>
<th width="45px"></th>
<th width="15%">LR # / Date</th>
<th>Consignor Details</th>
<th>Consignee Details</th>
<th width="5%">Item</th>
<!--<th width="5%">Weight</th>-->
<th width="10%">E-Way Bill #</th>
<th width="5%">Amount</th>
<th width="5%">Payment</th>
</tr>
<? $count=mysql_num_rows($stock);
if(!$count){?>
	<tr><td align="center" colspan="8">No Stock Pending</tr>
<?}else{
 while($val=mysql_fetch_assoc($stock)){
    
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
<form method="post">
<input type="hidden" name="stock" value="<?=$val['id']?>">
<td align="center"><input type="checkbox" name="check[]" value="<?=$val['id']?>">
</td>
<td><?=$val['stock_num']?> / <?=$date?></td>
<td><b><?=$val['consignorname']?></b><br/><i><?php

$consignorcity=mysql_fetch_assoc($obj->selectcity($val['consignorcity']));

echo $consignorcity['city'];



?></i></td>
<td><b><?=$val['consigneename']?></b><br/><i><?php

$consigneecity=mysql_fetch_assoc($obj->selectcity($val['consigneecity']));

echo $consigneecity['city'];

?></i></td>
<td><b><? $item=explode("~~~~",$val['desc_no_of_items']);
$items=array_sum($item); echo $items;
?></b></td>
<!--<td style= text-align:center;><?=round($val['weight'],2)?></td>-->
<td><?=$val['eway_bill']?></td>
<td  align='right'><?=$val['total']?></td>
<td ><?=$pay;?></td>


</tr>
 <?}?>
<tr><td align="center">
<input type="submit" name="submit_stock" value="Submit" class="button"></td></tr>
</table>
<?}?>
</form>
</div>
</div>
</body>
</html>