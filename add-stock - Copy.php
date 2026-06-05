<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
$adminid=$_SESSION['adminid'];
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$code=$_SESSION['admincode'];

$stockno=mysql_fetch_assoc(mysql_query("select max(stock_num) as snum from stock where code='$code' "));
if($stockno['snum']!=''){
		$stocknum=$stockno['snum']+1;
	}else {
	$stocknum=1;
	}
	$user=$obj->getconsignordetails();
$users=$obj->getconsigneedetails();
if(isset($addstock)){
	$stocknumfromdb=$obj->addstock();
	//$obj->printpage($stocknumfromdb);
	
	
}
?>
<script>
    
    
     $( function() {
    $( "#datepicker" ).datepicker();
  } );
</script>

<head>
      <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/jquery-ui.min.css">
         <!--<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>-->
     <!--<style>
         .select2{
    display: block;
    height: 40px;
    width: 100%;
    padding: 0 0 0 8px;
    overflow: hidden;
    position: relative;
    margin: 0;
    white-space: nowrap;
    line-height: 26px;
    color: #444;
    text-decoration: none;
    user-select: none;
    background-color: #F0F0F0;
         }
         .select2 option:nth-child(even) { 
            background-color: white; 
                line-height: 13.5px;

        } 
     </style>-->
</head>

<style>
    .newlrli{
        background-color:#663399;
    }
    .newlr{
        color: yellow !important;
            font-weight:bold !important;
    }
    
</style>

<script>


var selectcategory='';
var goodsarray='';
function AddTextBox() {
	var consignoruser=$("#consignoruser").val();
	
	if(consignoruser!=0){
		var div = document.createElement('DIV');
		div.innerHTML = GetDynamicTextBox("");
		document.getElementById("AddContainer").appendChild(div);
		//$('#consignoruser').change();
		 $('.catt:last').empty();
		$('.catt:last').append(selectcategory);
	}else{
		alert("Please Select Consignor");
	}
}
function GetDynamicTextBox(value){
    return '<div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left"><select onchange="categorychange(this)" name="itemdesc[]" id="catt" class="textbox w-100 catt" style="width:100%;" required /><option value="">Select Category</option></select></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="text" name="itemno[]" class="textbox w-50 itemnoclass"  onkeyup="calc()" required /></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="text" name="rate[]" id="rate" class="textbox w-100 rateclass" Value=""/></div><div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><input type="button" name="ewayno" class="button" Value="-" onclick="RemoveTextBox(this)"/></div><br><br>'
}
//<input type="text" name="itemdesc[]" class="textbox w-100"  required />
function RemoveTextBox(div) {
    document.getElementById("AddContainer").removeChild(div.parentNode.parentNode);
	calc();
}
// $(function(){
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
				    $('#catt').empty();
					selectcategory='';
					selectcategory+='<option value="">Select Category</option>';
					 $('#catt').append('<option value="">Select Category</option>');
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
				     $('#catt').append('<option value="'+replacedid+'">'+replacedname+'</option>');
					 selectcategory+='<option value="'+replacedid+'">'+replacedname+'</option>';
				 } 
				}
			});
			}
			//});
			
// });


</script>
<div class="wraper">
<form method="post" name="myForm" id="myform">



<div class="w-100  float-left  px-5">
<div class="w-100 float-left">
<div class="col-lg-3 col-xl-3 col-md-3 col-12 p-2 float-left">
Date <br/><input type="text"  name="date" class="textbox date fromdate" required />
</div>
<input type="hidden" name="stocknum" value="<?=$stocknum?>"/>
<div class="col-lg-4 col-xl-4 col-md-4 col-12 py-3 float-left">
Delivery Type <br/> <input type="radio" name="deliverytype" value="2" checked/> Door Delivery &nbsp; <input type="radio" name="deliverytype" value="1" /> Office Delivery &nbsp; <br/>
</div>
<div class="col-lg-3 col-xl-3 col-md-3 col-12 py-3 float-left">
    <? 
   if ($adminid==20 || $adminid==21) {
       $account='checked';
   } else {
       $paytype='checked';
   }
    ?>
