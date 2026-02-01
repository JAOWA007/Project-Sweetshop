<?php
session_start();

include 'db.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin | จัดการร้านขนม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Sarabun', sans-serif; background: #f8f9fa; }
        .img-thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 8px; }
    </style>
</head>
<body>
<div class="container mt-5">
    <div class="card shadow-sm border-0 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold" style="color: #ff5c81;">ระบบจัดการเมนูขนมหวาน</h2>
            <div>
                <a href="home.php" class="btn btn-outline-secondary me-2">ไปหน้าหลักร้าน</a>
                <a href="add_product.php" class="btn btn-success text-white" style="background: #ff85a2; border:none;">+ เพิ่มขนมใหม่</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>รูป</th>
                        <th>ชื่อขนม</th>
                        <th>หมวดหมู่</th>
                        <th>ราคา</th>
                        <th class="text-center">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT * FROM products ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);
                    while($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><img src="uploads/<?php echo $row['image_url']; ?>" class="img-thumb" onerror="this.src='https://via.placeholder.com/50'"></td>
                        <td class="fw-bold"><?php echo $row['name']; ?></td>
                        <td><span class="badge bg-light text-dark fw-normal"><?php echo $row['category']; ?></span></td>
                        <td class="text-danger fw-bold"><?php echo number_format($row['price'], 2); ?> ฿</td>
                        <td class="text-center">
                            <a href="edit_product.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm text-white"><i class="bi bi-pencil"></i> แก้ไข</a>
                            <a href="process.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?')"><i class="bi bi-trash"></i> ลบ</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        <div class="mt-4">
            <a href="logout.php" class="btn btn-outline-dark btn-sm">ออกจากระบบ</a>
        </div>
    </div>
</div>
</body>
</html>