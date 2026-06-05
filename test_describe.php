<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "DESCRIBE client_details");
$columns = [];
while ($row = mysqli_fetch_assoc($res)) {
    $columns[] = $row;
}

print_r($columns);
?>