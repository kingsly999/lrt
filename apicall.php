<?
require_once "Database/clsuser.php";

if (session_status() === PHP_SESSION_NONE) {
	session_start();
}
$obj = new user();
?>

<?php

//$url = 'http://billing.lrtlogistics.com/api_request.php'; 
$url = 'http://lrtlogistics.com/billing/api_request.php';

//$url = 'http://localhost/lorry/apirequest.php'; 


/* function APIcall($method, $url, $data) { 
	$curl = curl_init(); 

	switch ($method) { 
		case "POST": 
			curl_setopt($curl, CURLOPT_POST, 1); 
			if ($data) 
				curl_setopt($curl, CURLOPT_POSTFIELDS, $data); 
			break; 

	} 

	curl_setopt($curl, CURLOPT_URL, $url); 
	curl_setopt($curl, CURLOPT_HTTPHEADER, array( 
		'APIKEY: RegisteredAPIkey', 
		'Content-Type: application/json', 
	)); 

	curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1); 
	curl_setopt($curl, CURLOPT_HTTPAUTH, CURLAUTH_BASIC); 
	$result = curl_exec($curl); 

	if(!$result) { 
		echo("Connection failure!"); 
	} 
	curl_close($curl); 
	return $result; 
}  */

$admindata = $obj->getadminlist();
$invoicedata = $obj->getinvoice();
$accountdata = $obj->getaccount();
$assign_stockdata = $obj->getassign_stock();
$balancedata = $obj->getbalance();
$billing_detailsdata = $obj->getbilling_details();
$categorydata = $obj->getcategory();
$chitta_bookdata = $obj->getchitta_book();
$citydata = $obj->getcitylist();
$city_detailsdata = $obj->getcity_details();
$client_detailsdata = $obj->getclient_details();
$close_lorrydata = $obj->getclose_lorry();
$newinvoicedata = $obj->getnewinvoice();
$lorry_detailsdata = $obj->getlorry_details();
$received_paymentdata = $obj->getreceived_payment();
$stockdata = $obj->getstock();
$traveldata = $obj->gettravel();

//$results=mysql_fetch_assoc($admindata);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

function fetch_all_assoc($result)
{
	$data = [];
	if ($result && $result instanceof mysqli_result) {
		while ($row = $result->fetch_assoc()) {
			$data[] = $row;
		}
	}
	return $data;
}

/* Convert all mysql_fetch_assoc loops safely */

$param_child_1 = fetch_all_assoc($admindata);
$param_child_2 = fetch_all_assoc($invoicedata);
$param_child_3 = fetch_all_assoc($accountdata);
$param_child_4 = fetch_all_assoc($assign_stockdata);
$param_child_5 = fetch_all_assoc($balancedata);
$param_child_6 = fetch_all_assoc($billing_detailsdata);
$param_child_7 = fetch_all_assoc($categorydata);
$param_child_8 = fetch_all_assoc($chitta_bookdata);
$param_child_9 = fetch_all_assoc($citydata);
$param_child_10 = fetch_all_assoc($city_detailsdata);
$param_child_11 = fetch_all_assoc($client_detailsdata);
$param_child_12 = fetch_all_assoc($close_lorrydata);
$param_child_13 = fetch_all_assoc($newinvoicedata);
$param_child_14 = fetch_all_assoc($lorry_detailsdata);
$param_child_15 = fetch_all_assoc($received_paymentdata);
$param_child_16 = fetch_all_assoc($stockdata);
$param_child_17 = fetch_all_assoc($traveldata);

/* Keep original structure exactly same */

$params = [
	"table_1" => "admin",
	"param_child_1" => $param_child_1,
	"table_2" => "add_invoice",
	"param_child_2" => $param_child_2,
	"table_3" => "account",
	"param_child_3" => $param_child_3,
	"table_4" => "assign_stock",
	"param_child_4" => $param_child_4,
	"table_5" => "balance",
	"param_child_5" => $param_child_5,
	"table_6" => "billing_details",
	"param_child_6" => $param_child_6,
	"table_7" => "category",
	"param_child_7" => $param_child_7,
	"table_8" => "chitta_book",
	"param_child_8" => $param_child_8,
	"table_9" => "city",
	"param_child_9" => $param_child_9,
	"table_10" => "city_details",
	"param_child_10" => $param_child_10,
	"table_11" => "client_details",
	"param_child_11" => $param_child_11,
	"table_12" => "close_lorry",
	"param_child_12" => $param_child_12,
	"table_13" => "invoice",
	"param_child_13" => $param_child_13,
	"table_14" => "lorry_details",
	"param_child_14" => $param_child_14,
	"table_15" => "received_payment",
	"param_child_15" => $param_child_15,
	"table_16" => "stock",
	"param_child_16" => $param_child_16,
	"table_17" => "travel",
	"param_child_17" => $param_child_17
];

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));

$result = curl_exec($ch);

if ($result === false) {
	echo "Curl Error: " . curl_error($ch);
}

curl_close($ch);

$result = json_decode($result, true);
?>