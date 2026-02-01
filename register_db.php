<?php
session_start();
include 'db.php';

if (isset($_POST['register_user'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // การ Hash Password เพื่อความปลอดภัย
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // ตรวจสอบข้อมูลและบันทึกลงตาราง users
    $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed_password', 'user')";
    
    if (mysqli_query($conn, $sql)) {
        // ดึง ID ที่เพิ่งถูกสร้างขึ้นมา
        $new_user_id = mysqli_insert_id($conn);

        // ตั้งค่า Session เพื่อล็อกอินให้ทันที
        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = 'user';

        echo "<script>alert('สมัครสมาชิกสำเร็จและเข้าสู่ระบบแล้ว!'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>