Payment Type <br/> <input type="radio" name="paytype" value="1" <? echo $paytype;?>/>&nbsp;To Pay &nbsp; &nbsp; &nbsp; <input type="radio" name="paytype" value="2"/>&nbsp;Paid&nbsp; &nbsp; &nbsp; <input type="radio" name="paytype" value="3" <? echo $account;?> />&nbsp;Account
</div>
<div class="col-lg-2 col-xl-2 col-md-2 col-12 py-3 float-left">
LR. No. <br/>
<span style="color:red;"><b><?=$code; ?> <?=$stocknum?></b></span>
</div>
</div>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">

<div class="col-lg-8 col-xl-8 col-md-8 col-8 p-2 float-left">
<select name="consignor_user" id="consignoruser" class="select2" onchange="categoryfunction(this)" style="width:100%;">
<option value="0">Select Consignor</option>
<?php while($val=mysql_fetch_assoc($user)){?>
<option value="<?php echo $val['id']; ?>"><?php echo ucfirst($val['client_name']); ?></option>
<?php } ?>
</select>
</div>
<div class="col-lg-2 col-xl-2 col-md-2 col-2 p-3 float-left">
    <input type="button" name="addconsignor" id="addconsignor" data-toggle="modal" data-target="#add_consignor_modal" value="Add Consignor" class="button">
</div>
<div class="consignor_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left"> 
</div>
</div>

<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left" style="border-top: 1px dashed #ccc;">

<div class="col-lg-8 col-xl-8 col-md-8 col-8 p-2 float-left">
<select name="consignee_user" id="consigneeuser" class="select2" onchange="categoryfunction(this)" style="width:100%;">
<option value="0">Select Consignee</option>
<?php while($val=mysql_fetch_assoc($users)){?>
<option value="<?php echo $val['id']; ?>"><?php echo ucfirst($val['client_name']); ?></option>
<?php } ?>
</select>
</div>
<div class="col-lg-2 col-xl-2 col-md-2 col-2 p-3 float-left">
    <input type="button" name="addconsignee" id="addconsignee" data-toggle="modal" data-target="#add_consignee_modal" value="Add Consignee" class="button">
</div>
<div class="consignee_user_details col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
</div>
</div>
<div class="col-lg-8 col-xl-8 col-md-6 col-12 p-2 float-left" id="AddContainer" style="border-top: 1px dashed #ccc;">

<div class="col-lg-6 col-xl-6 col-md-6 col-12 px-2 float-left">
Description of Goods<br/>
<select name="itemdesc[]" id="catt" class="select2 catt" style="width:100%;" onchange="categorychange(this)" required />
<option value="0">Select Category</option>
</select>
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
# of Items<br/>
<input type="text" name="itemno[]" id="goods" class="textbox w-50 itemnoclass" onkeyup="calc()" required />
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left">
Rate<br>
<input type="text" name="rate[]" id="rate" onkeyup="calc()" class="textbox w-100 rateclass" />
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 px-2 float-left"><br>
<input type="button" name="ewayno" class="button" Value="+" onclick="AddTextBox()"/>
</div><br><br><br>
</div>



<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left" style="border-top: 1px dashed #ccc; border-bottom: 1px dashed #333;">

<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-0 float-left">
Remarks<br/>
<input type="text" name="private" class="textbox"/>
</div>


<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-0 float-left">
E-Way Bill<br/>
<input type="text" name="ewayno" class="textbox w-100"   />
</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-0 float-right">
Approx Weight <br/>
<input type="text" name="weight" class="textbox w-100"  />
</div>

