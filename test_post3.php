<?php
session_start();
$_SESSION['admin'] = 1;
$_SERVER['REQUEST_METHOD'] = 'POST';
$_GET['id'] = 4604;
$_POST['save'] = 'Save';
require_once 'C:\xampp\htdocs\billingversion2\update_lorry.php';
