<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "SELECT * FROM city");
while ($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>