<!--<div class="col-lg-6 col-xl-6 col-md-6 col-6 px-2 float-left">
Amount (Rs.)<br/>
<input type="text" name="amount" class="textbox w-75"  />
</div>-->
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col6 p-2 float-right">
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">
Additional Charges</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="additional" onkeyup="calc()" class="textbox w-100"  />
</div><br><br>
<div class="col-lg-6 col-xl-6 col-md-6 col-6 p-2 float-left">
<b>Total Amount</b></div>
<div class="col-lg-4 col-xl-4 col-md-4 col-4 p-0 float-right"><input type="text" name="total" id="total" class="textbox w-100"  readonly value='0'/>
</div>
</div>
<div class="w-100 float-left">
<div class="col-lg-2 col-xl-2 col-md-6 col-12 text-right mx-auto float-right">

<input type="submit" name="addstock" value="Save & Print LR" onclick="callfun(<?php echo $stocknum;?>)" class="button"/>

</div>
</div>
</div>
</form>
</div>

 <div id="add_consignor_modal" class="modal fade">  
      <div class="modal-dialog">  
           <div class="modal-content">  
                <div class="modal-header">  
<h4 class="modal-title">Add New Consignor</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>  
                </div>  
                <div class="modal-body">  
                     <form method="post" id="insert_form">  
                     <div class="w-100  float-left  px-2">
                          <div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
Client Name<br/>
<input type="text" name="consignorname" class="textbox" id="corname" style="width:90%; text-transform: capitalize;" />
</div>
<div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
Phone<br/>
<input type="text" name="consignorphone" class="textbox" id="corphn" style="width:80%;"/>
</div>
<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
Client Address<br/>
<input type="text" name="consignoraddress" class="textbox" id="coraddr" style="width:90%; text-transform: capitalize;"  />
</div>
<div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2 float-left">
Client City<br/>
<select name="consignorcity" class="select2"  id="corcity" style="width: 90% !important;"><option value="">Select City</option>
  <?$ro=mysql_query("select * from city_details");
	while ($rs = mysql_fetch_array($ro)) { 
	 ?><option value="<?php echo $rs['id']; ?>"><?php echo ucfirst($rs['city']); ?></option><?}?>
	 
</select>
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
Pin Code<br/>
<input type="text" name="pincode" class="textbox" id="corpin" style="width:90%;" />
</div>
<div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2  float-left" >
Category<br/>
<select name="category" class="select2" id="corcat" style="width: 90% !important;"><option value="">Select Category</option>
   <option value="SS Goods" >SS Goods</option>
   <option value="Hardware">Hardware</option>
   <option value="MS Goods" >MS Goods</option>
	<option value="Leather" >Leather</option>
	<option value="Sanitary Ware">Sanitary Ware</option>
	<option value="Plywood">Plywood</option>
	<option value="Plastic Goods" >Plastic Goods</option>
	<option value="Chemical" >Chemical</option>
	<option value="Auto Parts" >Auto Parts</option>
	<option value="Fancy Goods" >Fancy Goods</option>
	<option value="Stationary Goods" >Stationary Goods</option>
	<option value="Kum Kum">Kum Kum</option>
	<option value="Electrical Goods" >Electrical Goods</option>
	<option value="HLM Goods" >HLM Goods</option>
	<option value="Aluminium" >Aluminium</option>
</select>
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
 GST<br/>
<input type="text" name="consignorgst" class="textbox" id="corgst"  style="width:90%; text-transform: uppercase;" />
</div>

<div class="col-lg-8 col-xl-8 col-md-10 col-12 p-2 float-left" >
Billing Type<br/>&nbsp;&nbsp;
<input type="radio" id="corweight" name="billing_type" value="Weight"><label for="weight">&nbsp;Weight</label>&nbsp;&nbsp;&nbsp;
<input type="radio" name="billing_type" id="corbox_count" value="Box Count"><label for="box_count">&nbsp;Box Count</label>
</div>
<div class="col-lg-4 col-xl-4 col-md-10 col-12 p-2  float-left" >
<br>
                          <input type="hidden" name="consignor_id" id="consignor_id" value='1'/>  
                          <input type="submit" name="insert" id="insert" value="Insert" class="button" />  
                    </div> </div></form>  
                </div>  
                <div class="modal-footer">  
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  
                </div>  
           </div>  
      </div>  
 </div>
 <div id="add_consignee_modal" class="modal fade">  
      <div class="modal-dialog">  
           <div class="modal-content">  
                <div class="modal-header">  
