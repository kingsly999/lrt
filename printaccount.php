<?php
session_start();
// URL params: city, from, to, consignor
extract($_GET);   // gives $city, $from, $to, $consignor

require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

// filteruser() expects $fromdate / $todate
$cityuser = $obj->filteruser(
	$city ?? '',
	$from ?? '',
	$to ?? '',
	$consignor ?? ''
);

// Get consignor client name (when filtered by a specific consignor ID)
$consignorname = [];
if (!empty($consignor) && is_numeric($consignor)) {
	$cq = mysqli_query($conn, "SELECT client_name, client_gst, client_mobile FROM client_details WHERE id='" . intval($consignor) . "'");
	$consignorname = mysqli_fetch_assoc($cq) ?: [];
}

// Admin / profile for header
$admin = $obj->getadmin();
$headprofile = $obj->getprofile();

// Pre-load category cache (one query, no N+1)
$categoryCache = [];
$cat_all = mysqli_query($conn, "SELECT id, goods_description FROM category");
while ($cRow = mysqli_fetch_assoc($cat_all)) {
	$categoryCache[$cRow['id']] = $cRow['goods_description'];
}

// Collect all rows first so we can calculate totals
$rows = [];
$totalamount = 0;
if ($cityuser) {
	while ($row = mysqli_fetch_assoc($cityuser)) {
		$totalamount += floatval($row['total'] ?? 0);
		$rows[] = $row;
	}
}
$count = count($rows);
?>
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Print Account – ABC Transports</title>
	<link rel="stylesheet" href="css/bootstrap.min.css">
	<link rel="stylesheet" href="css/style.css">
	<style>
		@media print {
			.no-print {
				display: none;
			}
		}

		body {
			font-size: 13px;
		}

		table th,
		table td {
			padding: 4px 8px;
		}
	</style>
</head>

<body>
	<div class="wraper">

		<!-- Header -->
		<div class="col-lg-4 col-xl-4 col-md-4 col-4 text-center float-left px-2">
			<img src="<?php
                $logoFile = $admin['company_logo'] ?? '';
                echo !empty($logoFile) ? 'images/Logo/' . htmlspecialchars($logoFile) : 'images/logo.png';
            ?>" height="80" />
		</div>
		<div class="col-lg-8 col-xl-8 col-md-8 col-8 float-left p-2">
			<b style="font-size:18px;">ABC Transports</b><br />
			<?php echo htmlspecialchars($admin['company_address'] ?? ''); ?><br />
			<?php echo htmlspecialchars($admin['company_phone'] ?? ''); ?>
		</div>

		<!-- Consignor info (if filtered) -->
		<div class="w-50 float-left">
			<?php if (!empty($consignor) && is_numeric($consignor) && !empty($consignorname)): ?>
				<b><?php echo htmlspecialchars($consignorname['client_name'] ?? ''); ?></b><br />
				<?php echo htmlspecialchars($consignorname['client_gst'] ?? ''); ?><br />
				<?php echo htmlspecialchars($consignorname['client_mobile'] ?? ''); ?>
			<?php elseif (!empty($consignor)): ?>
				<b><?php echo htmlspecialchars($consignor); ?></b>
			<?php endif; ?>
		</div>
		<div style="clear:both;"></div>

		<!-- Date range bar -->
		<div style="width:90%; float:left; margin:0 5%; text-align:center; margin-top:10px;
				border-top:1px #ccc dashed; padding-top:6px;">
			City: <b><?php echo htmlspecialchars($city ?? 'All'); ?></b>&nbsp;&nbsp;
			Date: <b><?php echo htmlspecialchars($from ?? ''); ?></b>
			&nbsp;–&nbsp;
			<b><?php echo htmlspecialchars($to ?? ''); ?></b>
		</div>

		<!-- LR Table -->
		<div style="width:100%; float:left;">
			<table class="table table-striped" style="width:90% !important;" align="center">
				<tr>
					<th width="10%">LR-NO #</th>
					<th width="10%">Date</th>
					<?php if (empty($consignor) || !is_numeric($consignor)): ?>
						<th>Consignor Name</th>
					<?php endif; ?>
					<th>Consignee Name</th>
					<th>Description</th>
					<th style="text-align:center;">Box</th>
					<th width="8%" style="text-align:right;">Rate</th>
				</tr>

				<?php if (!$count): ?>
					<tr>
						<td colspan="7" align="center">No LR records found for this date range.</td>
					</tr>
				<?php else:
					foreach ($rows as $val):
						$lrdate = date("d-m-Y", strtotime($val['created_on']));
						$items = explode("~~~~", $val['desc_no_of_items']);
						$names = explode("~~~~", $val['desc_names']);
						$item = array_sum($items);

						// Names already JOINed by filteruser()
						$consignorRowName = $val['consignor_name'] ?? '';
						$consigneeRowName = $val['consignee_name'] ?? '';

						// Description from cache
						$descParts = [];
						foreach ($names as $nid) {
							$nid = trim($nid);
							$descParts[] = $categoryCache[$nid] ?? $nid;
						}
						$descStr = implode(', ', $descParts);
						?>
						<tr>
							<td><?php echo htmlspecialchars($val['code'] . ' ' . $val['stock_num']); ?></td>
							<td><?php echo htmlspecialchars($lrdate); ?></td>
							<?php if (empty($consignor) || !is_numeric($consignor)): ?>
								<td><?php echo htmlspecialchars($consignorRowName); ?></td>
							<?php endif; ?>
							<td><?php echo htmlspecialchars($consigneeRowName); ?></td>
							<td style="text-align:left;"><?php echo htmlspecialchars($descStr); ?></td>
							<td style="text-align:center;"><?php echo htmlspecialchars($item); ?></td>
							<td style="text-align:right;"><?php echo htmlspecialchars($val['total'] ?? 0); ?></td>
						</tr>
					<?php endforeach; ?>

					<!-- Totals -->
					<tr>
						<td colspan="<?php echo (!empty($consignor) && is_numeric($consignor)) ? 4 : 5; ?>"></td>
						<td align="right">Total LR:</td>
						<td align="right"><b><?php echo $count; ?></b></td>
					</tr>
					<tr>
						<td colspan="<?php echo (!empty($consignor) && is_numeric($consignor)) ? 4 : 5; ?>"></td>
						<td align="right">Total Amount:</td>
						<td align="right"><b><?php echo number_format($totalamount, 2); ?></b></td>
					</tr>
				<?php endif; ?>
			</table>
		</div>
	</div>

	<script src="js/jquery-3.3.2.min.js"></script>
	<script>
		window.onload = function () {
			window.print();
		};
	</script>
</body>

</html>