<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$lorry=$obj->getlorrydetails();
if(isset($addlorry)){
	$obj->addlorry();
}
$admin=$obj->getprofile();
$adminid=$_SESSION['adminid'];

$otheradmin=mysql_query("select city from admin where id !='$adminid' and city!='' ");
if(isset($updatelorry)){
	$obj->updatelorry($id);
}

if(isset($id)){
$select=$obj->select_lorry_details($id);
$selectuser=mysql_fetch_assoc($select);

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
<script>
$(function(){
	$("#date").change(function(){
	var date=$(this).val();
	var action="getlorrydetailsbydate";
	$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          date:date,
		  action:action
        },
        success:function(response) {
			$('#lorryAddDetails').html(response);
        }
      });
	});
});
 $( function() {
    $( "#datepicker" ).datepicker();
  } );
</script>
<div class="wraper">
   
<form method="post">
<div class="w-100  float-left  px-2">

<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-2 float-left">
Date<br/>
<input type="text"  name="date" class="textbox <? if ($id=='') { echo 'date';} ?>" <? if ($id!='') { ?> id="datepicker" <? } ?> value="<? if ($selectuser['created_on']!='') { echo date("d/m/Y",strtotime($selectuser['created_on'])); } ?>" required style="width: 100px !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Lorry Number<br/>
<input type="text" name="lorryno" class="textbox" value="<? echo $selectuser['lorry_no'] ?>" required  style="width: 100% !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Driver Name<br/>
<input type="text" name="drivername" class="textbox" value="<? echo $selectuser['driver_name'] ?>" required  style="width: 100% !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
Driver Phone<br/>
<input type="text" name="driverno" class="textbox" value="<? echo $selectuser['driver_phone'] ?>" required  style="width: 100% !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
From<br/>
<input type="text"  name="from_lo" class="textbox"  value="<?=($admin['city']!='')?$admin['city']:$selectuser['from']; ?>" style="width: 100% !important;"  readonly/>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-6 p-2 float-left">
To<br/>
<select name="to_lo"  class="select2"  style="width:100%;" required/>
<option value="0">To city</option>
<?php while($val=mysql_fetch_assoc($otheradmin)){
    $sel='';
if ($val['city']== $selectuser['to']) {
    $sel='selected';
}
?>
<option value="<?php echo $val['city']; ?>" <? echo $sel;?>><?php echo ucfirst($val['city']); ?></option>
<?php } ?>
</select>
</div>
<div class="col-lg-1 col-xl-1 col-md-4 col-6 p-2 float-left"><br />
<?php if(isset($id)){ ?>
	<input type="submit" name="updatelorry" value="Update Lorry" class="button"/>
<?}else{?>
<input type="submit" name="addlorry" value="Add Lorry" class="button"/>
<? } ?>
</div>
</div>
</form>
<hr>
<div id="lorryAddDetails" class="w-100 px-1 float-left">
<table class="table table-striped">
<tr>
<th>Lorry #</th>
<th>Driver Name</th>
<th>Driver Phone</th>
<th>From</th>
<th>To</th>
<th>Edit</th>
</tr>
<?$count=mysql_num_rows($lorry);
if(!$count){?>
	<tr><td  align="center" colspan="5">No Lorry added today!</tr>
<?}else{ 
while($val=mysql_fetch_assoc($lorry)){?>
<tr>
<td><?=$val['lorry_no']?></td>
<td><?=$val['driver_name']?></td>
<td><?=$val['driver_phone']?></td>
<td><?=$val['from']?></td>
<td><?=$val['to']?></td>
<td><a href="add-lorry.php?id=<?=$val['id']?>"><img src="images/edit.png"></a></td>
</tr>
<?}}?>
</table>
</div>

</div>

</body>
</html>