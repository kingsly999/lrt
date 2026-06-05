<?php session_start();
ob_start();
ob_flush();
error_reporting(1);
$code = $_SESSION['admincode'];

?>
<html>

<head>
	<title>Print Stock </title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<script src="js/jquery-3.3.2.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/jquery-ui.min.js"></script>
	<script src="js/myscript.js"></script>
	<link rel="stylesheet" href="css/style.css">
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/jquery-ui.min.css">
</head>
<style>
	/* table { border: none; border-collapse: collapse; }
table td,th { border-left: 1px solid #000; }
table td:first-child { border-left: none; }
table th{ border:1px solid #000; }*/
</style>

<?php
require_once "Database/clsuser.php";
extract($_REQUEST);
$obj = new user();
$conn = $obj->getConnection();
if (empty($code)) {
	$code = $_SESSION['admincode'];
}
if (!empty($searchlrno)) {
	$lrno = $searchlrno;
}
if (isset($lrno)) {
	$result = $obj->getstockdetailsbylrno($lrno, $code);
	$stock = mysqli_fetch_assoc($result);

	$noofitems = explode("~~~~", $stock['desc_no_of_items']);

	if (strpos($stock['desc_names'], '~~~~') !== false) {
		$descnames = explode("~~~~", $stock['desc_names']);
	} else {
		$descnames = [];
		$descnames[] = $stock['desc_names'];
	}

	$ratearray = explode("~~~~", $stock['rate']);
	$additional_charges = $stock['additional_charges'];
	$headprofile = $obj->getprofile();

	switch ($stock['pay_type']) {
		case 1:
			$pay = 'To Pay';
			break;
		case 2:
			$pay = 'Paid';
			break;
		case 3:
			$pay = 'Account';
			break;
		default:
			$pay = '';
	}
}
?>

