<?php
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$q = mysqli_query($conn, "SELECT client_city FROM client_details");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}

$q2 = mysqli_query($conn, "SELECT consigneecity, consignee_id FROM stock WHERE stock_num='236835'");
while ($r = mysqli_fetch_assoc($q2)) {
    print_r($r);
}

// In assign-stock.php
$q3 = mysqli_query($conn, "SELECT stock.*,cd.client_name as consignorname,cd.client_city as consignorcity,cdd.client_name as consigneename,cdd.client_city as consigneecity,stock.pay_type as pay FROM stock left join client_details cd on stock.consignor_id=cd.id left join client_details cdd on stock.consignee_id=cdd.id WHERE stock.stock_num='236835'");
while ($r = mysqli_fetch_assoc($q3)) {
    print_r("Val consigneecity: " . $r['consigneecity']);
}

?>