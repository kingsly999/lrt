<?php
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

$sql = "SELECT stock.id, stock.code, stock.stock_num, assign_stock.invoice_id FROM stock LEFT JOIN assign_stock ON assign_stock.stock_id = stock.id WHERE stock.stock_num IN ('160202', '160377', '160500', '160519', '160527')";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    print_r($row);
}
?>