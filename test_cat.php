<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "SELECT id, category, goods_description FROM category LIMIT 10");
$rows = [];
while ($row = mysqli_fetch_assoc($res)) {
    $rows[] = $row;
}
print_r($rows);
?>