<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>สมัครสมาชิก | Sweet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff5f7; display: flex; align-items: center; min-height: 100vh; font-family: 'Sarabun', sans-serif; }
        .reg-card { border: none; border-radius: 30px; padding: 40px; box-shadow: 0 10px 30px rgba(255,133,162,0.1); background: white; width: 100%; max-width: 400px; margin: auto; }
        .btn-reg { background: #ff85a2; color: white; border-radius: 15px; border: none; padding: 12px; width: 100%; font-weight: bold; }
        .btn-reg:hover { background: #ff5c81; color: white; }
    </style>
</head>
<body>
    <div class="reg-card text-center shadow">
        <h3 class="fw-bold mb-4" style="color: #ff5c81;">🍬 สมัครสมาชิก</h3>
        <form action="register_db.php" method="POST">
            <input type="text" name="username" class="form-control mb-3" placeholder="ชื่อผู้ใช้" required style="border-radius: 12px;">
            <input type="password" name="password" class="form-control mb-4" placeholder="รหัสผ่าน" required style="border-radius: 12px;">
            <button type="submit" name="register_user" class="btn btn-reg mb-3">สร้างบัญชีผู้ใช้</button>
        </form>
        <p class="small text-muted">มีบัญชีอยู่แล้ว? <a href="login.php" class="text-decoration-none" style="color: #ff85a2;">เข้าสู่ระบบ</a></p>
    </div>
</body>
</html>