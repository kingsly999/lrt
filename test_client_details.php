<?php
require_once "Database/clsuser.php";
$obj = new user();
$conn = $obj->getConnection();

$result = mysqli_query($conn, "DESCRIBE client_details");
while ($row = mysqli_fetch_assoc($result)) {
    print_r($row);
}
?>