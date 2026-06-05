<?php
session_start();
ob_start();
error_reporting(1);

require_once("Database/clsuser.php");

$obj = new user();
$headprofile = $obj->getprofile();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Lorry</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- jQuery -->
    <script src="js/jquery-3.3.2.min.js"></script>

    <!-- Bootstrap -->
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <!-- jQuery UI -->
    <script src="js/jquery-ui.min.js"></script>
    <link rel="stylesheet" href="css/jquery-ui.min.css">

    <!-- Select2 -->
    <link rel="stylesheet" href="css/select2.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

    <!-- NiceScroll -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.nicescroll/3.7.6/jquery.nicescroll.min.js"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">

    <style>
        .superadmin-nav {
            font-size: 16px;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            background-color: #f0f0f0;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
            z-index: 9999;
        }

        .dropdown-menu a {
            color: #000 !important;
            padding: 10px 15px !important;
            text-decoration: none;
            display: block;
        }

        .dropdown-menu a:hover {
            background-color: #663399 !important;
            color: white !important;
        }

        .dropdown:hover .dropdown-menu {
            display: block;
        }
    </style>
</head>

<body>

    <?php if ($headprofile['type'] == 3): ?>
        <!-- TYPE 3 UI -->
        <div class="w-100 float-left" style="background-color:#663399;">
            <div class="col-lg-4 text-center float-left px-2">
                <img src="images/LRT-Logistics-Logo.png" width="250" class="img-fluid" />
            </div>
        </div>

        <nav class="navbar navbar-expand-sm navbar-dark" style="background-color:#666 !important;">
            <div class="col-lg-12 float-left">
                <ul class="navbar-nav" style="width:76%; float:left;">
                    <li class="nav-item"><a class="nav-link" href="update-status.php">View LR</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                </ul>
                <form action="statuslrno.php">
                    <input type="text" placeholder="Search LR #" name="searchlrno" class="search"
                        style="width:10%; float:left; padding:0.5%;">
                    <button type="submit" style="float:left; padding:0.4% 0.5%; margin-left:5px;">Search</button>
                </form>
            </div>
        </nav>

    <?php elseif ($headprofile['type'] == 2): ?>
        <!-- TYPE 2 UI -->
        <div class="w-100 float-left" style="background-color:#663399;">
            <div class="col-lg-4 text-center float-left px-2">
                <img src="images/LRT-Logistics-Logo.png" width="250" class="img-fluid" />
            </div>

            <div class="col-lg-8 text-center float-left p-2" style="color:white;">
                <b style="font-size:18px; color:#ffff00;"><?= $headprofile['company_name'] ?></b><br>
                <?= $headprofile['company_address'] ?><br>
                Phone : <?= $headprofile['company_phone'] ?>
            </div>
        </div>

        <nav class="navbar navbar-expand-sm navbar-dark" style="background-color:#666 !important;">
            <div class="col-lg-12 float-left">
                <ul class="navbar-nav" style="width:76%; float:left;">

                    <li class="nav-item"><a class="nav-link" href="assign-stock.php">Assign Stock</a></li>
                    <li class="nav-item"><a class="nav-link" href="add-stock.php">New LR</a></li>
                    <li class="nav-item"><a class="nav-link" href="add-user.php">Clients</a></li>
                    <li class="nav-item"><a class="nav-link" href="add-invoice.php">Invoice</a></li>
                    <li class="nav-item"><a class="nav-link" href="close_invoice.php">Close Invoice</a></li>
                    <li class="nav-item"><a class="nav-link" href="close_lorry.php">Lorry Accounts</a></li>
                    <li class="nav-item"><a class="nav-link" href="chitta_book.php">Chitta Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="detailed_report.php">Detailed Report</a></li>
                    <li class="nav-item"><a class="nav-link" href="full_report.php">Full Report</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">Tracking</a>
                        <ul class="dropdown-menu">
                            <li><a href="batch_hub_arrival.php">Batch Hub Arrival</a></li>
                            <li><a href="hub_scanner_app.php">Hub Scanner Menu</a></li>
                            <li><a href="agent_delivery.php">Driver GPS App</a></li>
                            <li><a href="tracking.php">Client Tracking Link</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>

                </ul>

                <form action="lrno.php">
                    <input type="text" name="searchlrno" placeholder="Search LR #" class="search"
                        style="width:10%; float:left; padding:0.5%;">
                    <button type="submit" style="float:left; padding:0.4% 0.5%; margin-left:5px;">Search</button>
                </form>
            </div>
        </nav>

    <?php elseif ($headprofile['type'] == 4): ?>
        <!-- TYPE 4 UI -->
        <div class="w-100 float-left" style="background-color:#663399;">
            <div class="col-lg-4 text-center float-left px-2">
                <img src="images/LRT-Logistics-Logo.png" width="250" class="img-fluid" />
            </div>

            <div class="col-lg-8 text-center float-left p-2" style="color:white;">
                <b style="font-size:18px; color:#ffff00;"><?= $headprofile['company_name'] ?></b><br>
                <?= $headprofile['company_address'] ?><br>
                Phone : <?= $headprofile['company_phone'] ?>
            </div>
        </div>

        <nav class="navbar navbar-expand-sm navbar-dark" style="background-color:#666 !important;">
            <div class="col-lg-12 float-left">
                <ul class="navbar-nav" style="width:76%; float:left;">

                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="close_invoice.php">Close Invoice</a></li>
                    <li class="nav-item"><a class="nav-link" href="close_lorry.php">Lorry Accounts</a></li>
                    <li class="nav-item"><a class="nav-link" href="chitta_book.php">Chitta Book</a></li>
                    <li class="nav-item"><a class="nav-link" href="detailed_report.php">Detailed Report</a></li>
                    <li class="nav-item"><a class="nav-link" href="full_report.php">Full Report</a></li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">Account</a>
                        <ul class="dropdown-menu">
                            <li><a href="billingconsignor.php">Consignor</a></li>
                            <li><a href="billingconsignee.php">Consignee</a></li>
                            <li><a href="viewbilling.php">View Bill</a></li>
                            <li><a href="received_payment.php">Received Payment</a></li>
                            <li><a href="balance.php">Balance</a></li>
                            <li><a href="topay_branch_report.php">To Pay Branch Report</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#">Tracking</a>
                        <ul class="dropdown-menu">
                            <li><a href="hub_scanner_app.php">Hub Scanner Menu</a></li>
                            <li><a href="agent_delivery.php">Driver GPS App</a></li>
                            <li><a href="tracking.php">Client Tracking Link</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>

                </ul>

                <form action="lrno.php">
                    <input type="text" name="searchlrno" placeholder="Search LR #" class="search"
                        style="width:10%; float:left; padding:0.5%;">
                    <button type="submit" style="float:left; padding:0.4% 0.5%; margin-left:5px;">Search</button>
                </form>
            </div>
        </nav>

    <?php else: ?>
        <!-- SUPER ADMIN UI -->
        <nav class="navbar navbar-expand-sm" style="background-color:#663399 !important;">
            <div class="w-100">
                <img src="images/LRT-Logistics-Logo.png" style="height:80px;" />

                <ul class="navbar-nav float-right" style="padding-top:20px;">
                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">City</a>
                        <ul class="dropdown-menu">
                            <li><a href="superadmin.php">Login</a></li>
                            <li><a href="city_details.php">Mapping</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Account</a>
                        <ul class="dropdown-menu">
                            <li><a href="bigaccount.php">Consignor</a></li>
                            <li><a href="bigaccount2.php">Consignee</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Clients</a>
                        <ul class="dropdown-menu">
                            <li><a href="add-user.php">List</a></li>
                            <li><a href="clientstatus.php">Consignor</a></li>
                            <li><a href="clientstatus2.php">Consignee</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Invoice</a>
                        <ul class="dropdown-menu">
                            <li><a href="add-invoice-admin.php">Active</a></li>
                            <li><a href="close_invoice_admin.php">Closed</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link superadmin-nav" href="currentstatus.php">Current Status</a></li>
                    <li class="nav-item"><a class="nav-link superadmin-nav" href="detailed_report.php">Detailed Report</a></li>
                    <li class="nav-item"><a class="nav-link superadmin-nav" href="full_report.php">Full Report</a></li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Cash
                            Status</a>
                        <ul class="dropdown-menu">
                            <li><a href="cashstatus.php">Live Status</a></li>
                            <li><a href="cash.php">By Date</a></li>
                            <li><a href="topay_branch_report.php">To Pay Branch Report</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link superadmin-nav" href="travel.php">Travel Details</a></li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Goods</a>
                        <ul class="dropdown-menu">
                            <li><a href="category.php">Category</a></li>
                            <li><a href="cityrates.php">City & Rates</a></li>
                        </ul>
                    </li>

                    <li class="nav-item dropdown"><a class="nav-link dropdown-toggle superadmin-nav" href="#">Tracking
                            Tools</a>
                        <ul class="dropdown-menu">
                            <li><a href="hub_scanner_app.php">Hub Scanner Menu</a></li>
                            <li><a href="agent_delivery.php">Driver GPS App</a></li>
                            <li><a href="tracking.php">Client Tracking Link</a></li>
                        </ul>
                    </li>

                    <li class="nav-item"><a class="nav-link superadmin-nav" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </nav>

    <?php endif; ?>

    <script>
        $(document).ready(function () {
            $('.select2').select2().on("select2:open", function () {
                $('.select2-results__options').niceScroll({
                    cursorcolor: "#ccc",
                    cursorwidth: "8px",
                    autohidemode: false,
                    cursorborder: "1px solid #ccc",
                    horizrailenabled: false
                });
            });
        });
    </script>