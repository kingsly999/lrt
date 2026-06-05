<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "SELECT id, category FROM client_details ORDER BY id DESC LIMIT 5");
$rows = [];
while ($row = mysqli_fetch_assoc($res)) {
    $rows[] = $row;
}
print_r($rows);
?>