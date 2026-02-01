<?php
session_start();

include 'db.php';

if(isset($_POST['submit'])) {
    // รับค่าจากฟอร์ม
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = $_POST['price'];
    $category = $_POST['category'];

    // --- จัดการรูปภาพ ---
    $filename = $_FILES["image"]["name"];
    $tempname = $_FILES["image"]["tmp_name"];
    $folder = "./uploads/" . $filename; // จะถูกเก็บในโฟลเดอร์ uploads

    // SQL: ใช้ชื่อคอลัมน์ image_url ให้ตรงกับฐานข้อมูล
    $sql = "INSERT INTO products (name, description, price, category, image_url) 
            VALUES ('$name', '$description', '$price', '$category', '$filename')";
    
    if(mysqli_query($conn, $sql)) {
        // ย้ายไฟล์รูปไปที่โฟลเดอร์ uploads
        if (move_uploaded_file($tempname, $folder)) {
            echo "<script>alert('เพิ่มเมนูสำเร็จ!'); window.location='admin.php';</script>";
        } else {
            echo "<script>alert('บันทึกข้อมูลแล้ว แต่รูปไม่อัปโหลด ตรวจสอบโฟลเดอร์ uploads');</script>";
        }
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เพิ่มเมนูขนม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #fff5f7;">
<div class="container mt-5" style="max-width: 600px;">
    <div class="card p-4 shadow-sm" style="border-radius: 20px;">
        <h3 class="mb-4" style="color: #ff85a2;">🍰 เพิ่มเมนูขนมใหม่</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">ชื่อขนม</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">ราคา (บาท)</label>
                <input type="number" step="0.01" name="price" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">หมวดหมู่</label>
                <select name="category" class="form-select">
                    <option value="Cake">Cake</option>
                    <option value="Bakery">Bakery</option>
                    <option value="Dessert">Dessert</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">รูปภาพขนม</label>
                <input type="file" name="image" class="form-control" accept="image/*" required>
            </div>
            <div class="mb-3">
                <label class="form-label">รายละเอียด</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <button type="submit" name="submit" class="btn btn-primary w-100" style="background: #ff85a2; border: none;">บันทึกข้อมูลและรูปภาพ</button>
            <a href="admin.php" class="btn btn-link w-100 mt-2 text-decoration-none text-muted">ยกเลิก</a>
              <a href="admin.php" button type="button" class="btn btn-primary"
        style="--bs-btn-padding-y: .25rem; --bs-btn-padding-x: .5rem; --bs-btn-font-size: .75rem;">
</button> เเก้ไข </a>
        </form>
    </div>
    
</div>
</body>
</html>