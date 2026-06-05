<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "SELECT id, client_name, client_address, client_type, client_city FROM client_details ORDER BY id DESC LIMIT 5");
$rows = [];
while ($row = mysqli_fetch_assoc($res)) {
    $rows[] = $row;
}

print_r($rows);
?>