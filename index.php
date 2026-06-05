<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

require_once "Database/clsuser.php";

$obj = new user();

// Handle login submission
if (isset($_POST['login'])) {
    $obj->admin();
}

// Check for error parameter
$errorMessage = '';
if (isset($_GET['log']) && $_GET['log'] == 'err') {
    $errorMessage = 'Invalid Username and Password';
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Lorry</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="js/jquery-3.3.2.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            margin: 0;
            padding: 0;
        }

        /* remove browser default gap above header */
    </style>
</head>

<body>
    <div class="p-2 w-100 float-left" style="background-color:#663399; border-bottom: 2px #00CC00 solid;">
        <div style="width: 90%; margin: 0 auto;">
            <div class="col-xl-6 pl-6 float-left">
                <img class="img-fluid" src="images/LRT-Logistics-Logo.png" width="250" height="225" alt="LRT Logo" />
            </div>
            <div class="col-xl-6 pl-6 float-left" style="text-align:center; color: #fff;">
                <br>
                <b style="color:#FFFF00;">LAKSHMI RAJA TRANSPORTS</b><br>
                21A, Basin Water Works Street,<br>
                Sowcarpet, Chennai - 600 079
            </div>
        </div>
    </div>

    <form method="post" action="" style="clear: both;">
        <?php if ($errorMessage): ?>
            <div class="width_100 pt-5 text-center">
                <span style="color:red; font-weight:bold;"><?php echo htmlspecialchars($errorMessage); ?></span>
            </div>
        <?php endif; ?>

        <div class="width_100 text-center" style="padding-top: 30px; padding-bottom: 20px;">
            <input class="text_box" type="text" name="username" placeholder="Username"
                style="width: 500px; padding: 10px 15px;" required />
        </div>

        <div class="width_100 pt-2 text-center" style="padding: 20px 0;">
            <input type="password" class="text_box" name="password" placeholder="Password"
                style="width: 500px; padding: 10px 15px;" required />
        </div>

        <div class="width_100 pt-2 text-center">
            <input type="submit" class="btn btn-success" name="login" value="Login to Billing"
                style="background-color:#663399 !important; color:#ffff00 !important; padding: 5px 10px;" />
        </div>
    </form>
</body>

</html>