<?
extract($_REQUEST);
require_once"header.php";
$obj=new user();
if(!isset($_SESSION['admin'])){
	header('Location:index.php');
}
$profile=$obj->getprofile();

if(isset($updateprofile)){
	$obj->updateprofile();
}
?>
<div class="wraper">
<form method="post" enctype="multipart/form-data">
<div class="w-100  float-left  px-5">
<div class="w-50 float-left">
<input type="hidden" name="hidimg" value="<?=$profile['company_logo']?>" />
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 mx-auto">
Company Name 
<input type="text"  name="cname" class="textbox" value="<?=$profile['company_name']?>"  />
</div>
<div class="col-lg-3 col-xl-3 col-md-6 col-12 p-2 mx-auto">
Company Address 
<textarea name="caddress" class="textarea"><?=$profile['company_address']?></textarea>

</div>
</div>
<div class="w-50 float-left">
<div class="col-lg-12 col-xl-12 col-md-12 col-12 p-2 float-left">
Company Phone <br/>
<input type="text" name="cphone" class="textbox" value="<?=$profile['company_phone']?>" />
</div>
<div class="col-lg-12 col-xl-12 col-md-12 p-2 float-left">
Company Logo <br/><br/>
<input type="file" name="img1"  /> 
</div>

<div class="col-lg-12 col-xl-12 col-md-12 p-3 px-5 float-left"><br/>
<input type="submit" name="updateprofile" value="Update" class="button"/>
</div>
</div>
</div>
</form>

</div>
</body>
</html>