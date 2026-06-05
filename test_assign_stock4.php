<?php
$conn = mysqli_connect("localhost", "root", "root", "lrtlogis_bill");
$q = mysqli_query($conn, "DESCRIBE assign_stock");
while ($r = mysqli_fetch_assoc($q)) {
    print_r($r);
}
?>