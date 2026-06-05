<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$_POST['consignor_id'] = 1;
$_POST['consignorname'] = 'hfhfh';
$_POST['consignoraddress'] = 'chch';
$_POST['consignorphone'] = '5757';
$_POST['consignorgst'] = 'ttutut';
$_POST['consignorcity'] = 'Salem';
$_POST['category'] = 'MS Goods';

echo "Including insert.php:\n";
include 'insert.php';
echo "\nInsert completed.\n";
?>