<?php
session_start();
include 'db.php';

if (isset($_POST['login_btn'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username = '$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $user = mysqli_fetch_assoc($result);
        
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];

            // แก้ไขตรงนี้: เปลี่ยนจาก index.php เป็นหน้าที่มีรายการสินค้า
            if ($user['role'] == 'admin') {
                header("Location: add_product.php");
            } else {
                header("Location: add_product.php"); // ส่งไปหน้าเลือกขนมหวาน
            }
            exit();
        } else {
            echo "<script>alert('รหัสผ่านไม่ถูกต้อง!'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('ไม่พบชื่อผู้ใช้นี้!'); window.history.back();</script>";
    }
}
?>