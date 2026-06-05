<?php
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$q = "SELECT * FROM add_invoice WHERE code='MAS' AND status='Open' AND city_id='1'";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}
?>