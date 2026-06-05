<?php
require 'Database/clsdatabase.php';
$db = new database();
$conn = $db->dbconnect();

$q = mysqli_query($conn, "DESCRIBE assign_stock");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}
?>