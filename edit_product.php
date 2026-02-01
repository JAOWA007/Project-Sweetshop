<?php
// 1. เชื่อมต่อฐานข้อมูล
include 'db.php';

// 2. ตรวจสอบว่ามี id ส่งมาจากหน้า admin.php หรือไม่
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // ดึงข้อมูลสินค้าจากฐานข้อมูลมาพักไว้ที่ตัวแปร $row เพื่อไปแสดงในฟอร์มด้านล่าง
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<script>alert('ไม่พบข้อมูลสินค้านี้'); window.location='admin.php';</script>";
        exit();
    }
} else {
    // ถ้าไม่มี id ส่งมา ให้กลับไปหน้า admin
    header("Location: admin.php");
    exit();
}

// 3. ส่วนประมวลผลเมื่อกดปุ่ม "บันทึกการแก้ไข" (update)
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $old_image = $_POST['old_image'];

    // จัดการรูปภาพ
    if ($_FILES['image']['name'] != "") {
        $filename = $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];
        $folder = "./uploads/" . $filename;
        move_uploaded_file($tempname, $folder);
    } else {
        $filename = $old_image; // ถ้าไม่แก้รูป ให้ใช้ชื่อเดิมจากฐานข้อมูล
    }

    // คำสั่ง Update (ใช้ image_url ตามตารางของคุณ)
    $sql = "UPDATE products SET 
            name='$name', 
            price='$price', 
            category='$category', 
            description='$description', 
            image_url='$filename' 
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('แก้ไขสำเร็จ!'); window.location='admin.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>แก้ไขเมนูขนม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #fff5f7; font-family: 'Sarabun', sans-serif; }
        .card { border-radius: 20px; border: none; }
    </style>
</head>
<body>
<div class="container mt-5" style="max-width: 600px;">
    <div class="card p-4 shadow-sm">
        <h3 class="mb-4 text-center" style="color: #ff85a2;">📝 แก้ไขเมนูขนม</h3>
        
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <input type="hidden" name="old_image" value="<?php echo $row['image_url']; ?>">

            <div class="mb-3 text-center">
                <label class="form-label d-block">รูปปัจจุบัน:</label>
                <img src="uploads/<?php echo $row['image_url']; ?>" width="120" class="rounded shadow-sm" onerror="this.src='https://via.placeholder.com/120'">
            </div>

            <div class="mb-3">
                <label class="form-label">ชื่อขนม</label>
                <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">ราคา (บาท)</label>
                <input type="number" step="0.01" name="price" class="form-control" value="<?php echo $row['price']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">หมวดหมู่</label>
                <select name="category" class="form-select">
                    <option value="Cake" <?php echo ($row['category'] == 'Cake') ? 'selected' : ''; ?>>Cake</option>
                    <option value="Bakery" <?php echo ($row['category'] == 'Bakery') ? 'selected' : ''; ?>>Bakery</option>
                    <option value="Dessert" <?php echo ($row['category'] == 'Dessert') ? 'selected' : ''; ?>>Dessert</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">เปลี่ยนรูปภาพ (ปล่อยว่างถ้าไม่ต้องการเปลี่ยน)</label>
                <input type="file" name="image" class="form-control" accept="image/*">
            </div>

            <div class="mb-3">
                <label class="form-label">รายละเอียด</label>
                <textarea name="description" class="form-control" rows="3"><?php echo $row['description']; ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-success w-100 py-2 mb-2" style="border-radius: 50px;">บันทึกการแก้ไข</button>
            <a href="admin.php" class="btn btn-light w-100 text-muted">ยกเลิก</a>
        </form>
    </div>
</div>
</body>
</html>