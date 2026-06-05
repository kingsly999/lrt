<?php
require_once "header.php";
require_once "Database/clsuser.php";

session_start();
$obj = new user();

if (!isset($_SESSION['admin'])) {
    header('Location:index.php');
    exit;
}

$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];

// Database connection from user class
$conn = $obj->getConnection();


// Fetch code
$codeid = $conn->query("SELECT code FROM admin WHERE id = $adminid")->fetch_assoc();
$c = $codeid['code'] ?? 0;

// Calculate balances
//$acc_balance = $conn->query("SELECT SUM(amount) AS balance, stock_num FROM stock WHERE pay_type='2' AND code='{$c}' AND created_on = CAST(NOW() AS DATE)")->fetch_assoc();
$acc_balance = $conn->query("
    SELECT stock_num, SUM(amount) AS balance 
    FROM stock 
    WHERE pay_type='2' 
      AND code='{$c}' 
      AND created_on = CAST(NOW() AS DATE)
    GROUP BY stock_num
")->fetch_assoc();

$balance1 = $acc_balance['balance'] ?? 0;

$avai = $conn->query("SELECT balance, date FROM balance WHERE city_id=$adminid ORDER BY id DESC LIMIT 1")->fetch_assoc();
$balance2 = $avai['balance'] ?? 0;
$d = $avai['date'] ?? '';
$da = $d ? date_create($d) : null;

$balance = $balance1 + $balance2;

$tran = $conn->query("SELECT SUM(amount) AS amount FROM account WHERE type='1' AND date=CAST(NOW() AS DATE) AND loc_id=$adminid")->fetch_assoc();
$amont = $tran['amount'] ?? 0;
$balan1 = $balance + $amont;

$tran1 = $conn->query("SELECT SUM(amount) AS amount FROM account WHERE type='0' AND date=CAST(NOW() AS DATE) AND loc_id=$adminid")->fetch_assoc();
$amont1 = $tran1['amount'] ?? 0;
$balan2 = $balan1 - $amont1;

// Handle form submissions
if (isset($_POST['carry'])) {
    $bdate = date('Y-m-d', strtotime(str_replace("/", "-", $_POST['bdate'])));
    $cbalance = $_POST['cbalance'] ?? 0;
    $conn->query("INSERT INTO balance(city_id, date, balance) VALUES ('$adminid','$bdate','$cbalance')");
    echo "<script>alert('Carried Forward successfully'); window.location='accou.php';</script>";
    exit;
}

if (isset($_POST['save'])) {

    $date = date('Y-m-d', strtotime(str_replace("/", "-", $_POST['date'])));
    $description = $conn->real_escape_string($_POST['description']);
    
    // FIX: Handle type missing or empty
    $type = isset($_POST['type']) && $_POST['type'] !== "" ? (int)$_POST['type'] : 0;

    $amount = $_POST['amount'] ?? 0;

    $stmt = $conn->prepare("
        INSERT INTO account (date, description, type, amount, loc_id)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("ssiii", $date, $description, $type, $amount, $adminid);
    $stmt->execute();
    $stmt->close();

    echo "<script>alert('Inserted successfully'); window.location='accou.php';</script>";
    exit;
}


// if (isset($_POST['save'])) {
//     $date = date('Y-m-d', strtotime(str_replace("/", "-", $_POST['date'])));
//     $description = $conn->real_escape_string($_POST['description']);
//     $type = $_POST['type'];
//     $amount = $_POST['amount'];
//     $conn->query("INSERT INTO account (date, description, type, amount, loc_id) VALUES ('$date','$description','$type','$amount','$adminid')");
//     echo "<script>alert('Inserted successfully'); window.location='accou.php';</script>";
//     exit;
// }

if (isset($_POST['update'])) {
    $Id = $_POST['id'];
    $date = date('Y-m-d', strtotime(str_replace("/", "-", $_POST['date'])));
    $description = $conn->real_escape_string($_POST['description']);
    $type = $_POST['type'];
    $amount = $_POST['amount'];
    $conn->query("UPDATE account SET date='$date', description='$description', type='$type', amount='$amount', loc_id='$adminid' WHERE id=$Id");
    echo "<script>alert('Updated successfully'); window.location='accou.php';</script>";
    exit;
}

if (isset($_GET['del'])) {
    $Id = $_GET['del'];
    $conn->query("DELETE FROM account WHERE id=$Id");
    echo "<script>alert('Deleted successfully'); window.location='accou.php';</script>";
    exit;
}

$update = false;
$Id = 0;
$date = $description = $type = $amount = "";

if (isset($_GET['edit'])) {
    $Id = $_GET['edit'];
    $update = true;
    $record = $conn->query("SELECT * FROM account WHERE id=$Id AND loc_id=$adminid")->fetch_assoc();
    if ($record) {
        $date = $record['date'];
        $description = $record['description'];
        $type = $record['type'];
        $Id = $record['id'];
        $amount = $record['amount'];
    }
}

// Fetch today's transactions
$results = $conn->query("SELECT * FROM account WHERE date=CAST(NOW() AS DATE) AND loc_id=$adminid");

// Fetch last balance
$bb = $conn->query("SELECT * FROM balance WHERE city_id=$adminid ORDER BY id DESC LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Accounts</title>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="css/jquery-ui.min.css">
<style>
.accountsli { background-color:#663399; }
.accounts { color: yellow !important; font-weight:bold !important; }
.msg { margin: 30px auto; padding: 10px; border-radius: 5px; color: #3c763d; background: #dff0d8; border: 1px solid #3c763d; width: 50%; text-align: center; }
.modal { display: none; position: fixed; z-index: 1; padding-top: 100px; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
.modal-content { background-color: #fefefe; margin: auto; padding: 10px; border: 1px solid #888; width: 40%; }
.clse { color: #aaaaaa; font-size: 20px; text-align:right; }
.clse:hover, .clse:focus { color: #000; text-decoration: none; cursor: pointer; }
#myBtn { background: none!important; border: none; padding: 0!important; color: #069; text-decoration: underline; cursor: pointer; }
</style>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script> 
$(function() { $("#datepicker").datepicker(); });

$(document).ready(function(){
    var modal = $("#mymodal");
    $("#myBtn").click(function(){ modal.show(); });
    $(".clse").click(function(){ modal.hide(); });
    $(window).click(function(e){ if(e.target.id == "mymodal") modal.hide(); });
});
</script>
</head>
<body>
<div class="wraper">
<div class="w-100 float-left px-2">

<!-- Balance Summary -->
<div class="w-100 float-left" style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
    <form method="post">
        <div style="width:20%; float:left;">Available Balance: <b><?= $balance ?></b></div>
        <div style="width:20%; float:left; text-align:center;">Expenses: <b><?= $amont1 ?? 0 ?></b></div>
        <div style="width:20%; float:left; text-align:center;">Cash In: <b><?= $amont ?? 0 ?></b></div>
        <div style="width:20%; float:left; text-align:center;">
            Current Balance: <b><input type="text" name="cbalance" value="<?= $balan2 ?>" style="border:0px;font-weight:bold;width:100px"></b>
            <input type="hidden" name="bdate" value="<?= $bb['date'] ? date('d/m/Y', strtotime($bb['date'])) : '' ?>">
        </div>
        <div style="width:20%; float:left; text-align:center;"><input type="submit" name="carry" class="button" value="Carry Forward" style="padding:5px 20px !important;"></div>
    </form>
    <div style="width:20%; float:left;"><button id="myBtn">View Details</button></div>
</div>

<!-- Modal -->
<div id="mymodal" class="modal">
  <div class="modal-content">
    <span class="clse">&times;</span>
    <table width="90%" align="center" cellpadding="3" cellspacing="2">
        <tr>
            <td>Closing Balance <b>(<?= $da ? date_format($da,"d-m-Y") : '--' ?>)</b></td>
            <td align="right"><b><?= $balance2 ?? 0 ?></b></td>
        </tr>
        <?php
        $st = $conn->query("SELECT amount, stock_num FROM stock WHERE pay_type='2' AND code='{$c}' AND created_on=CAST(NOW() AS DATE)");
        if($st->num_rows == 0){
            echo '<tr><td align="center" colspan="2" style="border-top: 1px dotted #666;">No Paid LR today!</td></tr>';
        } else {
            while($stock = $st->fetch_assoc()){
                echo "<tr><td style='border-top: 1px dashed #666;'>LR # {$stock['stock_num']}</td>
                      <td align='right' style='border-top: 1px dashed #666;'>{$stock['amount']}</td></tr>";
            }
        }
        ?>
        <tr><td align="right" colspan="2" style="border-top: 1px solid #666;">Total Paid LR: <b><?= $balance1 ?? 0 ?></b></td></tr>
    </table>
  </div>
</div>

<!-- Transaction Form -->
<form method="post">
<input type="hidden" name="id" value="<?= $Id ?>">
<div class="col-lg-2 col-xl-2 col-md-6 col-12 float-left">
    Date<br/>
    <input type="text" name="date" class="textbox date" value="<?= $date ? date('d/m/Y', strtotime($date)) : '' ?>" style="width:150px" required>
</div>
<div class="col-lg-4 col-xl-4 col-md-6 col-12 float-left">
    Description<br/>
    <input type="text" name="description" value="<?= htmlspecialchars($description) ?>" class="textbox" style="width:90%" required>
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 float-left">
    Type<br/>
    <input type="radio" id="cash_in" name="type" value="1" <?= $type==1?'checked':'' ?>> Cash In
    <input type="radio" id="cash_out" name="type" value="0" <?= $type==0?'checked':'' ?>> Cash Out
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 float-left">
    Amount<br/>
    <input type="text" name="amount" value="<?= htmlspecialchars($amount) ?>" class="textbox" style="width:80%" required>
</div>
<div class="col-lg-2 col-xl-2 col-md-6 col-12 text-center float-left"><br>
    <button class="button" type="submit" name="<?= $update ? 'update' : 'save' ?>"><?= $update ? 'Update' : 'Add Entry' ?></button>
</div>
</form>

<!-- Today's Transactions -->
<div class="w-100 px-1 float-left">
<table class="table table-striped">
    <thead>
        <tr>
            <th>Date</th>
            <th>Description</th>
            <th>Type</th>
            <th>Amount</th>
            <th colspan="2">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if($results->num_rows==0): ?>
            <tr><td align="center" colspan="5">No Transaction Added today!</td></tr>
        <?php else: ?>
            <?php while($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><?= date('d-m-Y', strtotime($row['date'])) ?></td>
                    <td><?= htmlspecialchars($row['description']) ?></td>
                    <td><?= $row['type']==1?'Cash In':'Cash Out' ?></td>
                    <td><?= $row['amount'] ?></td>
                    <td>
                        <a href="accou.php?edit=<?= $row['id'] ?>"><img src="images/edit.png" width="20px"></a>
                        <a href="accou.php?del=<?= $row['id'] ?>" onclick="return confirm('Are you sure to delete?')"><img src="images/delete.png" width="25px"></a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php endif; ?>
    </tbody>
</table>
</div>

</body>
</html>
