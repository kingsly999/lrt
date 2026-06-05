<?
extract($_REQUEST);
require_once"header.php";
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

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>
<div class="float-left px-4" style="width:100%; margin-top: 15px; ">
<table border="0" width="100%" align="center" cellpadding="5">
<? for($i=0;$i<sizeof($descnames);$i++){?><tr><td width="70px"><b><?=$noofitems[$i]?></b></td><td><b><?=$descnames[$i]?></b></td><td WIDTH="13%" align=right><b><? if($stock['pay_type']!=3){echo $stock['amount']-5;} ?></b></td></tr><?}?>
</table>
</div>
<div class="float-left px-4" style="width:100%; margin-top:15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td align=right WIDTH="13%"><b>&nbsp; &nbsp; &nbsp; 5</b></td></tr>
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
    <h5 style="text-align:center;"><b>Update Details</b></h5>
    <form method="post" style="width:100%;float:left;">
        <div style="width:100%;float:left;">
           
            Status <select name="status"  class="select2"  style="width:60%;float:right;margin-right:30px;" required/>
<option value="">Select Status</option>
<option value="0" <? if ($stock['delivery_status']==0) {echo 'selected'; } ?> >Not Delivered</option>
<option value="1"  <? if ($stock['delivery_status']==1) {echo 'selected'; } ?>>Delivered</option>


</select> 
        </div>
        <div style="width:100%;float:left;">
            <? 
           
            $rdate=date("d/m/Y",strtotime($stock['received_date']));
            
            ?>
            Date <input type="text"  name="receiveddate" class="textbox fromdate" id="datepicker" value="<? echo $rdate; ?>"  style="width: 100px !important; float:right; margin-right: 10%;"/>  
        </div>
        <div style="width:100%;float:left; margin:1% 0;">
           Received Amount  <input type="text"  name="receivedamount" class="textbox " placeholder="Amount" value="<?=$stock['received_amount']?>" style=" margin-right: 10%; width: 100px !important; float:right;" />  
        </div>
        <div style="width:100%;float:left;">
            <input type="text"  name="comment" class="textbox " placeholder="Comment" value="<?=$stock['comment']?>" style="width: 90% !important; height: 60px;" />  
        </div>

         <div style="width:100%;float:left; text-align:center;"><br>
            <input type="submit"  name="updatereceived" value="Update Details" style="width: auto !important;cursor:pointer;" />  
        </div>
    </form>
</div>
<div class="w-100 float-leftt" style="text-align: center;"><b style="margin:50px;"><a target="_blank" href="delivery-challan.php?lrno=<? echo $_GET['lrno'];?>&id=<? echo $_GET['id'];?>&code=<?echo $_GET['code'];?>" target="_blank">Print Delivery Receipt</a></b></div>
</div>
</div>

<? }else{ ?>
<div class="w-100 float-left p-5 text-center"><b style="color:red;">Please enter correct LR Number</b></div>
<? } ?>
<script>$( function() {
    $( "#datepicker" ).datepicker();
  } );</script>