<body>

	<div class="w-100 float-left" style="background-color: #fff; height:105px; padding-top: 10px;">
		<div class="col-lg-4 text-center float-left px-2" style="width: 30%;">
			<img src="images/LRT-Logistics-Logo.png" width="180" class="img-fluid" />
		</div>
		<div class="col-lg-8 text-center float-left p-2" style="width: 70%; line-height: 1.2;">
			<b style="font-size:16px;"><?= htmlspecialchars($headprofile['company_name'] ?? '') ?></b><br/>
			<span style="font-size:12px;"><?= htmlspecialchars($headprofile['company_address'] ?? '') ?></span><br/>
			<span style="font-size:12px;">Phone: <?= htmlspecialchars($headprofile['company_phone'] ?? '') ?></span>
		</div>
	</div>
	<div class="float-left w-100" style="width:100%">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td></td>
				<td></td>
				<td align=center valign=top height=30px width=220>
					<b><?= date('d-m-Y', strtotime($stock['created_on'])) ?></b></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%;  padding-top: 35px">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td width="49%"
					style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;"
					valign="top">
					<b style="font-size:16px;"><?= htmlspecialchars($stock['consignorname'] ?? '') ?></b><br>
					<b>
						<?php
						$consignorcity = mysqli_fetch_assoc($obj->selectcity($stock['consignorcity']));
						echo htmlspecialchars($consignorcity['city'] ?? '');
						?>
					</b>- <i><?= htmlspecialchars($stock['consignormob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consignorgst'] ?? '') ?>
				</td>

				<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
					<b style="font-size:18px;"><?= htmlspecialchars($stock['consigneename'] ?? '') ?></b><br>
					<b><?php $consigneecity = mysqli_fetch_assoc($obj->selectcity($stock['consigneecity']));
					echo htmlspecialchars($consigneecity['city'] ?? ''); ?></b> -
					<i><?= htmlspecialchars($stock['consigneemob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consigneegst'] ?? '') ?>
				</td>

				<td align=center style="padding-top:25px;"><img alt="testing"
						src="barcode.php?text=<?= $stock['stock_num'] ?>" width="80%" /><br><b><?= $code; ?>
						<?= $stock['stock_num'] ?></b>
	</div>
	</td>
	</tr>
	</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<?php $ratetotal = 0;
			for ($i = 0; $i < count($descnames); $i++) {
				$rateval   = $noofitems[$i] * $ratearray[$i];
				$ratetotal = $ratetotal + $rateval; ?>
				<tr>
					<td width="11%" style="font-weight:bold;text-align:center;"><?= $noofitems[$i] ?></td>
					<td width="55%"><b>
						<?php
						$categoryarray = [];
						$descarray     = [];

						$rowconsignee = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignee_id']) . "'");
						$rsconsignee  = mysqli_fetch_assoc($rowconsignee);
						$caconsignee  = $rsconsignee['category'] ?? '';
						$resconsignee = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $caconsignee) . "'");
						while ($resultconsignee = mysqli_fetch_array($resconsignee)) {
							$categoryarray[] = $resultconsignee['id'];
							$descarray[]     = $resultconsignee['goods_description'];
						}

						$row1 = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignor_id']) . "'");
						$rs   = mysqli_fetch_assoc($row1);
						$ca   = $rs['category'] ?? '';
						$res  = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $ca) . "'");
						while ($row = mysqli_fetch_array($res)) {
							$categoryarray[] = $row['id'];
							$descarray[]     = $row['goods_description'];
						}

						$otherscategory = mysqli_query($conn, "SELECT * from category where category='Others'");
						while ($othersrow = mysqli_fetch_array($otherscategory)) {
							$categoryarray[] = $othersrow['id'];
							$descarray[]     = $othersrow['goods_description'];
						}

						$description = '';
						$k = 0;
						foreach ($categoryarray as $singlecategory) {
							if ($descnames[$i] == $singlecategory) {
								$description = $descarray[$k];
							}
							$k++;
						}
						echo htmlspecialchars($description) . "<br>";
						?>
					</b></td>
					<td WIDTH="15%" align=right><?php echo $ratearray[$i] . "<br>"; ?></td><?php } ?>
				<td width="10%" style="text-align:right;"><b>
					<?php echo $ratetotal; ?> &nbsp;
				</b></td><td width="9%"></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top:10px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<tr>
				<td></td>
				<td colspan=2></td>
				<td width=15%><b>Additional charge</b></td>
				<td style="text-align:right;" width=10%><b><?php echo $additional_charges; ?> &nbsp;</b></td>
				<td width=9%></td>
			</tr>
			<tr>

				<td width="11%" style="text-align:center;">
					<div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;">
						<b><?php echo array_sum($noofitems); ?></b></div>
				</td>
				<td width="24%">
					<b><?php if ($stock['private_mark'] != '') {
						echo htmlspecialchars($stock['private_mark']);
					} ?></b>
				</td>
				<td width="31%"> &rArr;
					<b><?php if ($stock['delivery_type'] == 1) {
						echo "Office Delivery";
					} else {
						echo "Door Delivery";
					} ?></b>
					&nbsp;&nbsp;&nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">
						&rArr;
						<?php if ($stock['pay_type'] == 1) {
							echo "To Pay";
						}
						if ($stock['pay_type'] == 3) {
							echo "Account";
						}
						if ($stock['pay_type'] == 2) {
							echo "Paid";
						} ?>
						&nbsp; </b></td>
				<td width="15%"><b><?php if ($stock['weight'] != 0) {
					echo round($stock['weight'], 3);
				} ?></b></td>
				<td width="10%" style="padding-left:20px;" align=right><b><?php if ($stock['pay_type'] != 3) {
					echo $stock['total'];
				} ?> &nbsp;</b></td>
				<td width="9%"></td>
			</tr>
		</table>
	</div>
	</div>


	<div class="w-100 float-left" style="background-color: #fff; height:105px; padding-top: 10px;">
		<div class="col-lg-4 text-center float-left px-2" style="width: 30%;">
			<img src="images/LRT-Logistics-Logo.png" width="180" class="img-fluid" />
		</div>
		<div class="col-lg-8 text-center float-left p-2" style="width: 70%; line-height: 1.2;">
			<b style="font-size:16px;"><?= htmlspecialchars($headprofile['company_name'] ?? '') ?></b><br/>
			<span style="font-size:12px;"><?= htmlspecialchars($headprofile['company_address'] ?? '') ?></span><br/>
			<span style="font-size:12px;">Phone: <?= htmlspecialchars($headprofile['company_phone'] ?? '') ?></span>
		</div>
	</div>
	<div class="float-left w-100" style="width:100%">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td></td>
				<td></td>
				<td align=center valign=top height=30px width=220>
					<b><?= date('d-m-Y', strtotime($stock['created_on'])) ?></b></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%;  padding-top: 35px">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td width="49%"
					style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;"
					valign="top">
					<b style="font-size:16px;"><?= htmlspecialchars($stock['consignorname'] ?? '') ?></b><br>
					<b>
						<?php
						$consignorcity = mysqli_fetch_assoc($obj->selectcity($stock['consignorcity']));
						echo htmlspecialchars($consignorcity['city'] ?? '');
						?>
					</b>- <i><?= htmlspecialchars($stock['consignormob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consignorgst'] ?? '') ?>
				</td>

				<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
					<b style="font-size:18px;"><?= htmlspecialchars($stock['consigneename'] ?? '') ?></b><br>
					<b><?php $consigneecity = mysqli_fetch_assoc($obj->selectcity($stock['consigneecity']));
					echo htmlspecialchars($consigneecity['city'] ?? ''); ?></b> -
					<i><?= htmlspecialchars($stock['consigneemob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consigneegst'] ?? '') ?>
				</td>

				<td align=center style="padding-top:25px;"><img alt="testing"
						src="barcode.php?text=<?= $stock['stock_num'] ?>" width="80%" /><br><b><?= $code; ?>
						<?= $stock['stock_num'] ?></b>
	</div>
	</td>
	</tr>
	</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<?php $ratetotal = 0;
			for ($i = 0; $i < count($descnames); $i++) {
				$rateval = $noofitems[$i] * $ratearray[$i];
				$ratetotal = $ratetotal + $rateval; ?>
				<tr>
					<td width="11%" style="font-weight:bold;text-align:center;"><?= $noofitems[$i] ?></td>
					<td width="55%"><b>
							<?php
							$categoryarray = [];
							$descarray = [];

							$rowconsignee = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignee_id']) . "'");
							$rsconsignee = mysqli_fetch_assoc($rowconsignee);
							$caconsignee = $rsconsignee['category'] ?? '';
							$resconsignee = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $caconsignee) . "'");
							while ($resultconsignee = mysqli_fetch_array($resconsignee)) {
								$categoryarray[] = $resultconsignee['id'];
								$descarray[] = $resultconsignee['goods_description'];
							}

							$row1 = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignor_id']) . "'");
							$rs = mysqli_fetch_assoc($row1);
							$ca = $rs['category'] ?? '';
							$res = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $ca) . "'");
							while ($row = mysqli_fetch_array($res)) {
								$categoryarray[] = $row['id'];
								$descarray[] = $row['goods_description'];
							}

							$otherscategory = mysqli_query($conn, "SELECT * from category where category='Others'");
							while ($othersrow = mysqli_fetch_array($otherscategory)) {
								$categoryarray[] = $othersrow['id'];
								$descarray[] = $othersrow['goods_description'];
							}

							$description = '';
							$k = 0;
							foreach ($categoryarray as $singlecategory) {
								if ($descnames[$i] == $singlecategory) {
									$description = $descarray[$k];
								}
								$k++;
							}
							echo htmlspecialchars($description) . "<br>";
							?>
						</b></td>
					<td WIDTH="15%" align=right><?php echo $ratearray[$i] . "<br>"; ?></td><?php } ?>
				<td width="10%" style="text-align:right;"><b><?php echo $ratetotal; ?> &nbsp;</b></td>
				<td width="9%"></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top:10px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<tr>
				<td></td>
				<td colspan=2></td>
				<td width=15%><b>Additional charge</b></td>
				<td style="text-align:right;" width=10%><b><?php echo $additional_charges; ?> &nbsp;</b></td>
				<td width=9%></td>
			</tr>
			<tr>

				<td width="11%" style="text-align:center;">
					<div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;">
						<b><?php echo array_sum($noofitems); ?></b></div>
				</td>
				<td width="24%">
					<b><?php if ($stock['private_mark'] != '') {
						echo htmlspecialchars($stock['private_mark']);
					} ?></b>
				</td>
				<td width="31%"> &rArr;
					<b><?php if ($stock['delivery_type'] == 1) {
						echo "Office Delivery";
					} else {
						echo "Door Delivery";
					} ?></b>
					&nbsp;&nbsp;&nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">
						&rArr;
						<?php if ($stock['pay_type'] == 1) {
							echo "To Pay";
						}
						if ($stock['pay_type'] == 3) {
							echo "Account";
						}
						if ($stock['pay_type'] == 2) {
							echo "Paid";
						} ?>
						&nbsp; </b></td>
				<td width="15%"><b><?php if ($stock['weight'] != 0) {
					echo round($stock['weight'], 3);
				} ?></b></td>
				<td width="10%" style="padding-left:20px;" align=right><b><?php if ($stock['pay_type'] != 3) {
					echo $stock['total'];
				} ?> &nbsp;</b></td>
				<td width="9%"></td>
			</tr>
		</table>
	</div>
	</div>


	<div class="w-100 float-left" style="background-color: #fff; height:105px; padding-top: 10px;">
		<div class="col-lg-4 text-center float-left px-2" style="width: 30%;">
			<img src="images/LRT-Logistics-Logo.png" width="180" class="img-fluid" />
		</div>
		<div class="col-lg-8 text-center float-left p-2" style="width: 70%; line-height: 1.2;">
			<b style="font-size:16px;"><?= htmlspecialchars($headprofile['company_name'] ?? '') ?></b><br/>
			<span style="font-size:12px;"><?= htmlspecialchars($headprofile['company_address'] ?? '') ?></span><br/>
			<span style="font-size:12px;">Phone: <?= htmlspecialchars($headprofile['company_phone'] ?? '') ?></span>
		</div>
	</div>
	<div class="float-left w-100" style="width:100%">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td></td>
				<td></td>
				<td align=center valign=top height=30px width=220>
					<b><?= date('d-m-Y', strtotime($stock['created_on'])) ?></b></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%;  padding-top: 35px">
		<table width="100%" align="center" cellpadding="3">
			<tr>
				<td width="49%"
					style="padding-left: 145px; line-height:30px; font-size:16px; height: 105px; text-transform: uppercase;"
					valign="top">
					<b style="font-size:16px;"><?= htmlspecialchars($stock['consignorname'] ?? '') ?></b><br>
					<b>
						<?php
						$consignorcity = mysqli_fetch_assoc($obj->selectcity($stock['consignorcity']));
						echo htmlspecialchars($consignorcity['city'] ?? '');
						?>
					</b>- <i><?= htmlspecialchars($stock['consignormob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consignorgst'] ?? '') ?>
				</td>

				<td width="31%" style="padding-left:3%; line-height:32px; font-size:16px; height: 115px;" valign="top">
					<b style="font-size:18px;"><?= htmlspecialchars($stock['consigneename'] ?? '') ?></b><br>
					<b><?php $consigneecity = mysqli_fetch_assoc($obj->selectcity($stock['consigneecity']));
					echo htmlspecialchars($consigneecity['city'] ?? ''); ?></b> -
					<i><?= htmlspecialchars($stock['consigneemob'] ?? '') ?></i><br>
					<b>GSTIN:</b> <?= htmlspecialchars($stock['consigneegst'] ?? '') ?>
				</td>

				<td align=center style="padding-top:25px;"><img alt="testing"
						src="barcode.php?text=<?= $stock['stock_num'] ?>" width="80%" /><br><b><?= $code; ?>
						<?= $stock['stock_num'] ?></b>
	</div>
	</td>
	</tr>
	</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top: 25px; height: 105px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<?php $ratetotal = 0;
			for ($i = 0; $i < count($descnames); $i++) {
				$rateval = $noofitems[$i] * $ratearray[$i];
				$ratetotal = $ratetotal + $rateval; ?>
				<tr>
					<td width="11%" style="font-weight:bold;text-align:center;"><?= $noofitems[$i] ?></td>
					<td width="55%"><b>
							<?php
							$categoryarray = [];
							$descarray = [];

							$rowconsignee = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignee_id']) . "'");
							$rsconsignee = mysqli_fetch_assoc($rowconsignee);
							$caconsignee = $rsconsignee['category'] ?? '';
							$resconsignee = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $caconsignee) . "'");
							while ($resultconsignee = mysqli_fetch_array($resconsignee)) {
								$categoryarray[] = $resultconsignee['id'];
								$descarray[] = $resultconsignee['goods_description'];
							}

							$row1 = mysqli_query($conn, "SELECT * from client_details where id='" . intval($stock['consignor_id']) . "'");
							$rs = mysqli_fetch_assoc($row1);
							$ca = $rs['category'] ?? '';
							$res = mysqli_query($conn, "SELECT * from category where category='" . mysqli_real_escape_string($conn, $ca) . "'");
							while ($row = mysqli_fetch_array($res)) {
								$categoryarray[] = $row['id'];
								$descarray[] = $row['goods_description'];
							}

							$otherscategory = mysqli_query($conn, "SELECT * from category where category='Others'");
							while ($othersrow = mysqli_fetch_array($otherscategory)) {
								$categoryarray[] = $othersrow['id'];
								$descarray[] = $othersrow['goods_description'];
							}

							$description = '';
							$k = 0;
							foreach ($categoryarray as $singlecategory) {
								if ($descnames[$i] == $singlecategory) {
									$description = $descarray[$k];
								}
								$k++;
							}
							echo htmlspecialchars($description) . "<br>";
							?>
						</b></td>
					<td WIDTH="15%" align=right><?php echo $ratearray[$i] . "<br>"; ?></td><?php } ?>
				<td width="10%" style="text-align:right;"><b><?php echo $ratetotal; ?> &nbsp;</b></td>
				<td width="9%"></td>
			</tr>
		</table>
	</div>
	<div class="float-left w-100" style="width:100%; margin-top:10px;">
		<table border="0" width="100%" align="center" cellpadding="5">
			<tr>
				<td></td>
				<td colspan=2></td>
				<td width=15%><b>Additional charge</b></td>
				<td style="text-align:right;" width=10%><b><?php echo $additional_charges; ?> &nbsp;</b></td>
				<td width=9%></td>
			</tr>
			<tr>

				<td width="11%" style="text-align:center;">
					<div style="width:80%; margin: 0 10%; border-top:2px #333 solid;text-align:center;">
						<b><?php echo array_sum($noofitems); ?></b></div>
				</td>
				<td width="24%">
					<b><?php if ($stock['private_mark'] != '') {
						echo htmlspecialchars($stock['private_mark']);
					} ?></b>
				</td>
				<td width="31%"> &rArr;
					<b><?php if ($stock['delivery_type'] == 1) {
						echo "Office Delivery";
					} else {
						echo "Door Delivery";
					} ?></b>
					&nbsp;&nbsp;&nbsp; <b style="font-size:20px; text-decoration-line: overline underline;">
						&rArr;
						<?php if ($stock['pay_type'] == 1) {
							echo "To Pay";
						}
						if ($stock['pay_type'] == 3) {
							echo "Account";
						}
						if ($stock['pay_type'] == 2) {
							echo "Paid";
						} ?>
						&nbsp; </b></td>
				<td width="15%"><b><?php if ($stock['weight'] != 0) {
					echo round($stock['weight'], 3);
				} ?></b></td>
				<td width="10%" style="padding-left:20px;" align=right><b><?php if ($stock['pay_type'] != 3) {
					echo $stock['total'];
				} ?> &nbsp;</b></td>
				<td width="9%"></td>
			</tr>
		</table>
	</div>
	</div>


</body>

</html>
<script>
	$(document).ready(function () {
		window.print();
		// window.close()
		window.onafterprint = function () {
			window.close();
		}


	});
</script>