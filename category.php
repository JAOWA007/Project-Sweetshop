<?php 
session_start(); // ต้องมีบรรทัดนี้เพื่อใช้ตัวเลขแจ้งเตือนในตะกร้า
include 'db.php';
$type = $_GET['type'] ?? 'Cake';
$titles = ['Cake' => 'เมนูเค้ก', 'Brownie' => 'เมนูบราวน์นี่', 'Pudding' => 'เมนูพุดดิ้ง'];
?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title><?php echo $titles[$type]; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: #fff5f7;
            font-family: 'Sarabun', sans-serif;
            margin: 0;
        }

        /* --- Sidebar --- */
        .sidebar {
            position: fixed;
            top: 20px;
            left: 20px;
            width: 220px;
            background: white;
            border-radius: 20px;
            padding: 20px;
            z-index: 1000;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        }

        .nav-link {
            color: #ff5c81;
            font-weight: 500;
            padding: 10px;
            border-radius: 10px;
            transition: 0.3s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: #ff85a2;
            color: white;
        }

        /* --- Content Area --- */
        .main-content {
            margin-left: 260px;
            padding: 30px;
        }

        .menu-header {
            background: white;
            padding: 30px;
            border-radius: 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.03);
            text-align: center;
        }

        /* --- Product Card --- */
        .product-card {
            border: none;
            border-radius: 25px;
            background: white;
            transition: 0.4s;
            overflow: hidden;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(255, 133, 162, 0.2);
        }

        .img-box {
            height: 180px;
            width: 100%;
            overflow: hidden;
            position: relative;
        }

        .img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .price-tag {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 5px 15px;
            border-radius: 20px;
            color: #ff5c81;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .btn-order {
            background: #ff85a2;
            color: white;
            border-radius: 15px;
            border: none;
            width: 100%;
            padding: 8px;
            transition: 0.3s;
            font-weight: bold;
        }

        .btn-order:hover {
            background: #ff5c81;
        }

        /* ซ่อนลูกศรในช่องจำนวน */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        input[type=number] {
            -moz-appearance: textfield;
        }

        /* ปรับแต่ง Pagination */
        .pagination .page-link {
            border: none;
            color: #ff5c81;
            margin: 0 5px;
            border-radius: 10px;
        }
        .pagination .page-item.active .page-link {
            background: #ff5c81;
            color: white;
        }
    </style>
</head>

<body>

    <div class="user-nav" style="position: fixed; top: 20px; right: 20px; z-index: 1100;">
        <?php if (isset($_SESSION['username'])): ?>
            <div class="dropdown">
                <button class="btn dropdown-toggle shadow-sm" type="button" data-bs-toggle="dropdown"
                    style="background: white; color: #ff5c81; border: 2px solid #fff5f7; padding: 8px 20px; border-radius: 50px; font-weight: bold;">
                    <i class="bi bi-person-circle me-2"></i> <?php echo $_SESSION['username']; ?>
                </button>
                <ul class="dropdown-menu dropdown-menu-end p-2 mt-2 shadow-sm" style="border-radius: 15px; border: none;">
                    <li><a class="dropdown-item rounded-3 mb-1" href="profile.php"><i class="bi bi-person me-2"></i> โปรไฟล์</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item rounded-3 text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i> ออกจากระบบ</a></li>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <div class="sidebar shadow">
        <h4 class="text-center fw-bold mb-4" style="color: #ff5c81;">🍰 SWEET</h4>
        <nav class="nav flex-column gap-1">
            <a href="category.php?type=Cake" class="nav-link <?php echo $type == 'Cake' ? 'active' : ''; ?>"><i class="bi bi-cake2 me-2"></i> หมวดเค้ก</a>
            <a href="category.php?type=Brownie" class="nav-link <?php echo $type == 'Brownie' ? 'active' : ''; ?>"><i class="bi bi-box-seam me-2"></i> หมวดบราวน์นี่</a>
            <a href="category.php?type=Pudding" class="nav-link <?php echo $type == 'Pudding' ? 'active' : ''; ?>"><i class="bi bi-cup-hot me-2"></i> หมวดพุดดิ้ง</a>
            <a href="home.php" class="nav-link"><i class="bi bi-house-heart me-2"></i> หน้าหลัก</a>
            
            <hr class="my-3" style="color: #ff85a2;">
            
            <a href="view_cart.php" class="nav-link text-dark position-relative">
                <i class="bi bi-cart3 me-2"></i> ตะกร้าของฉัน
                <?php if(!empty($_SESSION['cart'])): ?>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.7rem;">
                        <?php echo array_sum($_SESSION['cart']); ?>
                    </span>
                <?php endif; ?>
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="menu-header" data-aos="fade-down">
            <h1 class="fw-bold m-0" style="color: #ff5c81;"><?php echo $titles[$type]; ?></h1>
            <p class="text-muted small">เลือกชมเมนูแสนอร่อยในหมวดหมู่ที่คุณชื่นชอบ</p>
        </div>

        <div class="container-fluid">
            <?php
            $limit = 6;
            $page = isset($_GET['p']) ? (int) $_GET['p'] : 1;
            $start = ($page - 1) * $limit;

            $res_count = mysqli_query($conn, "SELECT count(id) as total FROM products WHERE category = '$type'");
            $total_items = mysqli_fetch_assoc($res_count)['total'];
            $total_pages = ceil($total_items / $limit);

            $sql = "SELECT * FROM products WHERE category = '$type' ORDER BY id DESC LIMIT $start, $limit";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                echo "<div class='row g-4'>";
                while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <div class="col-sm-12 col-md-6 col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                        <div class="product-card shadow-sm">
                            <div class="img-box">
                                <img src="uploads/<?php echo $row['image_url']; ?>"
                                    onerror="this.src='https://via.placeholder.com/400x300?text=Sweet+Shop'">
                                <div class="price-tag"><?php echo number_format($row['price'], 0); ?> ฿</div>
                            </div>
                            <div class="p-4 text-center">
                                <h6 class="fw-bold mb-1"><?php echo $row['name']; ?></h6>
                                <p class="text-muted mb-3" style="font-size: 0.8rem; height: 38px; overflow: hidden;"><?php echo $row['description']; ?></p>
                                
                                <form action="cart_action.php" method="GET" class="d-flex flex-column gap-2">
                                    <input type="hidden" name="add_id" value="<?php echo $row['id']; ?>">
                                    <div class="input-group input-group-sm">
                                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input[type=number]').stepDown()">-</button>
                                        <input type="number" name="qty" class="form-control text-center fw-bold" value="1" min="1" max="99" style="border-color: #ff85a2;">
                                        <button type="button" class="btn btn-outline-secondary" onclick="this.parentNode.querySelector('input[type=number]').stepUp()">+</button>
                                    </div>
                                    <button type="submit" class="btn btn-order">
                                        <i class="bi bi-cart-plus me-1"></i> เพิ่มลงตะกร้า
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php
                }
                echo "</div>";

                if ($total_pages > 1) {
                    echo '<nav class="mt-5"><ul class="pagination justify-content-center">';
                    for ($i = 1; $i <= $total_pages; $i++) {
                        $active = ($i == $page) ? 'active' : '';
                        echo "<li class='page-item $active'><a class='page-link shadow-sm' href='category.php?type=$type&p=$i'>$i</a></li>";
                    }
                    echo '</ul></nav>';
                }
            } else {
                echo "<div class='text-center py-5'><h4 class='text-muted'>เร็วๆ นี้...</h4></div>";
            }
            ?>
        </div>
    </div>

    <?php include 'floating_contact.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script> AOS.init(); </script>
</body>
</html>