<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "sweet_shop";

// 1. เชื่อมต่อฐานข้อมูล
$conn = mysqli_connect($host, $user, $pass, $dbname);

// 2. ตรวจสอบการเชื่อมต่อ (ถ้าผิดพลาดให้แจ้งเตือน)
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 3. ตั้งค่าภาษาให้รองรับภาษาไทย
mysqli_set_charset($conn, "utf8");

?>