<h4 class="modal-title">Add New Consignee</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>  
                </div>  
                <div class="modal-body">  
                     <form method="post" id="insert_formee">  
                     <div class="w-100  float-left  px-2">
                          <div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
Client Name<br/>
<input type="text" name="consigneename" class="textbox" id="ceename" style="width:90%; text-transform: capitalize;" />
</div>
<div class="col-lg-6 col-xl-6 col-md-10 col-12 p-2 float-left">
Phone<br/>
<input type="text" name="consigneephone" class="textbox" id="ceephn" style="width:80%;"/>
</div>
<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
Client Address<br/>
<input type="text" name="consigneeaddress" class="textbox" id="ceeaddr" style="width:90%; text-transform: capitalize;" />
</div>
<div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2 float-left">
Client City<br/>
<select name="consigneecity" class="select2"  id="ceecity" style="width: 90% !important;"><option value="">Select City</option>
  <?$ro=mysql_query("select * from city_details");
	while ($rs = mysql_fetch_array($ro)) { 
	 ?><option value="<?php echo $rs['id']; ?>"><?php echo ucfirst($rs['city']); ?></option><?}?>
	 
</select>
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
Pin Code<br/>
<input type="text" name="cpincode" class="textbox" id="corpin" style="width:90%;" />
</div>
<div class="col-lg-7 col-xl-7 col-md-10 col-12 p-2  float-left" >
Category<br/>
<select name="ccategory" class="select2" id="corcat" style="width: 90% !important;"><option value="">Select Category</option>
   <option value="SS Goods" >SS Goods</option>
   <option value="Hardware">Hardware</option>
   <option value="MS Goods" >MS Goods</option>
	<option value="Leather" >Leather</option>
	<option value="Sanitary Ware">Sanitary Ware</option>
	<option value="Plywood">Plywood</option>
	<option value="Plastic Goods" >Plastic Goods</option>
	<option value="Chemical" >Chemical</option>
	<option value="Auto Parts" >Auto Parts</option>
	<option value="Fancy Goods" >Fancy Goods</option>
	<option value="Stationary Goods" >Stationary Goods</option>
	<option value="Kum Kum">Kum Kum</option>
	<option value="Electrical Goods" >Electrical Goods</option>
	<option value="HLM Goods" >HLM Goods</option>
	<option value="Aluminium" >Aluminium</option>
</select>
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 p-2 float-left">
 GST<br/>
<input type="text" name="consigneegst" class="textbox" id="corgst"  style="width:90%; text-transform: uppercase;" />
</div>

