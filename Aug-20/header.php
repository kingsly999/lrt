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
	 <style>
	    .superadmin-nav{
	        font-size:16px;
	    }
	    a:hover{
	        text-decoration:none;
	    }
.dropdown-menu {
  display: none;
  position: absolute;
  background-color: #f0f0f0;
  min-width: 160px;
  box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
  z-index: 1;
}
.dropdown-menu a {
  color: #000 !important;
  padding: 10px 15px !important;
  text-decoration: none;
  display: block;
}
.dropdown-menu a:hover {background-color: #663399!important;color:white !important;}
.dropdown:hover .dropdown-menu {display: block;}
	</style>
<?
require_once"Database/clsuser.php";
extract($_REQUEST);
$obj=new user();
$headprofile=$obj->getprofile();

?>
<body>
<? if ($headprofile['type']==3) {?>
<div class="w-100 px-0  float-left" style="background-color:#663399;">
<div class="col-lg-4 col-xl-4 col-md-4 col-4 text-center float-left px-2">
<img class="img-fluid" src="images/LRT-Logistics-Logo.png" width="250" height="225" />
</div>
</div>
<nav class="navbar navbar-expand-sm bg-dark navbar-dark" style="background-color:#666 !important;">

<div class="col-lg-12 col-xl-12 col-md-3 col-3 float-left">
  
<ul class="navbar-nav wraper" style="width:76%;float:left;">
   <li class="nav-item active "><a class="nav-link float-right" href="update-status.php">View LR</a></li>

<li class="nav-item active ">
	<a class="nav-link float-right" href="logout.php">Logout </a>
	</li>	</ul>
<form action="statuslrno.php">
      <input type="text" placeholder="Search LR #" name="searchlrno" class="search" style="width:10%;float:left;padding:0.5%;"> &nbsp; &nbsp;
	  <button type="submit" style="float:left;padding:0.4% 0.5%; margin: 0 .4%;">Search</button>
    </form>
    </div>
    </nav>
<?}
else if ($headprofile['type']==2) {?>
<div class="w-100 px-0  float-left" style="background-color:#663399;">
<div class="col-lg-4 col-xl-4 col-md-4 col-4 text-center float-left px-2">
<img class="img-fluid" src="images/LRT-Logistics-Logo.png" width="250" height="225" />
</div>
<div class="col-lg-8 col-xl-8 col-md-8 col-8  text-center float-left p-2" style="color: #fff;">

<b style="font-size:18px; color: #ffff00;"><?=$headprofile['company_name']?></b><br/>
<?=$headprofile['company_address']?></br>
Phone : <?=$headprofile['company_phone']?>
</div>
</div>



<nav class="navbar navbar-expand-sm bg-dark navbar-dark" style="background-color:#666 !important; padding-bottom: 0 !important;">

<div class="col-lg-12 col-xl-12 col-md-3 col-3 float-left">
  
<ul class="navbar-nav wraper" style="width:76%;float:left;">

<!--
<li class="nav-item active"><a class="nav-link" href="add-lorry.php">Add Lorry</a>
<li class="nav-item active"><a class="nav-link" href="lorry-details.php">Assign Lorry</a></li>
<li class="nav-item active ">
	<a class="nav-link float-right" href="update-profile.php">Update Profile </a></li>
<li class="nav-item active"><a class="nav-link" href="arrivelorry.php">Arriving Lorry</a>
</li>-->
<li class="nav-item active assignstockli"><a class="nav-link assignstock" href="assign-stock.php" >Assign Stock</a></li>
<li class="nav-item active newlrli"><a class="nav-link newlr" href="add-stock.php" >New LR</a></li>
<li class="nav-item active clientsli"><a class="nav-link clients" href="add-user.php">Clients</a></li>
<li class="nav-item active invoiceli"><a class="nav-link invoice" href="add-invoice.php">Invoice</a></li>
<li class="nav-item active closeinvoiceli"><a class="nav-link closeinvoice" href="close_invoice.php">Close Invoice</a></li>
<li class="nav-item active closelorryli"><a class="nav-link closelorry" href="close_lorry.php">Lorry Accounts</a></li>
<!--<li class="nav-item active">
<a class="nav-link" href="lorry-status.php">View Invoice Status </a></li>-->

	<li class="nav-item active accountsli"><a class="nav-link float-right accounts" href="chitta_book.php">Chitta Book</a></li>

<li class="nav-item active logoutli">
	<a class="nav-link float-right logout" href="logout.php">Logout </a>
	</li>	
  </ul>
  <form action="lrno.php">
      <input type="text" placeholder="Search LR #" name="searchlrno" class="search" style="width:10%;float:left;padding:0.5%;"> &nbsp; &nbsp;
	  <button type="submit" style="float:left;padding:0.4% 0.5%; margin: 0 .4%;">Search</button>
    </form>
  </div>


</nav>
<? } else { ?>
<nav class="navbar navbar-expand-sm" style="background-color:#663399 !important;">
<div class="w-100 float-left">
    <h5 style="width: 20%; float:left; color: #fff;"><img class="img-fluid" src="images/LRT-Logistics-Logo.png" style="height:80px !important;" /></h5>
     <ul class="navbar-nav float-right" style="width:80%; float:right; text-align:right; padding-top:20px;">
    <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">City<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="superadmin.php">Login</a></li>
                <li><a href="city_details.php">Mapping</a></li>
              </ul></li>
<!--<li class="nav-item nav-link"><a href="superadmin.php" class="superadmin-nav">City</a></li>
   <li class="nav-item nav-link"><a href="adminlorrydetails.php" class="superadmin-nav">Lorry Detail</a></li>
    <li class="nav-item nav-link"><a href="account.php" class="superadmin-nav">Account</a></li>
      <li class="nav-item nav-link"><a href="bigaccount.php" class="superadmin-nav">Account</a></li>
       <li class="nav-item nav-link"><a href="add-user.php" class="superadmin-nav" >Client</a></li>
       <li class="nav-item nav-link"><a href="clientstatus.php" class="superadmin-nav" >Client Status</a></li>
       <li class="nav-item nav-link"><a href="cashstatus.php" class="superadmin-nav" >Cash Status</a></li>
        <li class="nav-item nav-link"><a href="cash.php" class="superadmin-nav" >City Cash Status</a></li>   -->
     <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">Account<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="bigaccount.php">Consignor</a></li>
                <li><a href="bigaccount2.php">Consignee</a></li>
              </ul></li>
    <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">Clients<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="add-user.php">List</a></li>
                <li><a href="clientstatus.php">Consignor</a></li>
                <li><a href="clientstatus2.php">Consignee</a></li>
              </ul></li>
               <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">Invoice<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="add-invoice-admin.php">Active</a></li>
                <li><a href="close_invoice_admin.php">Closed</a></li>
              
              </ul></li>
     <li class="nav-item nav-link"><a href="currentstatus.php" class="superadmin-nav" >Current Status</a></li>
      <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">Cash Status<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="cashstatus.php">Live Status</a></li>
                <li><a href="cash.php">By Date</a></li>
              </ul></li>
    <li class="nav-item nav-link"><a href="travel.php" class="superadmin-nav" >Travel Details</a></li>
      <li class="nav-item nav-link dropdown"><a href="#" class="superadmin-nav  dropdown-toggle" id="nav-list" data-toggle="dropdown">Goods<b class="caret"></b></a>
              <ul class="dropdown-menu">
                <li><a href="category.php">Category</a></li>
                <li><a href="cityrates.php">City & Rates</a></li>
              </ul></li>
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