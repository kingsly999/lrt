<?php
$_SERVER['REQUEST_METHOD'] = 'POST';
$_GET['id'] = 4604;
$_POST['save'] = 'Save';
$_POST['date'] = '10/10/2026';
$_POST['return_freight'] = 100;
$_POST['toll_expense'] = 200;
$_POST['diesel_expense'] = 300;
$_POST['kilometer_travel'] = 40;
$_POST['litres_used'] = 50;
$_POST['cleaner_driver_salary'] = 600;
$_POST['lorry_maintenance'] = 700;
$_POST['others'] = 800;
$_POST['total_balance'] = 1000;

require_once 'C:\xampp\htdocs\billingversion2\update_lorry.php';
