<?php
session_start();
include 'db.php';

$type = $_GET['type'] ?? 'Cake'; // รับค่าประเภทจาก URL

// ดึงข้อมูลเฉพาะหมวดหมู่ที่เลือก
$query = "SELECT * FROM products WHERE type = '$type'";
$result = mysqli_query($conn, $query);
?>