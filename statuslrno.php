<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$code=$_SESSION['admincode'];

if(!empty($searchlrno)){
	$stock=mysql_fetch_assoc($obj->getdelistockbylrno($searchlrno));
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);
	$descnames=explode("~~~~",$stock['desc_names']);
	$headprofile=$obj->getprofile();
}
else{
	header('Location:update-status.php');
}
if(isset($update)){
    $obj->updatedelistatus($searchlrno);
}
if(!empty($stock)){	
?>
<div class="w-100 float-left">
<div class="w-100 text-center float-left" style="background-color: #fff; height:25px;">
<!--<b><?=$headprofile['company_name']?></b><br/>
<font style="font-size:14px;"><?=$headprofile['company_address']?><br/>
<?=$headprofile['company_phone']?><br/></font>-->
</div>

</div>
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

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br><b><?=$stock['code'] ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>

<div class="float-left px-4" style="width:100%; margin-top: 15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px" style="font-weight:bold;text-align:center;"><?=$noofitems[$i]?></td><td><b><?=$descnames[$i]?></b></td><td WIDTH="13%" align=right></td></tr><?}?>
<tr><td colspan="3" style="text-align:right;"><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td></tr>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top:15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td width=13% align=right><b>&nbsp; &nbsp; &nbsp; </b></td></tr>
</table>
<table border="0" width="100%" align="center" cellpadding="5">
<tr>
    <td width="7%" style="border-top:1px solid;font-weight:bold;text-align:center;"><b><?=array_sum($noofitems);?></b></td>
<td width="27%"><b><? echo $stock['private_Mark'] ?></b></td>
<td width="32%"> &rArr; <b><?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    

 &rArr; <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><?if($stock['weight']!=0){echo round($stock['weight'],2);}?></b></td>
<td width="13%" style="text-align:right;"><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td>
</tr>
</table> 
</div>

</div>
<div style="width:28%;float:left; border-left: 1px #333 dashed;" class="px-4">
    <h5 style="text-align:center;"><b>Delivery Details</b></h5>
    <form method="post" style="width:100%;float:left;">
        <? if($stock["delivery_status"]==1){?>
        
        <div style="width:100%;float:left;">
<input type="radio" name="delivery"<?php if($stock['delivery_status']=="1"){ echo "checked";}?> value="1"> Booked
<input type="radio" name="delivery"<?php if($stock['delivery_status']=="3"){ echo "checked";}?> value="3" style="margin-left:2em"> Delivered
        </div>
        <div style="width:100%;float:left;">
          
            <b> <input type="text" name="date" class="textbox date fromdate"  required> </b>
        </div>
        <div style="width:100%;float:left; margin:1% 0;">
           <textarea class="textarea" name="delito" placeholder="Delivered To..."required><?echo $stock["delivered_to"]; ?></textarea>
        </div>
        <div style="width:100%;float:left; padding-top:5px;">
            <input type="submit" name="update" class="button"  value="Update Status" />
        </div>
<? }else{?> 
<div style="width:100%;float:left;">
    <b>Delivery Status: </b><?if($stock["delivery_status"]==3){ echo "Delivered";}elseif($stock["delivery_status"]==1){ echo "Booked";}?>
    </div>
        <div style="width:100%;float:left;">
            <b>Date: </b><?=date('d-m-Y',strtotime($stock['delivery_date'])); ?>
            </div>
        <div style="width:100%;float:left; margin:1% 0;">
         <b>Delivered To: </b><?echo $stock["delivered_to"]; ?>
            </div>
    <?}?>
    </form>
</div>
<? }else{ ?>
<div class="w-100 float-left p-5 text-center"><b style="color:red;">Please enter correct LR Number</b></div>
<? } ?>
</div>
