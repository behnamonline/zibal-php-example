<?php
session_start();

$password = "123456";

// اگر لاگین نکرده بود، به صفحه ورود برود (خود login.php مستثنی است)
if (basename($_SERVER['SCRIPT_NAME']) !== 'login.php' && empty($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}
