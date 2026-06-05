<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, 'SELECT * FROM client_details ORDER BY id DESC LIMIT 5');
while ($r = mysqli_fetch_assoc($res)) {
    print_r($r);
}
?>