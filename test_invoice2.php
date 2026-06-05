<?php
session_start();
$_SESSION['admincode'] = 'MAS';
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$q = mysqli_query($conn, "SELECT * FROM add_invoice WHERE code='MAS' AND status='Open'");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}

$q2 = mysqli_query($conn, "SELECT * FROM add_invoice ORDER BY id DESC LIMIT 5");
while ($r = mysqli_fetch_assoc($q2)) {
    print_r($r);
}
?>