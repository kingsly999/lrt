<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
if(empty($code)) {
$code=$_SESSION['admincode'];
} else {
    $code=$code;
}
if (!empty($searchlrno)) {
    $lrno = $searchlrno;
} else {
    $lrno=$lrno;
}
//$user=$obj->getuserdetails();
//$users=$obj->getuserdetails();
	$user=$obj->getconsignordetails();
$users=$obj->getconsigneedetails();
$getstock=$obj->getstockdetailsbylrno($lrno,$code);
$stock=mysql_fetch_assoc($getstock);



$rate=explode("~~~~",$stock['rate']);
$item=explode("~~~~",$stock['desc_no_of_items']);
$name=explode("~~~~",$stock['desc_names']);

$stockdate=date("d/m/Y",strtotime($stock['created_on']));

if(isset($updatestock)){
	$obj->updatestock($lrno,$code);
}
?>
<style>
.select2-container{
	margin-bottom: 10px;
}

</style>

<script>
function AddTextBox() {
    var div = document.createElement('DIV');
    div.innerHTML = GetDynamicTextBox("");
    document.getElementById("AddContainer").appendChild(div);
}
function GetDynamicTextBox(value){
    return '<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"># of Items<br/><input type="text" name="itemno[]" class="textbox w-50 itemno"  required /></div><div class="col-lg-7 col-xl-7 col-md-6 col-12 px-2 float-left ">Description of Goods<br/><input type="text" name="itemdesc[]" class="textbox w-100 itemname"  required /></div><div class="col-lg-3 col-xl-3 col-md-6 col-12 px-2 float-left"><br/><input type="button" name="ewayno" class="button" Value="-" onclick="RemoveTextBox(this)"/></div>'
}
function RemoveTextBox(div) {
    document.getElementById("AddContainer").removeChild(div.parentNode.parentNode);
}
</script>
<div class="wraper">
<form method="post" name="myForm">



<div class="w-100  float-left  px-5">
<div class="w-100 float-left">
<div class="col-lg-3 col-xl-3 col-md-3 col-12 p-2 float-left">
Date <br/><input type="text"  name="date"  class="textbox  fromdate" id="datepicker" value="<? echo $stockdate; ?>" required />
</div>
<input type="hidden" name="stocknum" value="<?=$stocknum?>"/>

<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Delivery Type <br/> <input type="radio" name="deliverytype" value="1" <? echo ($stock['delivery_type']==1)?"checked":""; ?> />&nbsp;Office Delivery &nbsp; <input type="radio" name="deliverytype" value="2" <? echo ($stock['delivery_type']==2)?"checked":""; ?>  />&nbsp;Door Delivery <br/>
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
Payment Type <br/> <input type="radio" name="paytype" value="1" <? echo ($stock['pay_type']==1)?"checked":""; ?> />&nbsp;To Pay &nbsp; &nbsp; &nbsp; <input type="radio" name="paytype" value="2" <? echo ($stock['pay_type']==2)?"checked":""; ?> />&nbsp;Paid&nbsp; &nbsp; &nbsp; <input type="radio" name="paytype" value="3" <? echo ($stock['pay_type']==3)?"checked":""; ?> />&nbsp;Account
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
LR. No. <br/>
<span style="color:red;"><b><?=$code; ?> <?=$stock['stock_num'];?></b></span>
</div>
</div>


<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">

<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
   <!-- <input type="hidden" value="<?php echo $stock['consignor_id'];?>" name="consignor_user"  id="consignoruser"> -->
<label>Consignor</label><br>
<select name="consignor_user" id="consignoruser" onchange="categoryfunction(this)" class="select2"  style="width:80%;" readonly>
<option value="0">Select Consignor</option>
<?php while($val=mysql_fetch_assoc($user)){
    if($stock['consignor_id']==$val['id']){
$consignor=$val['client_name'];
}
?>

<option value="<?php echo $val['id']; ?>" <?  echo ($stock['consignor_id']==$val['id'])?"selected":"";  ?>><?php echo ucfirst($val['client_name']); ?></option>
<?php } ?>
</select>

