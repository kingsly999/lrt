<?
extract($_REQUEST);

require_once"header.php";
$obj=new user();

if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$stock=$obj->getallstocks();

$invoice=$obj->getinvoicestock();

if(isset($assignstock)){
	$obj->assignstock();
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

<div id="stockdetailAssign" class="w-100 float-left p-2 py-3">
<table class="table table-striped">
<tr>
<th width="">SL NO</th>
<th width="14%">LR # / Date</th>
<th>Consignor Details</th>
<th>Consignee Details</th>
<th width="4%">Item</th>
<th width="5%">Weight</th>
<th width="9%">E-Way Bill</th>
<th width="5%">Amount</th>
<th width="8%">Pay</th>
<th width="10%">Move Stock</th>
</tr>
<? $count=mysql_num_rows($stock);
if(!$count){?>
	<tr><td  align="center" colspan="8">No Stock Pending</tr>
<?}else{
	$s=1;
 while($val=mysql_fetch_assoc($stock)){
 $date=date('d-m-Y',strtotime($val['created_on']));
 switch ($val['pay']) {
	    case 1:
	        $pay='To Pay';
	        break;
	    case 2:
	        $pay='Paid';
	        break;
	    case 3:
	        $pay='A/C';
	        break;
	}
 ?>
<tr>
<form method="post">
<input type="hidden" name="stock" value="<?=$val['id']?>">
<td style="padding: .40rem !important;"><?php echo $s;?></td>
<td style="padding: .40rem !important;"><b><?=$val['stock_num']?></b> / <?=$date?><br />

<a href="edit-stock.php?lrno=<?=$val['stock_num']?>"><img src="images/edit.png" width="15" title="edit" /></a> &nbsp;<font style="color:#999999">|</font>&nbsp;
<a href="print-stock.php?lrno=<?=$val['stock_num']?>" target="_blank"><img src="images/Print.png" width="15" title="print" /></a>
<a data-toggle="modal" data-target="#add_consignor_modal" onclick="lridappend(<?php echo $val['stock_num']; ?>)"><img src="images/delete.png" width="21" style="float:right;"></a>
</td>
<td style="padding: .40rem !important;"><b><?=$val['consignorname']?></b><br/><i><? $row1=mysql_query("SELECT * from city_details where id='".$val['consignorcity']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['city'];?></i></td>
<td style="padding: .40rem !important;"><b><?=$val['consigneename']?></b><br/><i><?$row1=mysql_query("SELECT * from city_details where id='".$val['consigneecity']."'"); $rs=mysql_fetch_assoc($row1);
   echo $rs['city'];?></i></td>
<td style="padding: .40rem !important; text-align:center;"><b><? $item=explode("~~~~",$val['desc_no_of_items']);
$items=array_sum($item); echo $items;
?></b></td>
<td style="padding: .40rem !important; text-align:center;"><?=round($val['weight'],2)?></td>
<td style="padding: .40rem !important;"><?=$val['eway_bill']?></td>
<td align='right' style="padding: .40rem !important; text-align:center;"><?=$val['total']?></td>
<td style="padding: .40rem !important;"><?=$pay;?></td>
<td style="padding: .40rem !important;">
  <?php 
 	
    $invoicebycity=$obj->getinvoicestockbycity($val['consigneecity']);
 ?>   
 <select name="invoice" id="invoiceAssign"  REQUIRED>

    
<option value="">Select Invoice</option>
<?foreach($invoicebycity as $key=>$vals){
echo "<option value=".$key.">".$vals." </option>";	
}?>
</select><br />
<input type="submit" name="assignstock" class="button p-1" value="Assign" /><br />
</td>
</form>
</tr>
 <? $s++;}}?>
</table>
</div>
</div>


 <div id="add_consignor_modal" class="modal fade">  
      <div class="modal-dialog">  
           <div class="modal-content">  
                <div class="modal-header">  
<h4 class="modal-title">Reason For Deletion</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>  
                </div>  
                <div class="modal-body">  
                     <form method="post" id="insert_form">  
                     <div class="w-100  float-left  px-2">
 
<div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
LR Number   
<label id="lrlabel"></label>
</div>
<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
Reason<br/>
<input type="hidden" name="lrid" id="lrid">
<input type="text" name="deletereason" class="textbox" id="deletereason" style="width:90%;"  />
</div>






<div class="col-lg-4 col-xl-4 col-md-10 col-12 p-2  float-left" >
<br>
                      <!--onclick="return confirm('Are you sure want to Delete LR?')" -->
                          <input type="submit" name="insert" id="save"   value="Delete LR" class="button"  onclick="return confirm('Are you sure want to Delete LR?')"/>  
                    </div> </div></form>  
                </div>  
                <div class="modal-footer">  
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  
                </div>  
           </div>  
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