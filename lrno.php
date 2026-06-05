<?php
extract($_REQUEST); // extract($_REQUEST);  <-- Not recommended in PHP 8 (security risk)

// Replaced with safe assignments
$searchlrno = $_REQUEST['searchlrno'] ?? null;

require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
    exit;
}

$code=$_SESSION['admincode'] ?? "";

// Fetch stock if LR is provided
if(!empty($searchlrno)){

    $stockQuery = $obj->getstockdetailsbylrno($searchlrno, $code);
    $stock = $stockQuery ? mysqli_fetch_assoc($stockQuery) : [];

    if (!empty($stock)) {
	//$stock=mysql_fetch_assoc($obj->getstockdetailsbylrno($searchlrno,$code));
	$noofitems=explode("~~~~",$stock['desc_no_of_items']);
	$descnames=explode("~~~~",$stock['desc_names']);
	
    $headprofile = $obj->getprofile(); // You should return associative array from this function
    }
} else{
	header('Location:add-stock.php');
    exit;
}

?>;

<?php if (!empty($stock)) { ?>
<!-- if(!empty($stock)){?> -->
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

<b style="font-size:20px;"><?=htmlspecialchars($stock['consignorname']) ?></b><br>
<b> <?= htmlspecialchars($stock['consignorcity']) ?></b> - <i><?=htmlspecialchars($stock['consignormob']) ?></i><br>
<?= htmlspecialchars($stock['consignorgst']) ?></td>

<td width="33%" style="padding-left:2%; line-height:32px; font-size:18px;">
<b style="font-size:20px;"><?= htmlspecialchars($stock['consigneename']) ?></b><br>
<b><?=htmlspecialchars($stock['consigneecity']) ?></b> - <i><?= htmlspecialchars($stock['consigneemob']) ?></i><br>
<?= htmlspecialchars($stock['consigneegst']) ?></td>

<td align=center width=18% style="padding-top:30px;"><img alt="testing" src="barcode.php?text=<?=$stock['stock_num']?>" width="70%"  /><br><b><?=$code; ?> <?=$stock['stock_num']?></b>
</div>
</td>
</tr>
</table>

<div class="float-left px-4" style="width:100%; margin-top: 15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<?php for($i=0; $i<sizeof($descnames); $i++) {?><tr> <td width="70px" style="font-weight:bold;text-align:center;"><?=$noofitems[$i] ?></td><td><b><?= htmlspecialchars($descnames[$i]) ?></b></td>
    <td width="13%" align=right></td></tr> <?php } ?>
<tr><td colspan="3" style="text-align:right;"><b><?php if($stock['pay_type']!=3) echo $stock['amount']; ?></b></td></tr>
</table>
</div>

<div class="float-left px-4" style="width:100%; margin-top:15px;">
<table border="0" width="100%" align="center" cellpadding="5">
<tr><td></td><td width=13% align=right><b>&nbsp; &nbsp; &nbsp; </b></td></tr>
</table>

<table border="0" width="100%" align="center" cellpadding="5">
<tr>
    <td width="7%" style="border-top:1px solid;font-weight:bold;text-align:center;"><b><?= array_sum($noofitems);?></b></td>
<td width="27%"><b><?= htmlspecialchars($stock['private_Mark']) ?></b></td>
<td width="32%"> &rArr; <b>
    <?if($stock['delivery_type']==1){echo "Office Delivery";}else{echo "Door Delivery";}?> &nbsp; &nbsp; &nbsp;    
&rArr; 
 <? if($stock['pay_type']==1){echo "To Pay";} if($stock['pay_type']==3){echo "Account";} if($stock['pay_type']==2) {echo "Paid";} ?> &nbsp; </b></td>


<td  width="22%"><b><?if($stock['weight']!=0){echo round($stock['weight'],2);}?></b></td>
<td width="13%" style="text-align:right;"><b><? if($stock['pay_type']!=3){echo $stock['amount'];} ?></b></td>
</tr>
</table> 
</div>
<div class="w-100 float-left px-3 text-right"><a href="print-stock.php?lrno=<?=$searchlrno?>" class="btn btn-sm btn-primary" target="_new">Print</a></div>

</div>
<div style="width:28%;float:left; border-left: 1px #333 dashed;" class="px-4">
    <h5 style="text-align:center;"><b>Delivery Details</b></h5>
    <form method="post" style="width:100%;float:left;">
        <div style="width:100%;float:left;"><b>Delivery Status: <? if($stock ["delivery_status"]==0){echo 'Not Delivered';}else {echo 'Delivered';}?></b>
        </div>
        <div style="width:100%;float:left;">
            <?php
            if($stock['received_date']!='0000-00-00') {
            $rdate=date("d/m/Y",strtotime($stock['received_date']));
            } else {
                $rdate='-';
            }
            if($stock['received_amount']!='0') {
            $amount=$stock['received_amount'];
            } else {
                $amount='-';
            }
            if($stock['comment']!='') {
            $comment=$stock['comment'];
            } else {
                $comment='-';
            }
            ?>
            Date: <b><?=$rdate ?> </b>
        </div>
        <div style="width:100%;float:left; margin:1% 0;">
           Received Amount: <b><?=$amount?></b>
        </div>
        <div style="width:100%;float:left; padding-top:5px;">
            <i><b><?=$comment?></b></i>
        </div>

    </form>
</div>
<?php }else{ ?>
<div class="w-100 float-left p-5 text-center"><b style="color:red;">Please enter correct LR Number</b></div>
<?php } ?>
</div>
