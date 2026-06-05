<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "SELECT * FROM client_details WHERE client_name='Mega Turmerics'");
$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
print_r($data);
?>