<!--<b><?php echo $consignor;?></b>-->
</div>
<div class="consignor_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
</div>
</div>

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">

<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
        <!--<input type="hidden" value="<?php echo $stock['consignee_id'];?>" name="consignee_user"  id="consigneeuser"> -->
<label>Consignee</label><br>
<select name="consignee_user" id="consigneeuser" onchange="categoryfunction(this)" class="select2" style="width:80%;">
<option value="0">Select Consignee</option>
<?php while($val=mysql_fetch_assoc($users)){
         if($stock['consignee_id']==$val['id']){
            $consignee=$val['client_name'];
        }

?>
<option value="<?php echo $val['id']; ?>" <? echo ($stock['consignee_id']==$val['id'])?"selected":""; ?> ><?php echo ucfirst($val['client_name']); ?></option>
<?php } ?>
</select>

<!--<b><?php echo $consignee;?></b>-->
</div>
<div class="consignee_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
</div>
</div>

<div class="col-lg-8 col-xl-8 col-md-6 col-12 p-2 float-left" id="AddContainer" style="border-top: 1px dashed #ccc;">
Stock Details<br/>
<div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left">
Description of Goods<br/>
<? for($i=0;$i<count($name);$i++) { ?>
<select name="itemdesc[]" class="itemdesc_<?php echo $i;?> categoryclass" style="width:80%;margin-bottom: 10px;"  onchange="categorychange(this,'<?php echo $i;?>')" required >
<option value="">Select Category</option>
<?
 //$row1=mysql_query("SELECT * from client_details where id='".$stock['consignor_id']."'");
   $row1=mysql_query("SELECT * from client_details where id='".$stock['consignee_id']."'");
 	
    $rs=mysql_fetch_assoc($row1);
    $ca=$rs['category'];
    $res=mysql_query("select * from category where category='$ca'");
                                
	while ($row = mysql_fetch_array($res)) { 
	 ?>
<option value="<?php echo $row['id']; ?>" <? echo ($name[$i]==$row['id'])?"selected":""; ?> ><?php echo ucfirst($row['goods_description']); ?></option><?}?>
</select>



<? }
/*for($i=0;$i<count($name);$i++) {
   
 echo   '<input type="text" name="itemdesc[]" class="textbox w-100" value="'.$name[$i].'" required><br/>';
}*/
?>

</div>


<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
# of Items<br/>
<? 
for($i=0;$i<count($item);$i++) {
   
   echo  '<input type="text" name="itemno[]" class="textbox w-50 itemnoclass" id="itemnoclass_'.$i.'" style="margin-bottom: 10px;" onkeyup="calc()" value="'.$item[$i].'" required><br/>';
}
?>
</div>

<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
Rate<br>
<? 
for($i=0;$i<count($rate);$i++) {
   
   echo  '<input type="text" name="rate[]" id="rateclass_'.$i.'" class="textbox w-100 rateclass" style="margin-bottom: 10px;" onkeyup="calc()" value="'.$rate[$i].'" required><br/>';
}?>
<!--<input type="text" name="rate" id="rate" value="<?=$stock['rate'];?>" onkeyup="calc()" class="textbox w-100" />-->
</div>
</div>
<!--<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 float-left" style="border-top: 1px dashed #ccc;">
<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-0 float-left">
Private Mark#<br/>
<input type="text" name="private" value="<?=$stock['private_Mark'];?>" class="textbox"  />
</div>
</div>-->
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left" style="border-top: 1px dashed #ccc; border-bottom: 1px dashed #333;">

