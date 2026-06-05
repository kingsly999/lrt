<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$stock=$obj->getallstocks();
$lorry=$obj->getlorrydet();
$invoice=$obj->getinvoicedetails();

?>
<div class="w-100 float-left pt-3 pl-3">

<div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 float-left">
Date 
<input type="text"  name="date" class="textbox date " style="width:100px;" required />
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
Invoice
<select name="lorrydet" id="lorrydet" class="textbox" REQUIRED>
<option value="">Select Invoice</option>
<?
$i=0;
while($val=mysql_fetch_assoc($invoice)){
echo "<option value=".$val['invoice_no'].">".$val['invoice_no']." </option>";	
}?>
</select> 
</div>
 <div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">

 <label>LR # </label> <input type="text" name="lr" id="lr" style="width:90%;" class="textbox" />
 </div>
 <div class="col-lg-2 col-xl-2 col-md-6 col-12 p-2 text-center float-left p-2">
<form action="print-lorrystatus.php" method="get" target="_new">
<input type="hidden" name="lorry" id="lrno"   />
<input type="submit" value="PRINT" class="btn btn-primary" target="_new" />
</form>
</div>

<div class="w-100 float-left p-2">
<div id="lordet">
</div>


</div>
<script>
$(function(){
	$("#lorrydet").change(function(){
		$('#lrno').val($('#lorrydet').val());
		  var action="getlorrystatus";
		  var id= $(this).val();
		 
		$.ajax({
        type:'post',
        url:'ajax_data.php',
        data:{
          id:id,
		  action:action
        },
        success:function(data) {
			if(data){
				$('#lordet').html(data);
			}
		}
		});
	});
		$('#lr').keyup(function(e) {
			$('#lrno').val($('#lorrydet').val());
		var lr = $(this).val();

		var action="getlorrydet";

		var lorid=$('#lorrydet').val();
		  
			if(lr.length == 4) {
			$.ajax({
        type:'post',
        url:'ajax_lorry.php',
        data:{
          id:lr,
		    action:action,
		  lid:lorid
        },
        success:function(data) {
			if(data){
				$('#lordet').html(data);
				$('#lr').val('');
				
			}
		}
	});
			}
});
});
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
				$('#lorrydet').html('<option value="">Select Lorry</option>');
				  var responses=eval(response);
				 
		  for(var i=0;i<responses.length;i++){
			
          var data=responses[i].split('~~~');
         
		  $('#lorrydet').append('<option value ="'+data[0]+'">'+data[1]+'</option>');
			}
			}
			else{
			 $('#lorrydet').html('<option value="">Select Lorry</option>');
			}
        }
      });
	});
});
</script>
</body>
</html>