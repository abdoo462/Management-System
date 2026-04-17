<?php
// check_login.php - التحقق من تسجيل الدخول
session_start();

// إذا لم يكن المستخدم مسجل دخوله، حوله لصفحة تسجيل الدخول
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}
?>