<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-0 float-left">
Remarks<br/>
<input type="text" name="private" class="textbox" value="<?=$stock['private_mark'];?>"/>
</div>

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-0 float-left">
E-Way Bill<br/>
<input type="text" name="ewayno" value="<?=$stock['eway_bill'];?>" class="textbox w-100"   />
</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-0 float-right">
Approx Weight <br/>
<input type="text" name="weight" value="<?=$stock['weight'];?>" class="textbox w-100"  />
</div>
<!--<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">
Amount (Rs.)<br/>
<input type="text" name="amount" value="<?=$stock['amount'];?>" class="textbox w-75" />
</div>--></div>
<div class="col-lg-4 col-xl-4 col-md-6 col6 p-2 float-right">
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">
Additional Charges</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="additional" value="<?=$stock['additional_charges'];?>" onkeyup="calc()" class="textbox w-100"  />
</div><br><br>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">
<b>Total Amount</b></div>
<div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="total" id="total" value="<?=$stock['total'];?>" class="textbox w-100"  readonly />
</div>
</div>
<div class="w-100 float-left">
<div class="col-lg-3 col-xl-3 col-md-6 col-12 text-center py-4 mx-auto">
<input type="submit" name="updatestock" value="Update Stock" class="button"/>
</div>
</div>
</div>
</form>
</div>

</body>
<script>
  var categories=[];
<?php for($i=0;$i<count($name);$i++) { ?>
      categories.push('<?php echo $name[$i];?>');			
<?php } ?>

var cityrate=''
	function categoryfunction(html){		
			//$('#consignoruser').change(function() {
			var id=$(html).val();
			var consignoruser=$("#consignoruser").val();
			var consigneeuser=$("#consigneeuser").val();
			var data=new Array();
			var action="catsearch";

			var datastring={id:id,consignoruser:consignoruser,consigneeuser:consigneeuser,action:action};
			$.ajax({
				type:"post",
				url:"ajax_user.php",
				data:datastring,
				success:function(data){
				
					goodsarray=data;
					cityrate=data["datarate"];
				    $('.categoryclass').empty();
					selectcategory='';
					selectcategory+='<option value="">Select Category</option>';
					 $('.categoryclass').append('<option value="">Select Category</option>');
                 var arrayval=data.split(",");
				 for(var i=0;i<arrayval.length;i++){
				      var id=arrayval[i].split("~~~");
				      var stringname=id[1];
				   var replacedname= stringname.replace(/\"/g, "");
				    replacedname= replacedname.replace(/\]/g, "");
				     var stringid=id[0];
				   var replacedid= stringid.replace(/\"/g, "");
				    replacedid= replacedid.replace(/\]/g, "")
				     var replacedid=replacedid.match(/\d+/);
				     $('.categoryclass').append('<option value="'+replacedid+'">'+replacedname+'</option>');
					 selectcategory+='<option value="'+replacedid+'">'+replacedname+'</option>';
				 } 
				 
				 	var m=0;
        			$(".categoryclass").each(function(){
        			   
        			    $(".itemdesc_"+m).val(categories[m]);
        			    m++;
        			});
				 
				}
			});
		
			
			}



