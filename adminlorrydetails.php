<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();

$city=$obj->getcity();

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
if(isset($del)){
	   
$obj->delete_lorry_details($del);
}
?>
<style>
.select2-drop {
    width:21% !important;
}
</style>
<div class="wraper">
<form method="post" enctype="multipart/form-data">
<div class="w-100  float-left  px-2">
    <b>Lorry Detail</b><br/>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
City &nbsp; 
<select name="city" id="city" onchange="lorrydetails()" class="select2" style="width:90%;">
<option value="">Select City</option>
<?php while($val=mysql_fetch_assoc($city)){?>
<option value="<?php echo $val['code']; ?>"><?php echo ucfirst($val['city']); ?></option>
<?php } ?>
</select>   
</div>
<div class="col-lg-1 col-xl-1 col-md-1 col-1 p-2 float-left">&nbsp;</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-2 float-left">
Date &nbsp; 
<input type="text" name="fromdate" class="textbox date fromdate" onchange="lorrydetails()" required  style="width: 85% !important;" />
</div>

</div>
</form>

</div>
<div class="w-100 float-left" id="lorry_details"></div>
<script>
lorrydetails();
function lorrydetails(){
		var date=$(".fromdate").val();
		var city=$("#city").val();
	
		var action="adminlorrydetails";
		$.ajax({
					type:'post',
					url:'ajax_data.php',
					data:{city:city,date:date,action:action},
					success:function(response){
						$("#lorry_details").html(response);
					}
		});
	}
</script>
</body>
</html> 