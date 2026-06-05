<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();
if (!isset($_SESSION['admin'])) {
  header('Location:index.php');
  exit;
}

$admin = $obj->getprofile();
$adminid = $_SESSION['adminid'];



if (isset($_POST['savechitta'])) {
  $datacashin = array();
  $cashintext = $_POST["cashintext"] ?? [];
  for ($k = 0; $k < sizeof($cashintext); $k++) {
    $datacashin["text"][]  = $cashintext[$k];
    $datacashin["value"][] = $_POST["cashinvalue"][$k] ?? '';
  }
  $jsoncashin = json_encode($datacashin);

  $datacashout = array();
  $cashouttext = $_POST["cashouttext"] ?? [];
  for ($k = 0; $k < sizeof($cashouttext); $k++) {
    $datacashout["text"][]  = $cashouttext[$k];
    $datacashout["value"][] = $_POST["cashoutvalue"][$k] ?? '';
  }
  $jsoncashout = json_encode($datacashout);

  // Sanitize all numeric fields — empty string causes "Data truncated" on numeric DB columns
  $closingbalance = floatval($_POST['closingbalance'] ?? 0);
  $paidlr = floatval($_POST['paidlr'] ?? 0);
  $lorrycollection = floatval($_POST['lorrycollection'] ?? 0);
  $cash_in_atm = floatval($_POST['cash_in_atm'] ?? 0);
  $lorryadvance = floatval($_POST['lorryadvance'] ?? 0);
  $bata = floatval($_POST['bata'] ?? 0);
  $cartage = floatval($_POST['cartage'] ?? 0);
  $loading_unloading = floatval($_POST['loading_unloading'] ?? 0);
  $tea_expenses = floatval($_POST['tea_expenses'] ?? 0);
  $stationary = floatval($_POST['stationary'] ?? 0);
  $others = floatval($_POST['others'] ?? 0);
  $salary = floatval($_POST['salary'] ?? 0);
  $cashintotal = floatval($_POST['cashintotal'] ?? 0);
  $cashouttotal = floatval($_POST['cashouttotal'] ?? 0);
  $totalvalue = floatval($_POST['totalvalue'] ?? 0);
  // Text fields — escape for safety
  $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
  $other_description = mysqli_real_escape_string($conn, $_POST['other_description'] ?? '');
  // Date field — from hidden input in ajax_data_chitta.php form
  $chitta_date = mysqli_real_escape_string($conn, $_POST['chitta_date'] ?? date('Y-m-d'));

  mysqli_query($conn, "INSERT INTO `chitta_book`(`date`,`closing_balance`,`paid_lr`,`lorry_collection`,`cash_in_atm`,`cash_in_array`,`cash_in_description`,`lorry_advance`,`bata`,`cartage`,`loading_unloading`,`tea_expense`,`stationary`,`others`,`salary`,`cash_out_array`,`others_description`,`total_cash_in`,`total_cash_out`,`final_total`,`status`) VALUES ('$chitta_date','$closingbalance','$paidlr','$lorrycollection','$cash_in_atm','" . mysqli_real_escape_string($conn, $jsoncashin) . "','$description','$lorryadvance','$bata','$cartage','$loading_unloading','$tea_expenses','$stationary','$others','$salary','" . mysqli_real_escape_string($conn, $jsoncashout) . "','$other_description','$cashintotal','$cashouttotal','$totalvalue','Open')");

  header("Location: chitta_book.php?saved=1");
  exit;
}


