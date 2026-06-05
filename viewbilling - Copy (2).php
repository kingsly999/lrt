<?
extract($_REQUEST);

require_once"header.php";
$obj=new user();

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$stock=$obj->getallbilling();

//$invoice=$obj->getinvoicestock();

//if(isset($assignstock)){
//	$obj->assignstock();
//}

if(isset($_POST["deleteid"])){
  $stock=$obj->deletebilling($_POST["deleteid"]);
}
?>
<style>
    .assignstockli{
        background-color:#663399;
    }
    .assignstock{
            color: yellow !important;
            font-weight:bold !important;
    }
    
</style>
<!--script>
$(function(){
	
	/*$('#hiddate').val($('#date').val());
	$("#date").change(function(){
		$('#hiddate').val($('#date').val());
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
			$('#stockdetailAssign').html(response);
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
});*/
</script-->
<div class="wraper" style="width:100%;">

<div id="stockdetailAssign" class="w-100 float-left p-2 py-5">
<table class="table table-striped">
<tr>
<th width="5%">Bill No</th>
<th width="8%">Bill Date</th>
<th width="16%">From Date-To Date</th>
<th>Client Details</th>
<th width="8%">LR Value</th>
<th width="8%">Print With GST</th>
<th width="10%">Print Without GST</th>
<th width="8%">Action</th>
</tr>
<? $count=mysql_num_rows($stock);
if(!$count){?>
	<tr><td  align="center" colspan="8">No Bills</tr>
<?}else{
 while($val=mysql_fetch_assoc($stock)){
 
 ?>
<tr>

<td><b><?=$val['bill_no']?></b></td>
<td><?php if($val['bill_date']!='0000-00-00'){ $bill_date=date("d/m/Y",strtotime($val['bill_date'])); echo $bill_date; }?></td>
<td><?php $fromdate=date("d/m/Y",strtotime($val['from_date'])); echo $fromdate;?>-<?php $todate=date("d/m/Y",strtotime($val['to_date'])); echo $todate;?></td>
<td><? $row1=mysql_query("SELECT * from client_details where id='".$val['consignor_id']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['client_name'];
   if(empty($rs)){
	   $row1=mysql_query("SELECT * from client_details where id='".$val['consignee_id']."'"); $rs=mysql_fetch_assoc($row1);
	   echo $rs['client_name'];
   }
   ?></i></td>

<td><?php echo $val['total_value'];?></td>
<td align=center>
<form action="billing_print_gst.php" method="post" target="_blank">
    <input type="hidden" name="total_value" value="<?php echo $val['total_value'];?>"> 
    <input type="hidden" name="selecteddate" value="<?php echo $val['bill_date'];?>"> 
    <input type="hidden" name="fromdate" value="<?php echo $fromdate;?>">
    <input type="hidden" name="todate" value="<?php echo $todate;?>">
    <input type="hidden" name="bill_no" value="<?php echo $val['bill_no'];?>">
    <?php if($val['consignor_id']==0){ ?>
    <input type="hidden" name="consignee" value="<?php echo $val['consignee_id'];?>">
    <?php }else{ ?>
    <input type="hidden" name="consignor" value="<?php echo $val['consignor_id'];?>">
    <?php } ?>
    <input type="submit" class="button" value="View/Print">
</form>
</td>  
<td align=center>
<form action="billing_print.php" method="post" target="_blank">
    <input type="hidden" name="total_value" value="<?php echo $val['total_value'];?>"> 
    <input type="hidden" name="selecteddate" value="<?php echo $val['bill_date'];?>"> 
    <input type="hidden" name="fromdate" value="<?php echo $fromdate;?>">
    <input type="hidden" name="todate" value="<?php echo $todate;?>">
    <input type="hidden" name="bill_no" value="<?php echo $val['bill_no'];?>">
    <?php if($val['consignor_id']==0){ ?>
    <input type="hidden" name="consignee" value="<?php echo $val['consignee_id'];?>">
    <?php }else{ ?>
    <input type="hidden" name="consignor" value="<?php echo $val['consignor_id'];?>">
    <?php } ?>
    <input type="submit" class="button" value="View/Print">
</form>
</td>
</form>
  <td>
    <form action="" method="post">
      <input type="hidden" name="deleteid" value="<?php echo $val['id'];?>">
  	  <input type="submit" onclick="return confirm('Are You Sure Want To Delete');" name="delete" class="button" value="Delete">
    </form>
  </td>
</tr>
 <?}}?>
</table>
</div>
</div>


 


<script>
    function lridappend(value){
        
        $("#lrlabel").empty();
        $("#lrid").val(value);
        $("#lrlabel").append(value);
        
    }
    
    
     $('#insert_form').on("submit", function(event){  
           //event.preventDefault();  
           
           /*if($('#deletereason').val() == '')  
           {  
                alert("Reason is required");  
           }else  
           { */ 
                $.ajax({  
                     url:"insert.php",  
                     method:"POST",  
                     data:$('#insert_form').serialize(),  
                     beforeSend:function(){  
                          $('#insert').val("Inserting");  
                     },  
                     success:function(data){  
                          $('#insert_form')[0].reset();  
                          $('#add_consignor_modal').modal('hide');  
                        //  $('#employee_table').html(data);
                       
                          location.reload();
                     }  
                });  
          // }
      });  
  
    
    
</script>


</body>
</html>