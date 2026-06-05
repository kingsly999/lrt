<?
extract($_REQUEST);
require_once "header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$cid=$_GET['id'];
$select=$obj->selectrate($cid);
$selectuser=mysql_fetch_assoc($select);
$name=preg_split( " (,|~) ",$selectuser['category_rate']);
//explode(",",$selectuser['category_rate']);
$cat=$selectuser['category'];
$ss=mysql_query("select * from category where category='$cat'");
if(isset($updatecity)){
	  $obj->updatecityrates();
}
?>
<style>td{padding:5px;}</style>
<div class="wraper" align='center'>
<form method="post" enctype="multipart/form-data">
<div class="w-100  float-left  px-4"><br>
<table>
    <tr>
        <td><b>Client Name</b></td><td><b>:</b></td>
        <td><? echo $selectuser['client_name'];?></td></tr>
    <tr>
        <td><b>Client City</b></td><td><b>:</b></td>
        <td><? $iid=$selectuser['client_city'];
        $ro=mysql_query("SELECT * from city_details where id='$iid'");
$row=mysql_fetch_array($ro);
echo $row['city'];?></td>
    </tr>
    <tr>
        <td><b>Category</b></td><td><b>:</b></td>
        <td><? echo $selectuser['category'];?></td>
    </tr>
</table>
<div class="col-5 p-2" style="text-align:center;">
<div class="col-lg-10 col-xl-10 col-md-8 col-8 p-2 float-left">
<?while($ss1=mysql_fetch_assoc($ss)){?>
<input type="hidden" value="<?=$ss1['id']?>" class="textbox" name=goode[] style="width: 100% !important;" readonly/>
<input type="text" value="<?=$ss1['goods_description']?>" class="textbox" style="width: 100% !important;" readonly/>
<?}?>
</div>
<div class="col-lg-2 col-xl-2 col-md-4 col-4 p-2 float-left">
<?if($selectuser['category_rate']!=''){
    for($j=1;$j<=count($name);$j+=2){?>
     <input type="text" name="rate[]" class="textbox w-100" value="<?echo $name[$j];?>" required><br/> 
<?}
}
else if($selectuser['category_rate']==''){

    for($i=0;$i<mysql_num_rows($ss);$i++){
    
    ?>
      <input type="text" name="rate[]" class="textbox w-100" value="<?echo 0;?>" required><br/> 
<?
}}//if($name[$i]==''){echo 0;}else{echo $name[$i];?>
</div>
</div>
<div class="col-lg-4 col-xl-4 col-md-4 col-6 p-3" style="text-align:center;">
    <input type="submit" name="updatecity" value="Update City Rates" class="button"/></div>
</div>
</form>
</div>