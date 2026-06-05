<?
require_once"clslocaldatabase.php";
class user extends database
{
	
function user()
{
date_default_timezone_set('Asia/Kolkata');
parent::database();
}

function admin()
{
extract($_REQUEST);
$sql=mysql_query( "SELECT * FROM  admin WHERE `username`='$username' and `password`='$password'" );
$sqlno=mysql_num_rows($sql);
$sqlfetch=mysql_fetch_assoc($sql);
var_dump($sqlfetch);
if(!$sqlno){
echo "<script>window.location='index.php?log=err';</script>";
}
else{
	session_start();
	$_SESSION['adminid']=$sqlfetch['id'];
	$_SESSION['admincode']=$sqlfetch['code'];
	$_SESSION['admin']=$username;
	$_SESSION['type']=$sqlfetch['type'];
	$_SESSION['company_address']=$sqlfetch['company_address'];
	$_SESSION['company_phone']=$sqlfetch['company_phone'];
	if ($sqlfetch['type']==1) {
		echo "<script>window.location='superadmin.php';</script>";
	} elseif($sqlfetch['type']==2) {
echo "<script>window.location='assign-stock.php';</script>";
	} else {
echo "<script>window.location='update-status.php';</script>";	    
	}
}
}


}

?>