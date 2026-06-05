<?php
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$q = mysqli_query($conn, "DESCRIBE add_invoice");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}
?>