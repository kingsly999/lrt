<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    $query = mysqli_query($conn, "INSERT INTO client_details(client_name,client_mobile,client_gst,client_address,client_city,pin_code,billing_type,category,client_type,rate,category_rate) VALUES ('TestConsignor2','1234567890','GST123','123 Main St','City',12345,'','Hardware','Consignor','','')");
    echo "SUCCESS\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>