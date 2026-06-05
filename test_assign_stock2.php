<?php
require 'Database/clsuser.php';
$conn = (new user())->getConnection();

$q = mysqli_query($conn, "DESCRIBE assign_stock");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}
?>