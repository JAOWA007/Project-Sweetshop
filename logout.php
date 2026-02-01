<?php
session_start();
session_destroy(); // ล้างข้อมูลการล็อกอินทั้งหมด
header("Location: home.php"); // ส่งกลับหน้าหลัก
exit();
?>