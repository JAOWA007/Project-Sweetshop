
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ | Sweet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff5f7; display: flex; align-items: center; min-height: 100vh; font-family: 'Sarabun', sans-serif; }
        .login-card {
            border: none; border-radius: 30px; padding: 40px;
            box-shadow: 0 10px 30px rgba(255,133,162,0.1); background: white;
            width: 100%; max-width: 400px; margin: auto;
        }
        .btn-login { background: #ff85a2; color: white; border-radius: 15px; border: none; padding: 12px; width: 100%; }
        .btn-login:hover { background: #ff5c81; color: white; }
    </style>
</head>
<body>
    <div class="login-card text-center shadow">
        <h3 class="fw-bold mb-4" style="color: #ff5c81;">🍭 เข้าสู่ระบบ</h3>
        <form action="login_db.php" method="POST">
    <div class="mb-3">
        <input type="text" name="username" class="form-control" placeholder="ชื่อผู้ใช้" required>
    </div>
    <div class="mb-4">
        <input type="password" name="password" class="form-control" placeholder="รหัสผ่าน" required>
    </div>
    <a href="add_product.php"></a><button type="submit" name="login_btn" class="btn btn-primary w-100">เข้าสู่ระบบ</button>
</form>
        <p class="small text-muted">ยังไม่มีบัญชี? <a href="register.php" class="text-decoration-none" style="color: #ff85a2;">สมัครสมาชิก</a></p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>