$(document).ready(function(){
    
    categoryfunction();
    	consignorfun();
		consigneefun();
    
    $("#consig").keyup(function(){
        var name=$(this).val();
		if(name){
		var action = "consig";
		$.ajax({
		 type:'post',
        url:'ajax_stock.php',
        data:{
          name:name,
		  action:action
        },
        success:function(data) {
			if(data){
				$("#sigadd").val(data.conadd);
				$("#sigmob").val(data.conmob);
				$("#siggst").val(data.congst);
		}
		}
		});
		}
		else{
			$("#sigadd").val("");
				$("#sigmob").val("");
				$("#siggst").val("");
		}
		
	
    });

function consignorfun(){
		
        var id=$("#consignoruser").val();
		var action = "consignor_user";
		$.ajax({
		 type:'post',
        url:'ajax_user.php',
        data:{
          id:id,
		  action:action
        },
        success:function(data) {
			$(".consignor_user_details").html(data);
		}
		});
		
}
		//$("#consigneeuser").change(function(){
	function consigneefun(){	
        var id=$("#consigneeuser").val();
		var action = "consignee_user";
		$.ajax({
		 type:'post',
        url:'ajax_user.php',
        data:{
          id:id,
		  action:action
        },
        success:function(data) {
			$(".consignee_user_details").html(data);
		}
		});
	}	
		
    
    
//});
   
$("#consignoruser").change(function(){
		
        var id=$(this).val();
		var action = "consignor_user";
		$.ajax({
		 type:'post',
        url:'ajax_user.php',
        data:{
          id:id,
		  action:action
        },
        success:function(data) {
			$(".consignor_user_details").html(data);
		}
		});
		});
		$("#consigneeuser").change(function(){
		
        var id=$(this).val();
		var action = "consignee_user";
		$.ajax({
		 type:'post',
        url:'ajax_user.php',
        data:{
          id:id,
		  action:action
        },
        success:function(data) {
			$(".consignee_user_details").html(data);
		}
		});
		
		});


	
	$("#consine").keyup(function(){
        var name=$(this).val();
		if(name){
		var action = "consine";
		$.ajax({
		 type:'post',
        url:'ajax_stock.php',
        data:{
          name:name,
		  action:action
        },
        success:function(data) {
			if(data){
				$("#neeadd").val(data.conadd);
				$("#neemob").val(data.conmob);
				$("#neegst").val(data.congst);
		}
		}
		});
		}
		else{
			$("#neeadd").val("");
				$("#neemob").val("");
				$("#neegst").val("");
		}
	
    });
   $( function() {
    $( "#datepicker" ).datepicker();
  } );
   

});

 function calc()
  {
    var elm = document.forms["myForm"];
	var totalrate=0;
	 $(".rateclass").each(function(){
	     var id=$(this).attr("id");
	     var index=id.split("_")[1];
	     
	     var itemno=$("#itemnoclass_"+index).val();
		//  var itemno=$(this).parent().prev().find(".itemnoclass").val();
		  var rate=$(this).val();
		
		  var total=parseInt(itemno)*parseInt(rate);
		 
          totalrate=totalrate+total;
          
      });
      
	  if(elm["additional"].value != ""){
		totalrate=totalrate+parseInt(elm["additional"].value);
	  }
	  
	  
	  $("#total").val(totalrate);
	

    
  }




/*function calc()
  {
    var elm = document.forms["myForm"];
   if (elm["itemno"].value !="" && elm["rate"].value != "" && elm["additional"].value != "")
      {elm["total"].value = (elm["itemno"].value * parseInt(elm["rate"].value)) + parseInt(elm["additional"].value);}
      else if (elm["itemno"].value !="" && elm["rate"].value != "" && elm["additional"].value == ""){
          elm["total"].value =elm["itemno"].value * parseInt(elm["rate"].value);
      }
       else if (elm["rate"].value == "" && elm["additional"].value != ""){
          elm["total"].value =parseInt(elm["additional"].value);
      }
      else{
          elm["total"].value ='0';
      } 
    
  }*/
  
   var flag=false;
function categorychange(html,index){
	

	//alert("category");
		//var id=$("#consignoruser").val();
		
		/*if(flag==false){
			var id=$("#consigneeuser").val();
		}else{ */
			var id=$("#consigneeuser").val();
		//}
			var data=new Array();
			var action="ratesearch";
            var selectid=$(html).val();
           
		   var consignoruser=$("#consignoruser").val();
			var datastring={id:id,consignoruser:consignoruser,action:action};
			$.ajax({
				type:"post",
				url:"ajax_user.php",
				data:datastring,
				success:function(data){
					
				
					var rate='';
				
					var arrayval=data.split(",");
					
				 for(var i=0;i<arrayval.length;i++){
				      var id=arrayval[i].split("~");
				      var stringid=id[0];
				      if(id[1]!=0){
				          
				          flag=true;
				      }
				      var replacedid= stringid.replace(/\"/g, "");
				      replacedid= replacedid.replace(/\]/g, "")
				      var replacedid=replacedid.match(/\d+/);
				   
				      if(selectid==replacedid){
						  rate=id[1];
						   var idnew= rate.replace(/\"/g, "");
							idnew= idnew.replace(/\]/g, "")
							var idnew=idnew.match(/\d+/);
						  
				          
				      }
				      
				 }	
				$("#rateclass_"+index).val(idnew);
				//$(".itemdesc_"+index).parent().next().next().find(".rateclass").val(idnew);	
				calc();
				}
			});
			
			/*if(flag==false){
				categorychange(html);
			}*/
	
}
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
  
</script>
</html>