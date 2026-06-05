<?php
extract($_REQUEST);
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

$city = intval($_GET['city'] ?? 0);
$date = $_GET['date'] ?? date('Y-m-d');

// Validate date format
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
  $date = date('Y-m-d');
}
$dat = date_create($date);

// --- Admin city info ---
$codeid = mysqli_query($conn, "SELECT * FROM admin WHERE id=$city");
$codee = mysqli_fetch_assoc($codeid);
$place = htmlspecialchars($codee['city'] ?? '');
$co = $codee['code'] ?? '';

// --- LR balance (paid LRs on this date) ---
$acc_balance = mysqli_query($conn, "SELECT SUM(amount) AS balance FROM stock
    WHERE pay_type='2' AND code='" . mysqli_real_escape_string($conn, $co) . "'
    AND created_on='$date'");
$acc_bal = mysqli_fetch_assoc($acc_balance);
$balance1 = $acc_bal['balance'] ?? 0;

// --- Last carried-forward balance before this date ---
$avai = mysqli_query($conn, "SELECT * FROM balance WHERE city_id=$city AND date<'$date' ORDER BY id DESC LIMIT 1");
$avail = mysqli_fetch_assoc($avai);
$balance2 = $avail['balance'] ?? 0;
$d = $avail['date'] ?? '';
$da = $d ? date_create($d) : null;
$balance = $balance1 + $balance2;

// --- Cash In ---
$amont = 0;
$balan1 = $balance;
$tran = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='1' AND date='$date' AND loc_id=$city");
$trans = mysqli_fetch_assoc($tran);
if ($trans && $trans['amount'] !== null) {
  $amont = $trans['amount'];
  $balan1 = $balance + $amont;
}

// --- Cash Out ---
$amont1 = 0;
$balan2 = $balan1;
$tran1 = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='0' AND date='$date' AND loc_id=$city");
$trans1 = mysqli_fetch_assoc($tran1);
if ($trans1 && $trans1['amount'] !== null) {
  $amont1 = $trans1['amount'];
  $balan2 = $balan1 - $amont1;
}

// --- LR detail rows ---
$st = mysqli_query($conn, "SELECT amount, stock_num FROM stock
    WHERE pay_type='2' AND code='" . mysqli_real_escape_string($conn, $co) . "'
    AND created_on='$date'");
?>
<!DOCTYPE html>
<html>

<head>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta charset="utf-8">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery-ui.min.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <style>
    .split1 {
      height: auto;
      width: 45%;
      float: left;
      overflow-x: hidden;
    }

    .split2 {
      height: auto;
      width: 55%;
      float: left;
      overflow-x: hidden;
    }

    @media print {
      body {
        margin: 0;
      }
    }
  </style>
</head>
<script>
  window.onload = function () { window.print(); }
</script>

<body>
  <div style="width:90%; margin:10px 5%; float:left;">

    <!-- Header -->
    <div style="width:100%; float:left; font-size:18px; padding-bottom:10px;">
      Shreenivasa Lorry Service <i>- Daily Cash Statement</i>
      <span style="float:right;">
        <b>City:</b> <?php echo $place; ?> &nbsp;
        <b>Date:</b> <?php echo $dat ? date_format($dat, 'd-m-Y') : htmlspecialchars($date); ?>
      </span>
    </div>

    <!-- Summary bar -->
    <div
      style="width:100%; float:left; padding:10px; font-size:18px; border-top:1px dashed #666; border-bottom:1px solid #666;">
      <div style="width:25%; float:left;">
        Total Balance: <b><?php echo htmlspecialchars($balance); ?></b>
      </div>
      <div style="width:25%; float:left; text-align:center;">
        Expenses: <b><?php echo htmlspecialchars($amont1 ?: 0); ?></b>
      </div>
      <div style="width:25%; float:left; text-align:center;">
        Cash In: <b><?php echo htmlspecialchars($amont ?: 0); ?></b>
      </div>
      <div style="width:25%; float:left; text-align:center;">
        Carry Forwarded: <b><?php echo htmlspecialchars($balan2 ?: 0); ?></b>
      </div>
    </div>

    <!-- Left: LR details -->
    <div class="split1 left">
      <table class="table-condensed" width="90%" align="center">
        <tr>
          <td width="70%">
            Closing Balance as on
            <b><?php echo ($da && $d) ? date_format($da, 'd-m-Y') : '--'; ?></b>
          </td>
          <td align="right"><b><?php echo htmlspecialchars($balance2 ?: 0); ?></b></td>
        </tr>
        <?php
        $count = mysqli_num_rows($st);
        if (!$count): ?>
          <tr>
            <td colspan="2" style="border-top:1px dotted #666;">No LR Paid on this date!</td>
          </tr>
        <?php else:
          while ($stock = mysqli_fetch_assoc($st)): ?>
            <tr>
              <td style="border-top:1px dashed #666;">
                LR # <?php echo htmlspecialchars($stock['stock_num']); ?>
              </td>
              <td align="right" style="border-top:1px dashed #666;">
                <?php echo htmlspecialchars($stock['amount']); ?>
              </td>
            </tr>
          <?php endwhile;
        endif; ?>
        <tr>
          <td align="right" colspan="2" style="border-top:1px solid #666;">
            LR Balance: <b><?php echo htmlspecialchars($balance1 ?: 0); ?></b>
          </td>
        </tr>
      </table>
    </div>

    <!-- Right: Account transactions -->
    <div class="split2 right">
      <table width="100%" class="table table-striped table-hover" align="center">
        <thead>
          <tr>
            <td><b>Description</b></td>
            <td width="120"><b>Type</b></td>
            <td align="right" width="100"><b>Amount</b></td>
          </tr>
        </thead>
        <?php
        $res = mysqli_query($conn, "SELECT * FROM account WHERE date='$date' AND loc_id=$city");
        $count = mysqli_num_rows($res);
        if (!$count): ?>
          <tr>
            <td align="center" colspan="3">No Transaction added on this date!</td>
          </tr>
        <?php else:
          while ($row1 = mysqli_fetch_assoc($res)): ?>
            <tr>
              <td><?php echo htmlspecialchars($row1['description']); ?></td>
              <td><?php echo ($row1['type'] == 1) ? 'Cash In' : 'Cash Out'; ?></td>
              <td align="right"><?php echo htmlspecialchars($row1['amount']); ?></td>
            </tr>
          <?php endwhile;
        endif; ?>
      </table>
    </div>

  </div>
</body>

</html>