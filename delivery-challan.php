<?
extract($_REQUEST);
require_once"print_header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
//$code=$_SESSION['admincode'];

if(!empty($code)){
	$stock=mysql_fetch_assoc($obj->getlrcode($searchlrno,$code));
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);
	$descnames=explode("~~~~",$stock['desc_names']);
	$headprofile=$obj->getprofile();
	$stockid=$stock['id'];
		$lrno=$stock['stock_num'];
}
else{
	header('Location:add-stock.php');
}
if(isset($updatereceived)){
   
	$obj->updatereceivedamount($lrno,$id,$stockid,$status);
}
if(!empty($stock)){	
?>
<style>
    #s2id_autogen4{float:right;margin-right:30px;}
</style>
<!--<div class="w-100 float-left">
<div class="w-100 text-center float-left" style="background-color: #fff; height:25px;">
<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>
</div>

</div>-->
<div class="float-left px-4" style="width:70%; margin-bottom: 20px;">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
<tr>
<td width="49%" style="padding-left:9%; line-height:30px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consignorname']?></b><br>
<b> <?=$stock['consignorcity']?></b> - <i><?=$stock['consignormob']?></i><br>
<?=$stock['consignorgst']?></td>

<td width="33%" style="padding-left:2%; line-height:32px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consigneename']?></b><br>
<b><?=$stock['consigneecity']?></b> - <i><?=$stock['consigneemob']?></i><br>
<?=$stock['consigneegst']?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
<div class="float-left px-4" style="width:100%; margin-top: 15px; ">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><b><?=$noofitems[$i]?></b></td><td><b><?=$descnames[$i]?></b></td><td WIDTH="13%" align=right><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top:15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td align=right WIDTH="13%"><b>&nbsp;</b></td></tr>
</table>
<table border="0" width="100%" align="center" cellpadding="5">
<tr>
<td width="3%" style="border-top:2px solid";><b><? echo array_sum($noofitems);?></b></td>
<td width="70%" style="float:right";> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><? if($stock['weight']!=0){ echo round($stock['weight'],2);}?></b></td><td width="13%" align=right><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td></tr>
</table> 
</div>

</div>
<div style="width:28%;float:left; border-left: 1px #333 dashed;" class="px-4">
    <h5 style="text-align:center;"><b>Delivery Details</b></h5>
    <form method="post" style="width:100%;float:left;">
        <div style="width:100%;float:left;">
           <? if ($stock['delivery_status']==0) { echo "<b>Not Delivered</b>";}
           if ($stock['delivery_status']==1) { echo "<b>Delivered</b>";} 
            
           $rdate=date("d/m/Y",strtotime($stock['received_date']));
           echo " - ".$rdate;?>
        </div>
        
        <div style="width:100%;float:left; margin:1% 0;">
          <b> Received Amount</b> - <?=$stock['received_amount']?>  
        </div>
        <div style="width:100%;float:left;">
            <?=$stock['comment']?>  <br /><Br />Goods Received in Good Condition<br /><br /><br />Signature
        </div>

         
    </form>
</div>

</div>
</div>

<? }else{ ?>
<div class="w-100 float-left p-5 text-center"><b style="color:red;">Please enter correct LR Number</b></div>
<? } ?>

<?
extract($_REQUEST);
include"print_header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
//$code=$_SESSION['admincode'];

if(!empty($code)){
	$stock=mysql_fetch_assoc($obj->getlrcode($searchlrno,$code));
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);
	$descnames=explode("~~~~",$stock['desc_names']);
	$headprofile=$obj->getprofile();
	$stockid=$stock['id'];
		$lrno=$stock['stock_num'];
}
else{
	header('Location:add-stock.php');
}
if(isset($updatereceived)){
   
	$obj->updatereceivedamount($lrno,$id,$stockid,$status);
}
if(!empty($stock)){	
?>
<style>
    #s2id_autogen4{float:right;margin-right:30px;}
</style>
<!--<div class="w-100 float-left">
<div class="w-100 text-center float-left" style="background-color: #fff; height:25px;">
<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>
</div>

</div>-->
<div class="float-left px-4" style="width:70%">
<table width="100%" align="center" cellpadding="3">
<tr><td></td><td></td>
<td align=center><b><?=date('d-m-Y',strtotime($stock['created_on']))?></b></td></tr>
<tr>
<td width="49%" style="padding-left:9%; line-height:30px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consignorname']?></b><br>
<b> <?=$stock['consignorcity']?></b> - <i><?=$stock['consignormob']?></i><br>
<?=$stock['consignorgst']?></td>

<td width="33%" style="padding-left:2%; line-height:32px; font-size:18px;">
<b style="font-size:20px;"><?=$stock['consigneename']?></b><br>
<b><?=$stock['consigneecity']?></b> - <i><?=$stock['consigneemob']?></i><br>
<?=$stock['consigneegst']?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
<div class="float-left px-4" style="width:100%; margin-top: 15px; ">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><b><?=$noofitems[$i]?></b></td><td><b><?=$descnames[$i]?></b></td><td WIDTH="13%" align=right><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top:15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td align=right WIDTH="13%"><b>&nbsp;</b></td></tr>
</table>
<table border="0" width="100%" align="center" cellpadding="5">
<tr>
<td width="3%" style="border-top:2px solid";><b><? echo array_sum($noofitems);?></b></td>
<td width="70%" style="float:right";> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><? if($stock['weight']!=0){ echo round($stock['weight'],2);}?></b></td><td width="13%" align=right><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td></tr>
</table> 
</div>

</div>
<div style="width:28%;float:left; border-left: 1px #333 dashed;" class="px-4">
    <h5 style="text-align:center;"><b>Delivery Details</b></h5>
    <form method="post" style="width:100%;float:left;">
        <div style="width:100%;float:left;">
           <? if ($stock['delivery_status']==0) { echo "<b>Not Delivered</b>";}
           if ($stock['delivery_status']==1) { echo "<b>Delivered</b>";} 
            
           $rdate=date("d/m/Y",strtotime($stock['received_date']));
           echo " - ".$rdate;?>
        </div>
        
        <div style="width:100%;float:left; margin:1% 0;">
          <b> Received Amount</b> - <?=$stock['received_amount']?>  
        </div>
        <div style="width:100%;float:left;">
            <?=$stock['comment']?>  <br /><Br />Goods Received in Good Condition<br /><br /><br />Signature
        </div>

         
    </form>
</div>
</div>
</div>

<? }else{ ?>
<div class="w-100 float-left p-5 text-center"><b style="color:red;">Please enter correct LR Number</b></div>
<? } ?>
<script>$( function() {
    $( "#datepicker" ).datepicker();
  } );
  $(document).ready(function(){
      $(".navbar").hide();
      $(".updatebutton").hide();
      $(".deliverychallan").hide();
      window.print(); 
  });
  </script>