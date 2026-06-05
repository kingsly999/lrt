<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
$city=$obj->getcity();
$codee=$obj->getcode();
?>
<form method="post" enctype="multipart/form-data">
  <div class="w-100  float-left  px-2">
<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left" style="width:40%; font-size: 22px;"><b>
City Status</b> <br/>
</div>
    
<div class="w-100  float-left  px-2">

<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
From Date<br/>
<input type="text" name="fromdate" class="textbox date from-date" onchange="citycount()" required  style="width: 100% !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">
To Date<br/>
<input type="text" name="todate" class="textbox date to-date" onchange="citycount()" required  style="width: 100% !important;" />
</div>
<div class="col-lg-2 col-xl-2 col-md-2 col-6 p-1 float-left">

From City <br/>
<select name="code"  class="select2" onchange="citystock()" id="code" style="width:100%;" required/>
<option value="">From City</option>
<?php while($val=mysql_fetch_assoc($codee)){
   

?>
<option value="<?php echo $val['code']; ?>" ><?php echo $val['code']; ?></option>
<?php } ?>
</select>
</div>
<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left citylist">
Delivered Place <br/>
<select   class="select2 " style="width:95%;">
<option value="">Select city</option>

</select>   
</div>

<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left cityajax" style="display:none;">

</div>
<div class="col-lg-2 col-xl-2 col-md-3 col-6 p-1 float-left">
Delivery Status <br/>
<select   class="select2 " onchange="citystock()" id="delivery" style="width:95%;">
    <option value="">Select Status</option>
<option value="0">Not Delivered</option>
<option value="1">Delivered</option>
</select>   
</div>
</div>
</form>
<div class="w-100 float-left" id="account_table"></div>

<script>

function citycount(){
		var fromdate=$(".from-date").val();
		var todate=$(".to-date").val();
	
		var action="citystatus";
		$.ajax({
					type:'post',
					url:'ajax_data.php',
					data:{fromdate:fromdate,todate:todate,action:action},
					success:function(response){
						$(".cityajax").html(response);
							$(".citylist").hide();
							$(".cityajax").show();
					}
		});
	}
	function citystock(){
		var fromdate=$(".from-date").val();
		var todate=$(".to-date").val();
	    var city=$("#city").val();
	       var code=$("#code").val();
	     var delivery=$("#delivery").val();
		var action="citystock";
		$.ajax({
					type:'post',
					url:'viewcitystock.php',
					data:{fromdate:fromdate,todate:todate,city:city,code:code,delivery:delivery,action:action},
					success:function(response){
						$("#account_table").html(response);
						
					}
		});
	}
</script>
</body>
</html>