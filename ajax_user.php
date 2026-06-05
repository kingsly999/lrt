<?php
error_reporting(1);
session_start();

require_once "Database/clsuser.php";
$obj = new user();

// Explicitly pull all variables needed by the various actions from $_REQUEST
$action = $_REQUEST['action'] ?? '';
$id = $_REQUEST['id'] ?? '';
$consignoruser = $_REQUEST['consignoruser'] ?? '';
$consigneeuser = $_REQUEST['consigneeuser'] ?? '';
$clienttype = $_REQUEST['clienttype'] ?? '';
$clientid = $_REQUEST['clientid'] ?? '';

$conn = $obj->getConnection();

// ----------- CONSIGNOR USER ----------------
if ($action == 'consignor_user') {

	$user = $obj->searchuser($id);
	while ($val = mysqli_fetch_assoc($user)) { ?>
		<div>
			<!--<b><span><?= $val['client_name'] ?></span></b><br/>-->
			<span><?php $cit = $val['client_city'];
			$res = mysqli_query($conn, "SELECT * from city_details where id='$cit'");
			$row = mysqli_fetch_array($res);
			echo $row['city']; ?> - <?= $val['client_mobile'] ?></span><br />
			<span><b>GSTIN :</b> <?= htmlspecialchars($val['client_gst']) ?></span>
		</div>
	<?php }
}

// ----------- CONSIGNEE USER ----------------
if ($action == 'consignee_user') {

	$user = $obj->searchuser($id);
	while ($val = mysqli_fetch_assoc($user)) { ?>
		<div>
			<!--<b><span><?= $val['client_name'] ?></span></b><br/>-->
			<span><?php $cit = $val['client_city'];
			$res = mysqli_query($conn, "SELECT * FROM city_details where id='$cit'");
			$row = mysqli_fetch_array($res);
			echo $row['city']; ?> - <?= $val['client_mobile'] ?></span><br />
			<span><b>GSTIN :</b> <?= htmlspecialchars($val['client_gst']) ?></span>
		</div>
	<?php }
}

