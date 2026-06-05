<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$stock=$obj->getallstocks();
$lorry=$obj->getlorry();
if(isset($assignstock)){
	$obj->assignstock();
}
?>
<script>
$(function(){
	$("#date").change(function(){
		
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
			if(response){
				$('#stockAssign').html('<option value="">Select Stock</option>');
				  var responses=eval(response);
		  for(var i=0;i<responses.length;i++){
			
          var data=responses[i].split('~~~');
		  $('#stockAssign').append('<option value ="'+data[0]+'">'+data[1]+'</option>');
			}
			}
			else{
			$('#stockAssign').html('<option value="">Select Stock</option>');
			}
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
});
</script>
<div class="wraper">
<form method="post">
<div class="w-100  float-left  px-5">
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
Date<br/>
<input type="text" id="date" name="date" class="textbox" required />
</div>
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">

Select Stock<br/>
<select name="stock" id="stockAssign" class="textbox" REQUIRED >
<option value="">Select Stock</option>
<?foreach($stock as $key=>$val){
echo "<option value=".$key.">".$val." </option>";	
}?>
</select> 
</div>
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left">
Assign Lorry<br/>
<select name="lorry" id="lorryAssign" class="textbox" REQUIRED>
<option value="">Select Lorry</option>
<?foreach($lorry as $key=>$val){
echo "<option value=".$key.">".$val." </option>";	
}?>
</select> 
</div>
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left"><br/>
<input type="submit" name="assignstock" value="Assign Stock" class="button"/>
</div>
</div>
</form>
<hr>
<div id="stockdetailAssign" class="w-100 float-left px-5" style="display:none;">
<b>Stock Details</b> <br/>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Consignor Name <br/> <span id="consignorAssign"></span>
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Consignee Name <br/> <span id="consigneeAssign"></span>
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Amount (Rs.) <br/> <span id="amountAssign"></span>
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Weight (Kg) <br/> <span id="weightAssign"></span>
</div>
</div>
</div>
</body>
</html>