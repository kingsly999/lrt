<?
session_start();
ob_start();
ob_flush();
error_reporting(1);?>
<html>
<head>
<title>Lorry </title>
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
	 <script src="js/bootstrap.min.js"></script>
	 <script src="js/jquery-ui.min.js"></script>
	 <script src="js/myscript.js"></script>
	  <script src="js/select2.full.js"></script>
	<script src="js/select2.full.min.js"></script>
	  <script src="js/select2.min.js"></script>
	   <script src="js/select2.min_new.js"></script>
	   <script src="js/jquery.nicescroll.min.js"></script>
	   <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
     <link rel="stylesheet" href="css/style.css">
	 <link rel="stylesheet" href="css/select2.css">
     <link rel="stylesheet" href="css/bootstrap.min.css">
     <link rel="stylesheet" href="css/jquery-ui.min.css">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css">
	 </head>
<?
require_once"Database/clsuser.php";
extract($_REQUEST);
$obj=new user();
$headprofile=$obj->getprofile();

?>
<body>
<? if ($headprofile['type']==2) {?>
<div class="w-100 px-0  float-left " >
<div class="col-lg-4 col-xl-4 col-md-4 col-4 text-center float-left px-2">
<img src="images/Logo/SLS-Logo.jpg" height="60"/>
</div>
<div class="col-lg-8 col-xl-8 col-md-8 col-8  text-center float-left p-2">

<b style="font-size:18px;"><?=$headprofile['company_name']?></b><br/>
<?=$headprofile['company_address']?></br>
Phone : <?=$headprofile['company_phone']?>
</div>
</div>



<nav class="navbar navbar-expand-sm bg-dark navbar-dark">

<div class="col-lg-12 col-xl-12 col-md-3 col-3 float-left">
  
<ul class="navbar-nav wraper" style="width:76%;float:left;">

<li class="nav-item active"><a class="nav-link" href="add-stock.php" style="color:#ffff00;"><b>New LR</b></a></li>
<li class="nav-item active"><a class="nav-link" href="add-user.php">Clients</a></li>
<li class="nav-item active"><a class="nav-link" href="assign-stock.php">Assign Stock</a></li>
<li class="nav-item active"><a class="nav-link" href="lorry-details.php">Assign Lorry </a></li>




<li class="nav-item active"><a class="nav-link" href="add-lorry.php">Add Lorry</a>
<li class="nav-item active"><a class="nav-link" href="arrivelorry.php">Arriving Lorry</a>
</li>
<li class="nav-item active">
<a class="nav-link" href="lorry-status.php">View Lorry Status </a></li>



<li class="nav-item active ">
	<a class="nav-link float-right" href="update-profile.php">Update Profile </a>
	</li>
<li class="nav-item active ">
	<a class="nav-link float-right" href="logout.php">Logout </a>
	</li>	
  </ul>
  <form action="lrno.php">
      <input type="text" placeholder="Search LR #" name="searchlrno" class="search" style="width:10%;float:left;padding:0.5%;"> &nbsp; &nbsp;
	  <button type="submit" style="float:left;padding:0.4% 0.5%; margin: 0 .4%;">Search</button>
    </form>
  </div>


</nav>
<? } else { ?>
<nav class="navbar navbar-expand-sm" style="background:#0E3746;">
<div class="w-100 float-left">
  <ul class="navbar-nav float-right" style="width:60%;">
    <li class="nav-item nav-link"><a href="superadmin.php" class="superadmin-nav">City</a></li>
    <li class="nav-item nav-link"><a href="adminlorrydetails.php" class="superadmin-nav">Lorry Detail</a></li>
    <li class="nav-item nav-link"><a href="account.php" class="superadmin-nav">Account</a></li>
    <li class="nav-item nav-link"><a href="bigaccount.php" class="superadmin-nav">Big Data</a></li>
    <li class="nav-item nav-link"><a href="add-user.php" class="superadmin-nav" >Client</a></li>
    <li class="nav-item nav-link"><a href="clientstatus.php" class="superadmin-nav" >Client Status</a></li>
     <li class="nav-item nav-link"><a href="currentstatus.php" class="superadmin-nav" >Current Status</a></li>
     <li class="nav-item nav-link"><a href="logout.php" class="superadmin-nav" >Logout</a></li>
    
  </ul>
  </div>
</nav>
<? } ?>
<script>
$(document).ready(function(){
$('.select2').select2()
.on("select2:open", function () {
    $('.select2-results__options').niceScroll({
       cursorcolor: "#ccc",
        cursorwidth: "8px",
        autohidemode: false,
        cursorborder: "1px solid #ccc",
        horizrailenabled: false,
    });
});

});
</script>