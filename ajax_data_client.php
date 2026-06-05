<?
error_reporting(1);
session_start();
require_once"Database/clsuser.php";
$obj=new user();
$objj=new user();
extract($_REQUEST);


		$user=mysql_query("select * from client_details where client_name  LIKE '%$consigname%'order by client_name");

	

?>
<style>
    
    #myBtn1{
  background: none!important;
  border: none;
  padding: 0!important;
  color: #069;
  text-decoration: underline;
  cursor: pointer;
}

   #myBtn2{
  background: none!important;
  border: none;
  padding: 0!important;
  color: #069;
  text-decoration: underline;
  cursor: pointer;
}
   #myBtn3{
  background: none!important;
  border: none;
  padding: 0!important;
  color: #069;
  text-decoration: underline;
  cursor: pointer;
}
    
</style>



<table class="table table-striped">
<tr>
<th width=20%>Name</th>
<th width=20%>Address</th>
<th width=12%>City</th>
<th width=8%>Phone Number</th>
<th width=12%>GST</th>
<th width=14%>Goods Category</th>
<th width=7%>Edit</th>
<th width=7%>Delete</th>
</tr>
<?$count=mysql_num_rows($user);
if(!$count){?>
	<tr><td  align="center" colspan="5">No details !</tr>
<?}else{ 
while($val=mysql_fetch_assoc($user)){?>
<tr>
<td><?=$val['client_name']?></td>
<td><?=$val['client_address']?></td>
<td><?$cit=$val['client_city'];$res=mysql_query("SELECT * from city_details where id='$cit'");
$row = mysql_fetch_array($res);
echo $row['city'];?></td>
<td><?=$val['client_mobile']?></td>
<td><?=$val['client_gst']?></td>
<td><?=$val['category'];
//if($val['client_type']=='Consignor'){?>
<br><input type="button" name="edit" class="edit_data" value="Rates" id="<?php echo $val["id"]; ?>" style="cursor:pointer;float:left;border:none;background:transparent;text-decoration:underline; padding:0px !important;">
<?//}?>
</td>
<td><a href="add-user.php?id=<?=$val['id']?>"><img src="images/edit.png" height=20></a></td>
<td><a href="add-user.php?del=<?=$val['id']?>" onclick="return confirm('Are you sure want to delete?')"><img src="images/delete.png"></a></td>
</tr>
<?}}?>
</table>








<script>
 $("#myBtn1").click(function(){   
var modal1 = document.getElementById("mymodal");
var btn1 = document.getElementById("myBtn1");
var span1 = document.getElementsByClassName("clse")[0];
btn1.onclick = function() {
  modal1.style.display = "block";
}
span1.onclick = function() {
  modal1.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal1.style.display = "none";
  }
}
});
$("#myBtn2").click(function(){ 
var modal2 = document.getElementById("mymodal2");
var btn2 = document.getElementById("myBtn2");
var span2 = document.getElementsByClassName("clse2")[0];
btn2.onclick = function() {
  modal2.style.display = "block";
}
span2.onclick = function() {
  modal2.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal2.style.display = "none";
  }
}
});


$("#myBtn3").click(function(){ 
var modal3 = document.getElementById("mymodal3");
var btn3 = document.getElementById("myBtn3");
var span3 = document.getElementsByClassName("clse3")[0];
btn3.onclick = function() {
  modal3.style.display = "block";
}
span3.onclick = function() {
  modal3.style.display = "none";
}
window.onclick = function(event) {
  if (event.target == modal) {
    modal3.style.display = "none";
  }
}
});    
function addmore(btn){
    
    var html='';
     html+='<div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-2" style="margin-top: 8px;"><input type="text" name="cashintext[]" class="textbox"  style="width:90%;" value=""/></div><div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-2" style="margin-top: 8px;" ><input type="text" name="cashinvalue[]" class="textbox cashintext" onkeyup="calcin()" style="width:100%; text-align:right;" value=""/></div>';

    $(html).insertBefore(".nextdiv");
   // $(btn).parent().parent().next().append(html);
}
 
 
 
function addmorecashout(btn){
    
    var html='';
     html+='<div class="col-lg-9 col-xl-9 col-md-9 col-12 float-left p-2" style="margin-top: 8px;"><input type="text" name="cashouttext[]" class="textbox"  style="width:90%;" value=""/></div><div class="col-lg-3 col-xl-3 col-md-3 col-12 float-left p-2" style="margin-top: 8px;" ><input type="text" name="cashoutvalue[]" class="textbox cashouttext" onkeyup="calcout()"  style="width:100%; text-align:right;" value=""/></div>';

    $(html).insertBefore(".nextdivcashout");
   // $(btn).parent().parent().next().append(html);
} 
 
 function calcin(){
     var cashinvalue=0;
     $(".cashinlabel").each(function(){
         
         var value=$(this).text();
          if(value==""){
             value=0;
         }
         cashinvalue=parseFloat(cashinvalue)+parseFloat(value);
     });
     
      $(".cashintext").each(function(){
         
         var value=$(this).val();
          if(value==""){
             value=0;
         }
         cashinvalue=parseFloat(cashinvalue)+parseFloat(value);
     });
     
     $(".cashinvalue").text(cashinvalue);
     
      var cashout=$(".cashoutvalue").text();
     
     var total=parseFloat(cashinvalue)-parseFloat(cashout);
     $(".totalvalue").text(total);
     
     $(".totalvaluehidden").val(total);
     $(".cashintotal").val(cashinvalue);
 }
 
  function calcout(){
     var cashoutvalue=0;
     $(".cashoutlabel").each(function(){
         
         var value=$(this).text();
         if(value==""){
             value=0;
         }
         cashoutvalue=parseFloat(cashoutvalue)+parseFloat(value);
     });
     
      $(".cashouttext").each(function(){
         
         var value=$(this).val();
          if(value==""){
             value=0;
         }
         cashoutvalue=parseFloat(cashoutvalue)+parseFloat(value);
     });
     
     
     $(".cashoutvalue").text(cashoutvalue);
     
     $(".cashouttotal").val(cashoutvalue);
     var cashinvalue=$(".cashinvalue").text();
     
     var total=parseFloat(cashinvalue)-parseFloat(cashoutvalue);
     $(".totalvalue").text(total);
     
     $(".totalvaluehidden").val(total);
     
 }
 
 
    
</script>







