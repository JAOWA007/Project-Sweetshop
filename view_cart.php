<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>ตะกร้าสินค้า | Sweet Shop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: #fff5f7;
            font-family: 'Sarabun', sans-serif;
        }

        .cart-card {
            border: none;
            border-radius: 25px;
            background: white;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
        }

        .btn-checkout {
            background: #ff85a2;
            color: white;
            border-radius: 15px;
            border: none;
            padding: 12px;
            font-weight: bold;
        }

        .btn-checkout:hover {
            background: #ff5c81;
            color: white;
        }
        /* ปรับตัวเลขราคารวมให้ขนาดพอดี */
    .table td.text-danger {
        font-size: 1rem; /* ปรับขนาดตามต้องการ */
        vertical-align: middle;
    }

    /* ตกแต่งปุ่มถังขยะให้ดูสะอาดตาเหมือนตัวอย่าง */
    .btn-outline-danger {
        border-radius: 8px;
        border-color: #ffccd5;
        color: #ff5c81;
    }
    
    .btn-outline-danger:hover {
        background-color: #ff5c81;
        border-color: #ff5c81;
    }

    /* จัดการช่อง Input จำนวนให้กะทัดรัด */
    .input-group-sm .form-control {
        font-size: 0.9rem;
        padding: 0.25rem;
    }
    </style>
</head>

<body>
    <div class="container py-5">
        <h2 class="text-center fw-bold mb-4" style="color: #ff5c81;">🛒 รายการสินค้าของคุณ</h2>
        <div class="cart-card mx-auto" style="max-width: 800px;">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th style="width: 90px;">รูปภาพ</th>
                        <th>สินค้า</th>
                        <th>ราคา/ชิ้น</th>
                        <th>จำนวน</th>
                        <th>รวม</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    if (!empty($_SESSION['cart'])) {
                        foreach ($_SESSION['cart'] as $id => $qty) {
                            $res = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
                            $p = mysqli_fetch_assoc($res);
                            $subtotal = $p['price'] * $qty;
                            $total += $subtotal;
                            ?>
                            <tr>
                                <td>
                                    <img src='uploads/<?php echo $p['image_url']; ?>' class='rounded-3 shadow-sm'
                                        style='width: 60px; height: 60px; object-fit: cover;'
                                        onerror="this.src='https://via.placeholder.com/60?text=No+Img'">
                                </td>
                                <td class='fw-bold' style='color: #ff5c81;'><?php echo $p['name']; ?></td>
                                <td><?php echo number_format($p['price'], 0); ?> ฿</td>
                                <td>
                                    <div class="input-group input-group-sm" style="width: 100px;">
                                        <a href="cart_action.php?reduce_id=<?php echo $id; ?>"
                                            class="btn btn-outline-secondary">-</a>
                                        <input type="text" class="form-control text-center fw-bold bg-white"
                                            value="<?php echo $qty; ?>" readonly>
                                        <a href="cart_action.php?add_id=<?php echo $id; ?>&qty=1"
                                            class="btn btn-outline-secondary">+</a>
                                    </div>
                                <td class="fw-bold text-danger fs-6" style="min-width: 80px;">
                                    <?php echo number_format($subtotal, 0); ?> ฿
                                <td>
                                    <a href="cart_action.php?remove_id=<?php echo $id; ?>"
                                        class="btn btn-outline-danger btn-sm p-1" style="line-height: 1;"
                                        onclick="return confirm('ลบรายการนี้?')">
                                        <i class="bi bi-trash3" style="font-size: 0.9rem;"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center py-5 text-muted'>ตะกร้ายังว่างเปล่า ลองไปเลือกขนมดูนะ 🍰</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
            <hr>
            <div class="d-flex justify-content-between align-items-center mt-4">
                <h4 class="fw-bold">ยอดรวมทั้งหมด:</h4>
                <h3 class="fw-bold text-danger"><?php echo number_format($total, 2); ?> ฿</h3>
            </div>
            <div class="mt-4 d-grid gap-2">
                <a href="checkout.php" class="btn btn-checkout">ยืนยันการสั่งซื้อ</a>
                <a href="home.php" class="btn btn-link text-muted text-decoration-none">กลับไปเลือกขนมเพิ่ม</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>