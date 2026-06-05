<?php
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$q = "SELECT * FROM add_invoice WHERE status='Open' LIMIT 5";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}

echo "Now testing 0:\n";
$q = "SELECT * FROM add_invoice WHERE status=0 LIMIT 5";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}
?>