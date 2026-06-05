<?php
session_start();
$_SESSION['admincode'] = 'MAS';
require 'Database/clsuser.php';
$obj = new user();
$conn = $obj->getConnection();

$sts = $obj->getinvoicestockbycity('Tirunelveli');
print_r($sts);

$cit = mysqli_query($conn, "SELECT * FROM city WHERE main_city='Tirunelveli'");
$city = mysqli_fetch_assoc($cit);
echo "city: ";
print_r($city);

$code = 'MAS';
$consigneecity = 'Tirunelveli';

if (empty($city)) {
    $citarray = mysqli_query($conn, "SELECT * FROM city");
    while ($rescity = mysqli_fetch_assoc($citarray)) {
        $rescityarray = explode(",", $rescity['sub_city']);
        foreach ($rescityarray as $singlecity) {
            if ($singlecity == $consigneecity) {
                $currentcityid = $rescity["main_city"];
            }
        }
    }
} else {
    $currentcityid = $consigneecity;
}

echo "Current city ID: " . $currentcityid . "\n";
$q = "SELECT * FROM add_invoice WHERE code='$code' AND status='Open' AND city_id='$currentcityid'";
echo $q . "\n";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}

// Try with status=0
$q = "SELECT * FROM add_invoice WHERE code='$code' AND status=0 AND city_id='$currentcityid'";
echo "Try 0: " . $q . "\n";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}
// Try with status='Open'
$q = "SELECT * FROM add_invoice WHERE code='$code' AND status='Open' AND city_id='$currentcityid'";
echo "Try Open: " . $q . "\n";
$sql = mysqli_query($conn, $q);
while ($res = mysqli_fetch_assoc($sql)) {
    print_r($res);
}
?>