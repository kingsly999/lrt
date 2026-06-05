<?php
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();
mysqli_query($conn, "UPDATE add_invoice SET status='Open' WHERE status='0' OR status=''");
mysqli_query($conn, "UPDATE add_invoice SET code='MAS' WHERE code=''");
echo "Affected: " . mysqli_affected_rows($conn);
?>