<div class="col-lg-8 col-xl-8 col-md-10 col-12 p-2 float-left" >
Billing Type<br/>&nbsp;&nbsp;
<input type="radio" id="weight" name="cbilling_type" value="Weight"><label for="weight">&nbsp;Weight</label>&nbsp;&nbsp;&nbsp;
<input type="radio" name="cbilling_type" id="box_count" value="Box Count"><label for="box_count">&nbsp;Box Count</label>
</div>
<div class="col-lg-4 col-xl-4 col-md-10 col-12 p-2  float-left" >
<br>
                          <input type="hidden" name="consignee_id" id="consignee_id" value='2'/>  
                          <input type="submit" name="insertee" id="insertee" value="Insert" class="button" />  
                    </div> </div></form>  
                </div>  
                <div class="modal-footer">  
                     <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>  
                </div>  
           </div>  
      </div>  
 </div></body>
 <script>
 
 function callfun(stocknum){
     
   
   
   $("#myform").submit();
   
 
   
   
   
 }
  function getcat() {
        var category = document.getElementById("consignoruser");
        var id=category.value;
       
    }
 function calc()
  {
    var elm = document.forms["myForm"];
	var totalrate=0;
	 $(".rateclass").each(function(){
		  var itemno=$(this).parent().prev().find(".itemnoclass").val();
		  var rate=$(this).val();
		 
		  var total=parseFloat(itemno)*parseFloat(rate);
          totalrate=totalrate+total;
          
      });
	  if(elm["additional"].value != ""){
		totalrate=totalrate+parseFloat(elm["additional"].value);
	  }
	  
	  
	  $("#total").val(totalrate);
	
 /*   if (elm["itemno"].value !="" && elm["rate"].value != "" && elm["additional"].value != "")
      {
		  elm["total"].value = parseInt(totalrate) + parseInt(elm["additional"].value);
		  
		  }
      else if (elm["itemno"].value !="" && elm["rate"].value != "" && elm["additional"].value == ""){
          elm["total"].value =totalrate;
      }
       else if (elm["rate"].value == "" && elm["additional"].value != ""){
          elm["total"].value =parseInt(elm["additional"].value);
      }
      else{
          elm["total"].value ='0';
      } */
      //var totalrate=0;
	  
     
	  //alert(totalrate);
    
  }
 $(document).ready(function(){  
      $('#addconsignor').click(function(){  
           $('#insert').val("Insert");  
           $('#insert_form')[0].reset();  
      });  

      $('#insert_form').on("submit", function(event){  
           event.preventDefault();  
             if($('#corname').val() == "")  
           {  
                alert("Name is required");  
           }  
           else if($('#coraddr').val() == '')  
           {  
                alert("Address is required");  
           }  
           else if($('#corphn').val() == '')  
           {  
                alert("Phone Number is required");  
           }  
           else if($('#corgst').val() == '')  
           {  
                alert("GST is required");  
           }  
            else if($('#corcity').val() == '')  
           {  
                alert("City is required");  
           }  
            else if($('#corcat').val() == '')  
           {  
                alert("Category is required");  
           }  
           
           else  
           {  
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
                          $('#employee_table').html(data);
                          location.reload();
						 
						  //window.location.href = 'http://localhost/billing/add-stock.php'; 
                     }  
                });  
           }
      });  
 }); 
  $(document).ready(function(){  
      $('#addconsignee').click(function(){  
           $('#insertee').val("Insert");  
           $('#insert_formee')[0].reset();  
      });  

      $('#insert_formee').on("submit", function(event){  
           event.preventDefault();  
             if($('#ceename').val() == "")  
           {  
                alert("Name is required");  
           }  
           else if($('#ceeaddr').val() == '')  
           {  
                alert("Address is required");  
           }  
           else if($('#ceephn').val() == '')  
           {  
                alert("Phone Number is required");  
           }  
           else if($('#ceegst').val() == '')  
           {  
                alert("GST is required");  
           }  
            else if($('#ceecity').val() == '')  
           {  
                alert("City is required");  
           }  
            else if($('#ceecat').val() == '')  
           {  
                alert("Category is required");  
           }  
           
           else  
           {  
                $.ajax({  
                     url:"insert.php",  
                     method:"POST",  
                     data:$('#insert_formee').serialize(),  
                     beforeSend:function(){  
                          $('#insertee').val("Inserting");  
                     },  
                     success:function(data){  
                          $('#insert_formee')[0].reset();  
                          $('#add_consignee_modal').modal('hide');  
                          $('#employee_table').html(data);  
                           location.reload();
						   
                     }  
                });  
           }
      });  
 }); 

$(document).ready(function(){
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
    
});
 var flag=false;
function categorychange(html){
	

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
				
				$(html).parent().next().next().find(".rateclass").val(idnew);	
				calc();
				}
			});
			
			/*if(flag==false){
				categorychange(html);
			}*/
	
}



</script>
</html>