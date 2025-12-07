<?php
// db.php
// اتصال بقاعدة البيانات + تشغيل الجلسة

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";      // الافتراضي في XAMPP
$pass = "";          // غالباً فاضي
$dbname = "blind_tracking";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
