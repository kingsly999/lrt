<?

require_once"header.php";
extract($_REQUEST);
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$lorry=$obj->getlorry();
if(isset($arrange)){
	    $obj->citysequence();
	}
?>

<script>
$(function(){
	$(".date").change(function(){
		
		var date=$(this).val();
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
				$('#lorryStatus').html('<option value="">Select Lorry</option>');
				  var responses=eval(response);
				  
		  for(var i=0;i<responses.length;i++){
			
          var data=responses[i].split('~~~');
          
		  $('#lorryStatus').append('<option value ="'+data[0]+'">'+data[1]+'</option>');
			}
			}
			else{
			 $('#lorryStatus').html('<option value="">Select Lorry</option>');
			}
        }
      });
	});
});
$(function(){
	$(".date").change(function(){
		
		var date=$(this).val();
	    var action="getlorrydate";
		$.ajax({
        type:'post',
        url:'print_lorrystatus.php',
        data:{
          date:date,
		  action:action
        },
        success:function(response) {
			if(response){
				$('#lorryStatus').html('<option value="">Select Lorry</option>');
				  var responses=eval(response);
		  for(var i=0;i<responses.length;i++){
			
          var data=responses[i].split('~~~');
		  $('#lorryStatus').append('<option value ="'+data[0]+'">'+data[1]+'</option>');
			}
			}
			else{
			 $('#lorryStatus').html('<option value="">Select Lorry</option>');
			}
        }
      });
	});
});
</script>
<div class="wraper">

<div class="w-100  float-left  px-5">
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
Date 
<input type="text"  name="date" class="textbox date" required />
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
Select Lorry 
<select name="lorry" id="lorryStatus" class="select2 textbox " REQUIRED>
<option value="">Select Lorry</option>
<?foreach($lorry as $key=>$val){
echo "<option value=".$key.">".$val." </option>";	
}?>
</select> 
</div>

<hr>
<div id="lorrystockdata" class="w-100 float-left ">
<table  class="table">
</table>
</div>
</div>

</body>
</html>