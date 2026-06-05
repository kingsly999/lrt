<?php
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

$sql = "SELECT id, invoice_id, stock_id FROM assign_stock WHERE id=260830";
$res = $conn->query($sql);
while ($row = $res->fetch_assoc()) {
    print_r($row);
}
?>