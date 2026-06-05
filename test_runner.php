<?php
session_start();
$_SESSION['admin'] = true;
$_SESSION['adminid'] = 1;
$_SESSION['admincode'] = 'MAS';

// Include the script
include 'close_invoice.php';
?>