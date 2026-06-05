<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
$codee=$obj->getcode();

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}

?>
<div class="wraper">
<? if ($_SESSION['type']==2 ) { ?>
<form action="updatereceivedamount.php">

<? } else { ?>

<form action="edit-stock.php?lrno=<? echo $searchlrno; ?>">

<? } ?>


<div class="w-100  float-left  px-2">

<b>Update LR</b><br/>
<div class="w-100  float-left  px-2">
<div class="w-25  float-left p-2">


<select name="code"  class="select2"  style="width:100%;" required/>
<option value="0">From City</option>
<?php while($val=mysql_fetch_assoc($codee)){
   

?>
<option value="<?php echo $val['code']; ?>" ><?php echo $val['code']; ?></option>
<?php } ?>
</select>
</div>
<div class="w-25  float-left p-2">

<input type="text" placeholder="LR Number" name="searchlrno" class="search" style="width:90%;float:left; padding:5px">
</div>
<div class="w-25 float-left p-2">

<button type="submit" style="float:left;">Search LR</button>
</div>

</div>
</div>