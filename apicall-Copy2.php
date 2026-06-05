<?
require_once"Database/clsuser.php";
extract($_REQUEST);
$obj=new user();


?>

<?php 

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

$admindata=$obj->getadminlist();
$invoicedata=$obj->getinvoice();
$accountdata=$obj->getaccount();
$assign_stockdata=$obj->getassign_stock();
$balancedata=$obj->getbalance();
$billing_detailsdata=$obj->getbilling_details();
$categorydata=$obj->getcategory();
$chitta_bookdata=$obj->getchitta_book();
$citydata=$obj->getcitylist();
$city_detailsdata=$obj->getcity_details();
$client_detailsdata=$obj->getclient_details();
$close_lorrydata=$obj->getclose_lorry();
$newinvoicedata=$obj->getnewinvoice();
$lorry_detailsdata=$obj->getlorry_details();
$received_paymentdata=$obj->getreceived_payment();
$stockdata=$obj->getstock();
$traveldata=$obj->gettravel();

//$results=mysql_fetch_assoc($admindata);

$ch = curl_init();
 curl_setopt($ch,CURLOPT_URL, $url);
 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	
	$param_child_1 = array();
	while($val=mysql_fetch_assoc($admindata)){
		
	
		$param_child_1[] = array(
		"id" => $val["id"],
		"username" => $val["username"],
		"password" => $val["password"],
		"city" => $val["city"],
		"code" => $val["code"],
		"type" => $val["type"],
		"company_name" => $val["company_name"],
		"company_address" => $val["company_address"],
		"company_phone" => $val["company_phone"],
		"company_logo" => $val["company_logo"],
		
	); 	
	
	}
	
	$param_child_2 = array();
	while($invoiceval=mysql_fetch_assoc($invoicedata)){
		
		$param_child_2[] = array(
			"id" => $invoiceval["id"],
			"invoice_no" => $invoiceval["invoice_no"],
			"fromcity" => $invoiceval["fromcity"],
			"tocity" => $invoiceval["tocity"],
			"lorry_no" => $invoiceval["lorry_no"],
			"driver_name" => $invoiceval["driver_name"],
			"driver_phone" => $invoiceval["driver_phone"],
			"date" => $invoiceval["date"],
			"code" => $invoiceval["code"],
			"advance_given" => $invoiceval["advance_given"],
			"freight_charges" => $invoiceval["freight_charges"],
			"forward_freight" => $invoiceval["forward_freight"],
			"city_id" => $invoiceval["city_id"],
			"status" => $invoiceval["status"],
			"deposited_to_bank" => $invoiceval["deposited_to_bank"],
			"actual_deposit" => $invoiceval["actual_deposit"],
			"bank_date" => $invoiceval["bank_date"],
			"to_pay" => $invoiceval["to_pay"],
			"freight_balance" => $invoiceval["freight_balance"],
			"bank_expense" => $invoiceval["bank_expense"],
			"description" => $invoiceval["description"]
		); 	
	
	}
	
	$param_child_3 = array();
	while($accountval=mysql_fetch_assoc($accountdata)){
		
		$param_child_3[] = array(
			"id" => $accountval["id"],
			"date" => $accountval["date"],
			"description" => $accountval["description"],
			"type" => $accountval["type"],
			"amount" => $accountval["amount"],
			"loc_id" => $accountval["loc_id"]
		); 	
	
	}
	
	$param_child_4 = array();
	while($assign_stockval=mysql_fetch_assoc($assign_stockdata)){
		
		$param_child_4[] = array(
			"id" => $assign_stockval["id"],
			"stock_id" => $assign_stockval["stock_id"],
			"lorry_id" => $assign_stockval["lorry_id"],
			"invoice_id" => $assign_stockval["invoice_id"],
			"assigned_date" => $assign_stockval["assigned_date"]
		); 	
	
	}
	
	$param_child_5 = array();
	while($balanceval=mysql_fetch_assoc($balancedata)){
		
		$param_child_5[] = array(
			"id" => $balanceval["id"],
			"city_id" => $balanceval["city_id"],
			"date" => $balanceval["date"],
			"balance" => $balanceval["balance"]
			
		); 	
	
	}
	
	$param_child_6 = array();
	while($billing_detailsval=mysql_fetch_assoc($billing_detailsdata)){
		
		$param_child_6[] = array(
			"id" => $billing_detailsval["id"],
			"bill_no" => $billing_detailsval["bill_no"],
			"bill_date" => $billing_detailsval["bill_date"],
			"from_date" => $billing_detailsval["from_date"],
			"to_date" => $billing_detailsval["to_date"],
			"consignee_id" => $billing_detailsval["consignee_id"],
			"consignor_id" => $billing_detailsval["consignor_id"],
			"lr_id" => $billing_detailsval["lr_id"],
			"total_value" => $billing_detailsval["total_value"]
			
		); 	
	
	} 
	
	$param_child_7 = array();
	while($categoryval=mysql_fetch_assoc($categorydata)){
		
		$param_child_7[] = array(
			"id" => $categoryval["id"],
			"category" => $categoryval["category"],
			"goods_description" => $categoryval["goods_description"]
			
		); 	
	
	} 
	$param_child_8 = array();
	while($chitta_bookval=mysql_fetch_assoc($chitta_bookdata)){
		
		$param_child_8[] = array(
			"id" => $chitta_bookval["id"],
			"closing_balance" => $chitta_bookval["closing_balance"],
			"paid_lr" => $chitta_bookval["paid_lr"],
			"lorry_collection" => $chitta_bookval["lorry_collection"],
			"cash_in_atm" => $chitta_bookval["cash_in_atm"],
			"cash_in_array" => $chitta_bookval["cash_in_array"],
			"cash_in_description" => $chitta_bookval["cash_in_description"],
			"lorry_advance" => $chitta_bookval["lorry_advance"],
			"bata" => $chitta_bookval["bata"],
			"cartage" => $chitta_bookval["cartage"],
			"loading_unloading" => $chitta_bookval["loading_unloading"],
			"tea_expense" => $chitta_bookval["tea_expense"],
			"stationary" => $chitta_bookval["stationary"],
			"tea_expense" => $chitta_bookval["tea_expense"],
			"others" => $chitta_bookval["others"],
			"salary" => $chitta_bookval["salary"],
			"cash_out_array" => $chitta_bookval["cash_out_array"],
			"others_description" => $chitta_bookval["others_description"],
			"total_cash_in" => $chitta_bookval["total_cash_in"],
			"total_cash_out" => $chitta_bookval["total_cash_out"],
			"final_total" => $chitta_bookval["final_total"],
			"status" => $chitta_bookval["status"]
			
		); 	
	
	} 
	
	$param_child_9 = array();
	while($cityval=mysql_fetch_assoc($citydata)){
		
		$param_child_9[] = array(
			"id" => $cityval["id"],
			"main_city" => $cityval["main_city"],
			"sub_city" => $cityval["sub_city"]
			
		); 	
	
	} 
	
	
	$param_child_10 = array();
	while($city_detailsval=mysql_fetch_assoc($city_detailsdata)){
		
		$param_child_10[] = array(
			"id" => $city_detailsval["id"],
			"city" => $city_detailsval["city"],
			"ss_goods" => $city_detailsval["ss_goods"],
			"hardware" => $city_detailsval["hardware"],
			"ms_goods" => $city_detailsval["ms_goods"],
			"leather" => $city_detailsval["leather"],
			"sanitaryware" => $city_detailsval["sanitaryware"],
			"plywoods" => $city_detailsval["plywoods"],
			"plastic_goods" => $city_detailsval["plastic_goods"],
			"chemical" => $city_detailsval["chemical"],
			"auto_parts" => $city_detailsval["auto_parts"],
			"fancy_goods" => $city_detailsval["fancy_goods"],
			"stationary_goods" => $city_detailsval["stationary_goods"],
			"kumkum" => $city_detailsval["kumkum"],
			"electric_goods" => $city_detailsval["electric_goods"],
			"hlm_goods" => $city_detailsval["hlm_goods"],
			"aluminium" => $city_detailsval["aluminium"],
			"others" => $city_detailsval["others"]
			
		); 	
	
	} 
	
	
	$param_child_11 = array();
	while($client_detailsval=mysql_fetch_assoc($client_detailsdata)){
		
		$param_child_11[] = array(
			"id" => $client_detailsval["id"],
			"client_name" => $client_detailsval["client_name"],
			"client_mobile" => $client_detailsval["client_mobile"],
			"client_gst" => $client_detailsval["client_gst"],
			"client_address" => $client_detailsval["client_address"],
			"client_city" => $client_detailsval["client_city"],
			"pin_code" => $client_detailsval["pin_code"],
			"rate" => $client_detailsval["rate"],
			"billing_type" => $client_detailsval["billing_type"],
			"category" => $client_detailsval["category"],
			"category_rate" => $client_detailsval["category_rate"],
			"client_type" => $client_detailsval["client_type"]
			
		); 	
	
	} 
	
	
	$param_child_12 = array();
	while($close_lorryval=mysql_fetch_assoc($close_lorrydata)){
		
		$param_child_12[] = array(
			"lorry_id" => $close_lorryval["lorry_id"],
			"invoice_id" => $close_lorryval["invoice_id"],
			"date" => $close_lorryval["date"],
			"lorry_status" => $close_lorryval["lorry_status"],
			"advance_given" => $close_lorryval["advance_given"],
			"lorry_freight" => $close_lorryval["lorry_freight"],
			"return_freight" => $close_lorryval["return_freight"],
			"toll_expense" => $close_lorryval["toll_expense"],
			"diesel_expense" => $close_lorryval["diesel_expense"],
			"kilometer_travelled" => $close_lorryval["kilometer_travelled"],
			"litres_used" => $close_lorryval["litres_used"],
			"cleaner_driver_salary" => $close_lorryval["cleaner_driver_salary"],
			"lorry_maintenance" => $close_lorryval["lorry_maintenance"],
			"others" => $close_lorryval["others"],
			"total_balance" => $close_lorryval["total_balance"]
			
		); 	
	
	} 
	
	$param_child_13 = array();
	while($newinvoiceval=mysql_fetch_assoc($newinvoicedata)){
		
		$param_child_13[] = array(
			"id" => $newinvoiceval["id"],
			"invoice_num" => $newinvoiceval["invoice_num"],
			"from_date" => $newinvoiceval["from_date"],
			"to_date" => $newinvoiceval["to_date"],
			"city" => $newinvoiceval["city"],
			"LR" => $newinvoiceval["LR"],
			"Total_LR" => $newinvoiceval["Total_LR"],
			"consignor" => $newinvoiceval["consignor"],
			"consignee" => $newinvoiceval["consignee"],
			"Door_Delivery" => $newinvoiceval["Door_Delivery"],
			"Door_Collection" => $newinvoiceval["Door_Collection"],
			"Unloading_charge" => $newinvoiceval["Unloading_charge"],
			"Total_Value" => $newinvoiceval["Total_Value"]
			
		); 	
	
	} 
	
	
	$param_child_14 = array();
	while($lorry_detailsval=mysql_fetch_assoc($lorry_detailsdata)){
		
		$param_child_14[] = array(
			"id" => $lorry_detailsval["id"],
			"lorry_no" => $lorry_detailsval["lorry_no"],
			"driver_name" => $lorry_detailsval["driver_name"],
			"driver_phone" => $lorry_detailsval["driver_phone"],
			"created_on" => $lorry_detailsval["created_on"],
			"from" => $lorry_detailsval["from"],
			"to" => $lorry_detailsval["to"],
			"code" => $lorry_detailsval["code"],
			"arr_code" => $lorry_detailsval["arr_code"],
			"arr_date" => $lorry_detailsval["arr_date"],
			"sequence" => $lorry_detailsval["sequence"],
			"status" => $lorry_detailsval["status"]
			
			
		); 	
	
	} 
	
	
	$param_child_15 = array();
	while($received_paymentval=mysql_fetch_assoc($received_paymentdata)){
		
		$param_child_15[] = array(
			"id" => $received_paymentval["id"],
			"date" => $received_paymentval["date"],
			"consignor_id" => $received_paymentval["consignor_id"],
			"consignee_id" => $received_paymentval["consignee_id"],
			"amount_received" => $received_paymentval["amount_received"],
			"cash_or_cheque_received" => $received_paymentval["cash_or_cheque_received"],
			"tds_deducted" => $received_paymentval["tds_deducted"],
			"total_value" => $received_paymentval["total_value"],
			"description" => $received_paymentval["description"]
			
			
			
		); 	
	
	} 
	
	$param_child_16 = array();
	while($stockdataval=mysql_fetch_assoc($stockdata)){
		
		$param_child_16[] = array(
			"id" => $stockdataval["id"],
			"stock_num" => $stockdataval["stock_num"],
			"desc_no_of_items" => $stockdataval["desc_no_of_items"],
			"desc_names" => $stockdataval["desc_names"],
			"consignor_id" => $stockdataval["consignor_id"],
			"consignee_id" => $stockdataval["consignee_id"],
			"rate" => $stockdataval["rate"],
			"amount" => $stockdataval["amount"],
			"eway_bill" => $stockdataval["eway_bill"],
			"weight" => $stockdataval["weight"],
			"delivery_type" => $stockdataval["delivery_type"],
			"pay_type" => $stockdataval["pay_type"],
			"balance" => $stockdataval["balance"],
			"created_on" => $stockdataval["created_on"],
			"code" => $stockdataval["code"],
			"received_date" => $stockdataval["received_date"],
			"received_amount" => $stockdataval["received_amount"],
			"comment" => $stockdataval["comment"],
			"private_Mark" => $stockdataval["private_Mark"],
			"delivery_status" => $stockdataval["delivery_status"],
			"delivery_date" => $stockdataval["delivery_date"],
			"delivered_to" => $stockdataval["delivered_to"],
			"additional_charges" => $stockdataval["additional_charges"],
			"total" => $stockdataval["total"],
			"delete_reason" => $stockdataval["delete_reason"],
			
			
			
		); 	
	
	} 
	
	$param_child_17 = array();
	while($traveldataval=mysql_fetch_assoc($traveldata)){
		
		$param_child_17[] = array(
			"id" => $traveldataval["id"],
			"type" => $traveldataval["type"],
			"details" => $traveldataval["details"]
			
			
			
			
		); 	
	
	} 
	
	
	
	
	
	$params = array(
		"table_1" =>"admin",
		"param_child_1" =>$param_child_1,
		"table_2" =>"add_invoice",
		"param_child_2" =>$param_child_2,
		"table_3" =>"account",
		"param_child_3" =>$param_child_3,
		"table_4" =>"assign_stock",
		"param_child_4" =>$param_child_4,
		"table_5" =>"balance",
		"param_child_5" =>$param_child_5,
		"table_6" =>"billing_details",
		"param_child_6" =>$param_child_6,
		"table_7" =>"category",
		"param_child_7" =>$param_child_7,
		"table_8" =>"chitta_book",
		"param_child_8" =>$param_child_8,
		"table_9" =>"city",
		"param_child_9" =>$param_child_9,
		"table_10" =>"city_details",
		"param_child_10" =>$param_child_10,
		"table_11" =>"client_details",
		"param_child_11" =>$param_child_11,
		"table_12" =>"close_lorry",
		"param_child_12" =>$param_child_12,
		"table_13" =>"invoice",
		"param_child_13" =>$param_child_13,
		"table_14" =>"lorry_details",
		"param_child_14" =>$param_child_14,
		"table_15" =>"received_payment",
		"param_child_15" =>$param_child_15,
		"table_16" =>"stock",
		"param_child_16" =>$param_child_16,
		"table_17" =>"travel",
		"param_child_17" =>$param_child_17
	); 
 
	//var_dump($params);
	//var_dump(sizeof($params));
	
 $params_string = '';
 if (is_array($param_child_1) && count($param_child_1)) {
	foreach($param_child_1 as $single_param_child_1) { 
	   foreach($single_param_child_1 as $key=>$value) {
		   
		 $params_string .= $key.'='.$value.'&';
	   }
	}
   rtrim($params_string, '&');

   curl_setopt($ch,CURLOPT_POST, count($param_child_1));
   //curl_setopt($ch,CURLOPT_POSTFIELDS, $params_string);
   curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
  // $options = array(CURLOPT_POSTFIELDS => $param_child_1);
  // curl_setopt_array($ch,$options);
   //curl_setopt($ch,CURLOPT_POSTFIELDS, $param_child_1);
 }
 

//var_dump($ch);
//curl_setopt_array($ch, $param_child_1);
 //execute post
 $result = curl_exec($ch);
var_dump($result);
//echo $result;
$result = json_decode($result, true);

//var_dump($result['property_data_count']);

 //close connection

  curl_close($ch);











?> 












