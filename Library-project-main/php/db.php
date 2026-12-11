<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$host = 'localhost';
$user = 'root';
$pass = ''; // افتراضياً الباسورد فارغ في XAMPP
$dbname = 'login_system';

$conn = new mysqli($host, $user, $pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// محاولة اختيار قاعدة البيانات إذا كانت موجودة
$conn->select_db($dbname);
?>
