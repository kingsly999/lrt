<?php
extract($_REQUEST);
require_once "header.php";
$obj = new user();
$conn = $obj->getConnection();

if (!isset($_SESSION['admin'])) {
	header('Location:index.php');
	exit;
}

$admid = intval($_GET['admid'] ?? $_SESSION['adminid'] ?? 0);
$idd = $obj->getacc();

// --- Get admin city code ---
$codeid = mysqli_query($conn, "SELECT * FROM admin WHERE id=" . $admid);
$codee = mysqli_fetch_assoc($codeid);
$c = $codee['code'] ?? '';

// --- LR balance (paid LRs today) ---
$acc_balance = mysqli_query($conn, "SELECT SUM(amount) AS balance FROM stock
    WHERE pay_type='2' AND code='" . mysqli_real_escape_string($conn, $c) . "'
    AND created_on=CAST(NOW() AS DATE)");
$acc_bal = mysqli_fetch_assoc($acc_balance);
$balance1 = $acc_bal['balance'] ?? 0;

// --- Last carried-forward balance ---
$avai = mysqli_query($conn, "SELECT balance, date FROM balance WHERE city_id=$admid ORDER BY id DESC LIMIT 1");
$avail = mysqli_fetch_assoc($avai);
$balance2 = $avail['balance'] ?? 0;
$d = $avail['date'] ?? '';
$da = $d ? date_create($d) : null;
$balance = $balance1 + $balance2;

// --- Cash In today ---
$tran = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='1' AND date=CAST(NOW() AS DATE) AND loc_id=$admid");
$trans = mysqli_fetch_assoc($tran);
$amont = $trans['amount'] ?? 0;
$balan1 = $balance + $amont;

// --- Cash Out today ---
$tran1 = mysqli_query($conn, "SELECT SUM(amount) AS amount FROM account WHERE type='0' AND date=CAST(NOW() AS DATE) AND loc_id=$admid");
$trans1 = mysqli_fetch_assoc($tran1);
$amont1 = $trans1['amount'] ?? 0;
$balan2 = $balan1 - $amont1;

// --- Form defaults ---
$date = '';
$description = '';
$type = '';
$amount = '';
$update = false;
$Id = 0;

// --- Carry Forward ---
if (isset($_POST['carry'])) {
	$bdate = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['bdate'])));
	$ball = mysqli_real_escape_string($conn, $_POST['cbalance'] ?? $balan2);
	mysqli_query($conn, "INSERT INTO balance(city_id,date,balance) VALUES ($admid,'$bdate','$ball')");
	echo "<script>alert('Carried Forward successfully');</script>";
	echo "<script>window.location='accounts.php?admid=$admid';</script>";
	exit;
}

