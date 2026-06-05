<?php
session_start();
$_SESSION['admincode'] = 'MAS';
require_once "Database/clsuser.php";
$o = new user();
$res = $o->gettransitinvoicedetailsclose();
if ($res) {
    while ($row = $res->fetch_assoc()) {
        print_r($row);
    }
}
?>