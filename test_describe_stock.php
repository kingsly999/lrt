<?php
require_once 'Database/clsdatabase.php';
require_once 'Database/clsuser.php';

$obj = new user();
$conn = $obj->getConnection();

$res = mysqli_query($conn, "DESCRIBE stock");
$rows = [];
while ($row = mysqli_fetch_assoc($res)) {
    if ($row['Null'] == 'NO' && $row['Default'] === null && $row['Extra'] != 'auto_increment') {
        echo $row['Field'] . " => " . $row['Type'] . "\n";
    }
}
?>