// --- Save new entry ---
if (isset($_POST['save'])) {
    $date        = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['date'])));
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $type        = intval($_POST['type']);
    // number_format avoids PHP float → scientific notation (e.g. 1.5E+5) that MySQL rejects
    $amount      = number_format((float)$_POST['amount'], 2, '.', '');
    try {
        mysqli_query($conn, "INSERT INTO account (date,description,type,amount,loc_id)
            VALUES ('$date','$description','$type','$amount',$admid)");
        echo "<script>alert('Inserted successfully');</script>";
        echo "<script>window.location='accounts.php?admid=$admid';</script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<script>alert('DB Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// --- Update entry ---
if (isset($_POST['update'])) {
    $Id          = intval($_POST['id']);
    $date        = date('Y-m-d', strtotime(str_replace('/', '-', $_POST['date'])));
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $type        = intval($_POST['type']);
    $amount      = number_format((float)$_POST['amount'], 2, '.', '');
    try {
        mysqli_query($conn, "UPDATE account SET date='$date',description='$description',type='$type',amount='$amount',loc_id=$admid WHERE id=$Id");
        echo "<script>alert('Updated successfully');</script>";
        echo "<script>window.location='accounts.php?admid=$admid';</script>";
        exit;
    } catch (mysqli_sql_exception $e) {
        echo "<script>alert('DB Error: " . addslashes($e->getMessage()) . "');</script>";
    }
}

// --- Delete entry ---
if (isset($_GET['del'])) {
	$Id = intval($_GET['del']);
	mysqli_query($conn, "DELETE FROM account WHERE id=$Id");
	echo "<script>alert('Deleted successfully');</script>";
	echo "<script>window.location='accounts.php?admid=$admid';</script>";
	exit;
}

// --- Edit entry ---
if (isset($_GET['edit'])) {
	$Id = intval($_GET['edit']);
	$update = true;
	$record = mysqli_query($conn, "SELECT * FROM account WHERE id=$Id AND loc_id=$admid");
	if (mysqli_num_rows($record) == 1) {
		$n = mysqli_fetch_assoc($record);
		$date = $n['date'];
		$description = $n['description'];
		$type = $n['type'];
		$Id = $n['id'];
		$amount = $n['amount'];
		$admid = $n['loc_id'];
	}
}

$fetch = mysqli_query($conn, "SELECT * FROM balance WHERE city_id=$admid");
$bb = mysqli_fetch_assoc($fetch);
?>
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
		background-color: rgba(0, 0, 0, 0.4);
	}

	.modal-content {
		background-color: #fefefe;
		margin: auto;
		padding: 20px;
		border: 1px solid #888;
		width: 40%;
		text-align: center;
		overflow: auto;
		height: 90%;
	}

	.clse {
		color: #aaa;
		font-size: 28px;
		font-weight: bold;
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

<div class="wraper">
	<div class="w-100 float-left px-2">

		<!-- City selector -->
		<div class="w-100 float-left" style="padding:10px 0; font-size:18px; border-bottom:1px dashed #666;">
			<form method="get" action="accounts.php">
				<div>
					Your in City:
					<select name="admid" id="admid" style="border:1px solid black; width:10%; background-color:#F0F0F0;"
						required>
						<?php while ($val = mysqli_fetch_assoc($idd)): ?>
							<option value="<?php echo intval($val['id']); ?>" <?php echo ($val['id'] == $admid) ? 'selected' : ''; ?>>
								<?php echo htmlspecialchars($val['city']); ?>
							</option>
						<?php endwhile; ?>
					</select>
					<input type="submit" class="button" name="search" value="Search"
						style="padding:5px 20px !important; margin-left:3%">
				</div>
			</form>
		</div>

		<!-- Balance summary -->
		<form method="post" style="padding-top:20px">
			<div style="width:20%; float:left;">
				Available Balance: <b><?php echo htmlspecialchars($balance); ?></b>
			</div>
			<div style="width:20%; float:left; text-align:center;">
				Expenses: <b><?php echo $amont1 ?: 0; ?></b>
			</div>
			<div style="width:20%; float:left; text-align:center;">
				Cash In: <b><?php echo $amont ?: 0; ?></b>
			</div>
			<div style="width:20%; float:left; text-align:center;">
				Current Balance:
				<b><input type="text" name="cbalance" value="<?php echo htmlspecialchars($balan2 ?: 0); ?>"
						style="border:0px; font-weight:bold; width:100px;"></b>
				<input type="hidden" name="bdate"
					value="<?php echo $bb['date'] ? htmlspecialchars(date('d/m/Y', strtotime($bb['date']))) : ''; ?>">
			</div>
			<div style="width:20%; float:left; text-align:center;">
				<input type="submit" name="carry" class="button" value="Carry Forward"
					style="padding:5px 20px !important;">
			</div>
		</form>

		<div style="width:20%; float:left;">
			<button id="myBtn">View Details</button>
		</div>
	</div>

	<!-- LR Details Modal -->
	<div id="mymodal" class="modal">
		<div class="modal-content">
			<span class="clse" style="float:right !important;">&times;</span>
			<table width="90%" align="center">
				<tr>
					<td width="50%">
						Closing Balance (<?php echo ($da ? date_format($da, 'd-m-Y') : '--'); ?>)
					</td>
					<td align="right"><b><?php echo htmlspecialchars($balance2 ?: 0); ?></b></td>
				</tr>
				<?php
				$st = mysqli_query($conn, "SELECT amount, stock_num FROM stock
                WHERE pay_type='2' AND code='" . mysqli_real_escape_string($conn, $c) . "'
                AND created_on=CAST(NOW() AS DATE)");
				$count = mysqli_num_rows($st);
				if (!$count): ?>
					<tr>
						<td colspan="2" style="border-top:1px dotted #666;">No LR Paid today!</td>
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
	</div>

	<script>
		var modal = document.getElementById("mymodal");
		var btn = document.getElementById("myBtn");
		var span = document.getElementsByClassName("clse")[0];
		btn.onclick = function () { modal.style.display = "block"; };
		span.onclick = function () { modal.style.display = "none"; };
		window.onclick = function (event) { if (event.target == modal) modal.style.display = "none"; };
	</script>

	<!-- Add / Edit Entry Form -->
	<form method="post">
		<input type="hidden" name="id" value="<?php echo intval($Id); ?>">
		<div class="col-lg-2 col-xl-2 col-md-6 col-sm-12 p-2 float-left">
			Date<br />
			<input type="date" name="date" id="entry_date" class="textbox" max="<?php echo date('Y-m-d'); ?>"
				value="<?php echo $date ? htmlspecialchars(date('Y-m-d', strtotime($date))) : date('Y-m-d'); ?>"
				style="width:150px !important;" required />
		</div>
		<div class="col-lg-4 col-xl-4 col-md-4 col-sm-12 p-2 float-left">
			Description<br />
			<input type="text" name="description" id="description" value="<?php echo htmlspecialchars($description); ?>"
				class="textbox" style="width:90%;" required />
		</div>
		<div class="col-lg-2 col-xl-2 col-md-6 col-sm-12 p-2 float-left">
			Type<br />
			<input type="radio" id="cash_in" name="type" value="1" <?php echo ($type == 1) ? 'checked' : ''; ?>>
			<label for="cash_in">&nbsp;Cash In</label>&nbsp;&nbsp;&nbsp;&nbsp;
			<input type="radio" id="cash_out" name="type" value="0" <?php echo ($type == 0) ? 'checked' : ''; ?>>
			<label for="cash_out">&nbsp;Cash Out</label>
		</div>
		<div class="col-lg-2 col-xl-2 col-md-6 col-sm-12 p-2 float-left">
			Amount<br />
			<input type="text" id="amount" name="amount" value="<?php echo htmlspecialchars($amount); ?>"
				class="textbox" style="width:80%;" required />
		</div>
		<div class="col-lg-2 col-xl-2 col-md-6 col-sm-12 text-center float-left"><br>
			<?php if ($update): ?>
				<button class="button" type="submit" name="update">Update</button>
			<?php else: ?>
				<button class="button" type="submit" name="save">Add Entry</button>
			<?php endif; ?>
		</div>
	</form>

	<!-- Transactions Table -->
	<div class="w-100 px-1 float-left">
		<table class="table table-striped">
			<thead>
				<tr>
					<th>Date</th>
					<th>Description</th>
					<th>Type</th>
					<th>Amount</th>
					<th width="9%" colspan="2">Action</th>
				</tr>
			</thead>
			<?php
			$result = mysqli_query($conn, "SELECT * FROM account WHERE date=CAST(NOW() AS DATE) AND loc_id=$admid");
			$count = mysqli_num_rows($result);
			if (!$count): ?>
				<tr>
					<td align="center" colspan="5">No Transaction added today!</td>
				</tr>
			<?php else:
				while ($row = mysqli_fetch_assoc($result)):
					$cdate = date('d-m-Y', strtotime($row['date']));
					?>
					<tr>
						<td><?php echo htmlspecialchars($cdate); ?></td>
						<td><?php echo htmlspecialchars($row['description']); ?></td>
						<td><?php echo ($row['type'] == 1) ? 'Cash In' : 'Cash Out'; ?></td>
						<td><?php echo htmlspecialchars($row['amount']); ?></td>
						<td>
							<a href="accounts.php?admid=<?php echo $admid; ?>&edit=<?php echo $row['id']; ?>">
								<img src="images/edit.png" width="20px">
							</a>&nbsp;&nbsp;
							<a href="accounts.php?admid=<?php echo $admid; ?>&del=<?php echo $row['id']; ?>"
								onclick="return confirm('Are you sure to delete?')">
								<img src="images/delete.png" width="25px">
							</a>
						</td>
					</tr>
				<?php endwhile;
			endif; ?>
		</table>
	</div>

</div>
</body>

</html>