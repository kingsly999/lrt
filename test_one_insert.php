<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$consignorname = 'Mega Turmerics';
$consignorphone = '7865432156';
$consignorgst = 'LRTGKM567890345';
$consignoraddress = 'MGM Street';
$consignorcity = 'Erode';
$pincode = 0;
$billing_type = '';
$category = 'Electrical Goods';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $sql = "insert into client_details(client_name,client_mobile,client_gst,client_address,client_city,pin_code,billing_type,category,client_type,rate,category_rate) values ('$consignorname','$consignorphone','$consignorgst','$consignoraddress','$consignorcity','$pincode','$billing_type','$category','Consignor','','')";
    echo "SQL: $sql\n";
    $query = mysqli_query($conn, $sql);
    echo "Inserted successfully. ID: " . mysqli_insert_id($conn) . "\n";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>