if (isset($_POST['carry_forward'])) {
  $datacashin = array();
  $cashintext = $_POST["cashintext"] ?? [];
  for ($k = 0; $k < sizeof($cashintext); $k++) {
    $datacashin["text"][] = $cashintext[$k];
    $datacashin["value"][] = $_POST["cashinvalue"][$k] ?? '';
  }
  $jsoncashin = json_encode($datacashin);

  $datacashout = array();
  $cashouttext = $_POST["cashouttext"] ?? [];
  for ($k = 0; $k < sizeof($cashouttext); $k++) {
    $datacashout["text"][] = $cashouttext[$k];
    $datacashout["value"][] = $_POST["cashoutvalue"][$k] ?? '';
  }
  $jsoncashout = json_encode($datacashout);

  // Sanitize all numeric fields
  $closingbalance = floatval($_POST['closingbalance'] ?? 0);
  $paidlr = floatval($_POST['paidlr'] ?? 0);
  $lorrycollection = floatval($_POST['lorrycollection'] ?? 0);
  $cash_in_atm = floatval($_POST['cash_in_atm'] ?? 0);
  $lorryadvance = floatval($_POST['lorryadvance'] ?? 0);
  $bata = floatval($_POST['bata'] ?? 0);
  $cartage = floatval($_POST['cartage'] ?? 0);
  $loading_unloading = floatval($_POST['loading_unloading'] ?? 0);
  $tea_expenses = floatval($_POST['tea_expenses'] ?? 0);
  $stationary = floatval($_POST['stationary'] ?? 0);
  $others = floatval($_POST['others'] ?? 0);
  $salary = floatval($_POST['salary'] ?? 0);
  $cashintotal = floatval($_POST['cashintotal'] ?? 0);
  $cashouttotal = floatval($_POST['cashouttotal'] ?? 0);
  $totalvalue = floatval($_POST['totalvalue'] ?? 0);
  $description = mysqli_real_escape_string($conn, $_POST['description'] ?? '');
  $other_description = mysqli_real_escape_string($conn, $_POST['other_description'] ?? '');
  // Date field — from hidden input in ajax_data_chitta.php form
  $chitta_date = mysqli_real_escape_string($conn, $_POST['chitta_date'] ?? date('Y-m-d'));

  mysqli_query($conn, "INSERT INTO `chitta_book`(`date`,`closing_balance`,`paid_lr`,`lorry_collection`,`cash_in_atm`,`cash_in_array`,`cash_in_description`,`lorry_advance`,`bata`,`cartage`,`loading_unloading`,`tea_expense`,`stationary`,`others`,`salary`,`cash_out_array`,`others_description`,`total_cash_in`,`total_cash_out`,`final_total`,`status`) VALUES ('$chitta_date','$closingbalance','$paidlr','$lorrycollection','$cash_in_atm','" . mysqli_real_escape_string($conn, $jsoncashin) . "','$description','$lorryadvance','$bata','$cartage','$loading_unloading','$tea_expenses','$stationary','$others','$salary','" . mysqli_real_escape_string($conn, $jsoncashout) . "','$other_description','$cashintotal','$cashouttotal','$totalvalue','Closed')");

  header("Location: chitta_book.php?carried=1");
  exit;
}

// ✅ Show success popup after Save Book or Carry Forward redirect
if (isset($_GET['saved'])) {
  echo "<script>alert('✅ Chitta Book Saved Successfully!');</script>";
}
if (isset($_GET['carried'])) {
  echo "<script>alert('✅ Chitta Book Carried Forward Successfully!');</script>";
}

$otheradmin = mysqli_query($conn, "SELECT city FROM admin WHERE id != '$adminid' AND city != ''");
$result = mysqli_query($conn, "SELECT * FROM account");
$codeid = mysqli_fetch_assoc(mysqli_query($conn, "SELECT code FROM admin WHERE id=$adminid"));
$c = $codeid['code'];
$acc_balance = mysqli_query($conn, "SELECT SUM(amount) AS balance FROM stock WHERE pay_type='2' AND code='{$c}' AND created_on=CAST(NOW() AS DATE)");
$acc_bal = mysqli_fetch_array($acc_balance);
$balance1 = $acc_bal['balance'];


$avai = mysqli_query($conn, "SELECT balance, date FROM balance WHERE city_id=$adminid ORDER BY id DESC LIMIT 1");
$avail = mysqli_fetch_array($avai);
$balance2 = $avail['balance'];
$d = $avail['date'];
$da = date_create($d);
$balance = $balance1 + $balance2;

$tran = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='1' AND date=CAST(NOW() AS DATE) AND loc_id=$adminid");
while ($trans = mysqli_fetch_array($tran)) {
  $amont = $trans['amount'];
  $balan1 = $balance + $amont;
}
$tran1 = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='0' AND date=CAST(NOW() AS DATE) AND loc_id=$adminid");
while ($trans1 = mysqli_fetch_array($tran1)) {
  $amont1 = $trans1['amount'];
  $balan2 = $balan1 - $amont1;
}

