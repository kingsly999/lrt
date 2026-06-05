<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();


if(!isset($_SESSION['admin'])){
	header('Location:index.php');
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
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">
Arriving Date &nbsp; 
<input type="text" name="fromdate" class="textbox date fromdate" onchange="arrivedate()" required  style="width: 130px !important;" value="<? echo date("d/m/Y");?>" />
</div>

</div>
</form>

</div>
<div class="w-100 float-left" id="lorry_arrive"></div>
<script>
arrivedate();
function arrivedate(){
		var date=$(".fromdate").val();
		var action="arrivelorry";
		$.ajax({
					type:'post',
					url:'ajax_data.php',
					data:{date:date,action:action},
					success:function(response){
						$("#lorry_arrive").html(response);
					}
		});
	}
</script>
</body>
</html> 