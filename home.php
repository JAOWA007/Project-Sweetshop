<?php
session_start();
include 'db.php';

$query = "SELECT * FROM products ORDER BY id DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Sweet Shop | เลือกซื้อขนม</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(135deg, #FFF1F4, #FFE4EC);
            font-family: 'Sarabun', sans-serif;
            margin: 0;

        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 260px;
            height: calc(100vh - 40px);
            background: white;
            border-radius: 30px;
            padding: 30px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            z-index: 1000;
        }

        .nav-link {
            color: #ff5c81;
            font-weight: 500;
            padding: 12px 15px;
            border-radius: 15px;
            transition: 0.3s;
            margin-bottom: 5px;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #ff85a2;
            color: white;
        }

        /* Content Area */
        .main-content {
            margin-left: 300px;
            padding: 40px;
            min-height: 100vh;
        }

        /* Product Card */
        .product-card {
            border: none;
            border-radius: 25px;
            overflow: hidden;
            background: white;
            transition: 0.4s;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(255, 133, 162, 0.2);
        }

        .price-tag {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(255, 255, 255, 0.9);
            color: #ff85a2;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: bold;
            z-index: 10;
        }

        .btn-add-cart {
            background: #ff85a2;
            color: white;
            border: none;
            border-radius: 15px;
            padding: 10px;
            width: 100%;
            font-weight: bold;
            transition: 0.3s;
        }

        .btn-add-cart:hover {
            background: #ff5c81;
            color: white;
        }

        /* Offcanvas Custom Height */
        .offcanvas-bottom {
            height: 70vh !important;
            border-top-left-radius: 40px;
            border-top-right-radius: 40px;
        }

        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* สำหรับ Firefox */
        input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column">
        <div class="text-center mb-4">
            <h3 class="fw-bold" style="color: #ff5c81;">🍰 SWEET SHOP</h3>
        </div>
        <nav class="nav flex-column">
            <a href="home.php" class="nav-link active"><i class="bi bi-house-heart me-2"></i> ทั้งหมด</a>
            <a href="category.php?type=Cake" class="nav-link"><i class="bi bi-cake2 me-2"></i> หมวดเค้ก</a>
            <a href="category.php?type=Brownie" class="nav-link"><i class="bi bi-box-seam me-2"></i> บราวน์นี่</a>
            <a href="category.php?type=Pudding" class="nav-link"><i class="bi bi-cup-hot me-2"></i> พุดดิ้ง</a>
            <hr>

            <a href="view_cart.php" class="nav-link  position-relative">
                <i class="bi bi-cart3 me-2"></i> ตะกร้าของฉัน
                <?php if (!empty($_SESSION['cart'])): ?>
                    <span class="position-absolute top-0 start-90 translate-middle badge rounded-pill bg-danger"
                        style="font-size: 0.6rem ;">
                        <?php echo array_sum(array: $_SESSION['cart']); ?>
                    </span>
                <?php endif; ?>
            </a>
        </nav>
    </div>
    <div class="main-content">
        <div class="mb-5 d-flex justify-content-between align-items-center">

        </div>

        <div class="row g-4">
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="col-md-6 col-lg-4 col-xl-3">
                    <div class="product-card p-3 d-flex flex-column">
                        <div class="position-relative mb-3">
                            <span class="price-tag shadow-sm"><?php echo number_format($row['price'], 0); ?> ฿</span>
                            <img src="uploads/<?php echo trim($row['image_url']); ?>" class="w-100 rounded-4 shadow-sm"
                                style="height: 200px; object-fit: cover;"
                                onerror="this.src='https://via.placeholder.com/300x200?text=No+Image'">
                        </div>

                        <h5 class="fw-bold text-center mb-1 text-truncate"><?php echo $row['name']; ?></h5>
                        <p class="text-muted small text-center mb-3"><?php echo $row['category']; ?></p>

                        <div class="mt-auto">
                            <form action="cart_action.php" method="GET" class="d-flex flex-column gap-2">
                                <input type="hidden" name="add_id" value="<?php echo $row['id']; ?>">

                                <div class="input-group">
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>

                                    <input type="number" name="qty" class="form-control form-control-sm text-center fw-bold"
                                        value="1" min="1" max="99" style="border-color: #ff85a2;">

                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                                </div>

                                <button type="submit" class="btn btn-add-cart w-100">
                                    <i class="bi bi-cart-plus me-1"></i> เพิ่มลงตะกร้า
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <?php include 'floating_contact.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>


</body>



</html>