if ($action == 'catsearch') {

	// 1) CONSIGNOR CATEGORY FETCH
	$row = mysqli_query($conn, "SELECT * from client_details where id='$consignoruser'");
	$rs = mysqli_fetch_assoc($row);
	$ca = $rs['category'];
	$res = mysqli_query($conn, "SELECT * FROM category WHERE category='$ca'");
	$json = array();
	while ($re = mysqli_fetch_assoc($res)) {
		$json[] = $re['id'] . "~~~" . $re['goods_description'];
	}

	// 2) CONSIGNEE CATEGORY FETCH
	$row = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consigneeuser'");
	$rs = mysqli_fetch_assoc($row);
	$ca = $rs['category'];
	$consigneecategory = $ca;
	$client_city = $rs['client_city'];

	$res = mysqli_query($conn, "SELECT * FROM category WHERE category='$ca'");
	//$json=array();
	while ($re = mysqli_fetch_assoc($res)) {
		$json[] = $re['id'] . "~~~" . $re['goods_description'];
	}

	// 3) CHECK CONSIGNEE CATEGORY RATES
	$categoryrates = explode(",", $rs['category_rate']);
	$flag = false;
	foreach ($categoryrates as $categoryrate) {
		$splitrate = explode("~", $categoryrate);
		if ($splitrate[1] != 0) {
			$flag = true;
		}
	}

	// 4) IF CONSIGNEE RATES NOT FOUND → CHECK CONSIGNOR RATES
	$consigneeflag = false;
	if ($flag == false) {

		$row = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignoruser'");
		$rs = mysqli_fetch_assoc($row);
		$ca = $rs['category'];
		$res = mysqli_query($conn, "SELECT * FROM category WHERE category='$ca'");
		$json = array();
		while ($re = mysqli_fetch_assoc($res)) {
			$json[] = $re['id'] . "~~~" . $re['goods_description'];
		}

		$categoryrates = explode(",", $rs['category_rate']);
		foreach ($categoryrates as $categoryrate) {
			$splitrate = explode("~", $categoryrate);
			if ($splitrate[1] != 0) {
				$consigneeflag = true;
			}
		}
	}

	// 5) CITY-BASED CATEGORY RATES
	if ($consigneeflag == false) {

		if ($consigneecategory == "SS Goods") {
			$citydetails = mysqli_query($conn, "SELECT ss_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Hardware") {
			$citydetails = mysqli_query($conn, "SELECT hardware FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "MS Goods") {
			$citydetails = mysqli_query($conn, "SELECT ms_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Leather") {
			$citydetails = mysqli_query($conn, "SELECT leather FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Sanitary Ware") {
			$citydetails = mysqli_query($conn, "SELECT sanitaryware FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Plywood") {
			$citydetails = mysqli_query($conn, "SELECT plywoods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Plastic Goods") {
			$citydetails = mysqli_query($conn, "SELECT plastic_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Chemical") {
			$citydetails = mysqli_query($conn, "SELECT chemical FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Auto Parts") {
			$citydetails = mysqli_query($conn, "SELECT auto_parts FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Fancy Goods") {
			$citydetails = mysqli_query($conn, "SELECT fancy_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Stationary Goods") {
			$citydetails = mysqli_query($conn, "SELECT stationary_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Kum Kum") {
			$citydetails = mysqli_query($conn, "SELECT kumkum FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Electrical Goods" || $consigneecategory == "Electrical Good") {
			$citydetails = mysqli_query($conn, "SELECT electric_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "HLM Goods") {
			$citydetails = mysqli_query($conn, "SELECT hlm_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Aluminium") {
			$citydetails = mysqli_query($conn, "SELECT aluminium FROM city_details WHERE id='$client_city'");
		}

		if (isset($citydetails) && $citydetails) {
			$citydetailsresult = mysqli_fetch_assoc($citydetails);
		}
		/*	$res=mysql_query("SELECT * from category where category='$consignoruser'");
		//	$json=array();
			while($re=mysql_fetch_assoc($res)){
			$json[]=$re['id']."~~~".$re['goods_description'];

		}*/

		// Load "Others"
		$resothers = mysqli_query($conn, "SELECT * FROM category WHERE category='Others'");
		while ($reothres = mysqli_fetch_assoc($resothers)) {
			$json[] = $reothres['id'] . "~~~" . $reothres['goods_description'];
		}

		//$json['datarate']=$citydetailsresult['stationary_goods'];
	}

	// 6) FINAL JSON OUTPUT
	echo json_encode($json);
}

if ($action == 'ratesearch') {
	// Fetch consignee details
	$row = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$id'");
	$rs = mysqli_fetch_assoc($row);

	$ca = $rs['category'];
	$consigneecategory = $ca;
	$client_city = $rs['client_city'];

	$categoryrates = explode(",", $rs['category_rate']);
	$flag = false;
	foreach ($categoryrates as $categoryrate) {
		$splitrate = explode("~", $categoryrate);
		if (isset($splitrate[1]) && $splitrate[1] != 0) {
			//if ($splitrate[1] != 0) {
			$flag = true;
		}
	}

	$consigneeflag = false;
	if ($flag == false) {
		$row = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignoruser'");
		$rs = mysqli_fetch_assoc($row);
		$ca = $rs['category'];
		$res = mysqli_query($conn, "SELECT * FROM category WHERE category='$ca'");
		$json = array();
		while ($re = mysqli_fetch_assoc($res)) {
			$json[] = $re['id'] . "~~~" . $re['goods_description'];
		}
		$categoryrates = explode(",", $rs['category_rate']);

		foreach ($categoryrates as $categoryrate) {
			$splitrate = explode("~", $categoryrate);
			// if ($splitrate[1] != 0) {
			if (isset($splitrate[1]) && $splitrate[1] != 0) {
				$consigneeflag = true;
			}
		}
	}

	// Fetch city rate if no consignee rate exists
	if ($consigneeflag == false) {

		if ($consigneecategory == "SS Goods") {
			$citydetails = mysqli_query($conn, "SELECT ss_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Hardware") {
			$citydetails = mysqli_query($conn, "SELECT hardware FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "MS Goods") {
			$citydetails = mysqli_query($conn, "SELECT ms_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Leather") {
			$citydetails = mysqli_query($conn, "SELECT leather FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Sanitary Ware") {
			$citydetails = mysqli_query($conn, "SELECT sanitaryware FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Plywood") {
			$citydetails = mysqli_query($conn, "SELECT plywoods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Plastic Goods") {
			$citydetails = mysqli_query($conn, "SELECT plastic_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Chemical") {
			$citydetails = mysqli_query($conn, "SELECT chemical FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Auto Parts") {
			$citydetails = mysqli_query($conn, "SELECT auto_parts FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Fancy Goods") {
			$citydetails = mysqli_query($conn, "SELECT fancy_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Stationary Goods") {
			$citydetails = mysqli_query($conn, "SELECT stationary_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Kum Kum") {
			$citydetails = mysqli_query($conn, "SELECT kumkum FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Electrical Goods" || $consigneecategory == "Electrical Good") {
			$citydetails = mysqli_query($conn, "SELECT electric_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "HLM Goods") {
			$citydetails = mysqli_query($conn, "SELECT hlm_goods FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Aluminium") {
			$citydetails = mysqli_query($conn, "SELECT aluminium FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Provision") {
			$citydetails = mysqli_query($conn, "SELECT provision FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Cycle Parts") {
			$citydetails = mysqli_query($conn, "SELECT cycle_parts FROM city_details WHERE id='$client_city'");
		}
		if ($consigneecategory == "Household Goods") {
			$citydetails = mysqli_query($conn, "SELECT house_goods FROM city_details WHERE id='$client_city'");
		}

		if (isset($citydetails) && $citydetails) {
			$citydetailsresult = mysqli_fetch_assoc($citydetails);
		}

		// Fetch category list
		$res = mysqli_query($conn, "SELECT * FROM category WHERE category='$consigneecategory'");

		// Prepare combined rate array
		$citydetailarray = explode(",", $citydetailsresult['stationary_goods']);

		//	$jsonnew=array();
		$jsonnew = '';
		$k = 0;
		//$len = sizeof($citydetailarray);
		$len = count($citydetailarray);
		while ($re = mysqli_fetch_assoc($res)) {
			$jsonnew .= $re['id'] . "~" . $citydetailarray[$k];
			if ($k < ($len - 1)) {
				$jsonnew .= ",";
			}
			$k++;
		}
		//$jsonnew=$citydetailsresult['stationary_goods'];
	}

	// Fetch consignor category rate
	$rowconsignor = mysqli_query($conn, "SELECT * FROM client_details WHERE id='$consignoruser'");
	$rsnor = mysqli_fetch_assoc($rowconsignor);
	$category_rate = $rsnor['category_rate'];

	// Add category: Others
	$categorycolumn = mysqli_query($conn, "SELECT * FROM category WHERE category='Others'");
	$category_rate .= $rs['category_rate'];

	$citydetailsothers = mysqli_query($conn, "SELECT others FROM city_details WHERE id='$client_city'");
	$citydetailsothersresult = mysqli_fetch_assoc($citydetailsothers);
	$othersrate = explode(",", $citydetailsothersresult['others']);

	$j = 0;
	while ($categoryresult = mysqli_fetch_assoc($categorycolumn)) {
		$category_rate .= ", " . $categoryresult['id'] . "~" . $othersrate[$j];
		$j++;
	}

	//Final Output
	if ($rs['category_rate'] == '') {
		echo json_encode($jsonnew);
	} else {
		// echo json_encode($rs['category_rate']);
		echo json_encode($category_rate);
	}
	//echo json_encode($rs['category_rate']);
}

if ($action == 'getconsignor') {
	$json = [];
	if ($clienttype == "consignor") {
		// Get distinct consignors
		$row = mysqli_query($conn, "SELECT id, client_name FROM client_details WHERE id IN (SELECT DISTINCT consignor_id FROM billing_details WHERE consignor_id != 0)");
		while ($clientdetails = mysqli_fetch_assoc($row)) {
			$json[] = $clientdetails;
		}
	} else {
		// Get distinct consignees
		$row = mysqli_query($conn, "SELECT id, client_name FROM client_details WHERE id IN (SELECT DISTINCT consignee_id FROM billing_details WHERE consignee_id != 0)");
		while ($clientdetails = mysqli_fetch_assoc($row)) {
			$json[] = $clientdetails;
		}
	}
	echo json_encode($json);
}


if ($action == 'gettotalvalue') {

	$json = '';
	$balance = '';
	if ($clienttype == 'consignor') {
		$row = mysqli_query($conn, "SELECT sum(total_value) as total_value FROM `billing_details` where consignor_id='$clientid'");

		$rowreceivedpayment = mysqli_query($conn, "SELECT SUM(amount_received) AS amount_received FROM received_payment WHERE consignor_id='$clientid'");
	} else {
		$row = mysqli_query($conn, "SELECT SUM(total_value) AS total_value FROM billing_details WHERE consignee_id='$clientid'");

		$rowreceivedpayment = mysqli_query($conn, "SELECT SUM(amount_received) AS amount_received FROM received_payment WHERE consignee_id='$clientid'");
	}
	//Total Value
	while ($re = mysqli_fetch_assoc($row)) {
		$json = $re["total_value"];
	}
	// Amount received
	$amount_received = '';
	while ($receivedpayment = mysqli_fetch_assoc($rowreceivedpayment)) {
		$amount_received = $receivedpayment["amount_received"];
	}
	// Balance Calculation
	if ($amount_received != '') {
		$balance = $json - $amount_received;
	} else {
		$balance = $json;
	}
	echo $balance;
}
?>