// Only $date and $Id are needed for the date input rendering below
$date = "";
$Id = 0;

// Legitimate: Carry forward balance to a new date
if (isset($_POST['carry'])) {
  $dateformatchange = str_replace("/", "-", $_POST['bdate']);
  $bdate = date('Y-m-d', strtotime($dateformatchange));
  $ball = $cbalance;
  mysqli_query($conn, "INSERT INTO balance(city_id,date,balance) VALUES ('$adminid','$bdate','$ball')") or die('error');
  echo "<script>alert('Carried Forward successfully');</script>";
  echo "<script>window.location='chitta_book.php';</script>";
  exit;
}


$fetch = mysqli_query($conn, "SELECT * FROM balance WHERE city_id=$adminid");
$bb = mysqli_fetch_array($fetch);
?>
<link rel="stylesheet" href="css/jquery-ui.min.css">
<script src="js/jquery-ui.min.js"></script>
<script> $(function () {
    $("#chitDatepicker").datepicker({
      dateFormat: 'dd/mm/yy',
      changeMonth: true,
      changeYear: true,
      onSelect: function (dateText) {
        // Fire AJAX immediately when date is picked from calendar
        var action = "getclosingbalance";
        $.ajax({
          type: 'post',
          url: 'ajax_data_chitta.php',
          data: { date: dateText, action: action },
          success: function (response) {
            $('#chittabookdetails').html(response);
          }
        });
      }
    });
  });</script>
<style>
  .accountsli {
    background-color: #663399;
  }

  .accounts {
    color: yellow !important;
    font-weight: bold !important;
  }
</style>

<style>
  .msg {
    margin: 30px auto;
    padding: 10px;
    border-radius: 5px;
    color: #3c763d;
    background: #dff0d8;
    border: 1px solid #3c763d;
    width: 50%;
    text-align: center;
  }

  .modal {
    display: none;
    position: fixed;
    z-index: 1;
    padding-top: 100px;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgb(0, 0, 0);
    background-color: rgba(0, 0, 0, 0.4);
  }

  .modal-content {
    background-color: #fefefe;
    margin: auto;
    padding: 10px;
    border: 1px solid #888;
    width: 40%;
  }

  .clse {
    color: #aaaaaa;
    font-size: 20px;
    text-align: right;
  }

  .clse:hover,
  .clse:focus {
    color: #000;
    text-decoration: none;
    cursor: pointer;
  }

  #myBtn {
    background: none !important;
    border: none;
    padding: 0 !important;
    color: #069;
    text-decoration: underline;
    cursor: pointer;
  }
</style>

</head>

<body>
  <div class="wraper">
    <div class="w-100  float-left px-2">
      <div class="w-100  float-left" style="padding: 10px 0; font-size:18px; border-bottom: 1px dashed #666;">
        <div class="col-lg-8 col-xl-8 col-md-6 col-12 float-left">
          <label>Chitta Book</label>
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 float-left">
          Check In Date
        </div>
        <div class="col-lg-2 col-xl-2 col-md-6 col-12 float-right">
          <?php
          $inputClass = 'textbox dateclass' . (empty($Id) ? ' date' : '');
          $inputId = !empty($Id) ? 'id="datepicker"' : '';
          $inputValue = !empty($date) ? date('d/m/Y', strtotime($date)) : '';
          ?>
          <input type="text" id="chitDatepicker" name="date" class="<?= htmlspecialchars($inputClass) ?>"
            value="<?= htmlspecialchars($inputValue) ?>" placeholder=" DD/MM/YYYY" style="width: 150px !important;" />
        </div>

      </div>
      <div id="chittabookdetails" class="w-100 px-1 float-left">
      </div>

      <script>

        $(function () {
          // AJAX also fires on manual input change (typed date)
          $("#chitDatepicker").change(function () {
            var date = $(this).val();
            if (!date) return;
            $.ajax({
              type: 'post',
              url: 'ajax_data_chitta.php',
              data: { date: date, action: 'getclosingbalance' },
              success: function (response) {
                $('#chittabookdetails').html(response);
              }
            });
          });
        });














      </script>



</body>

</html>