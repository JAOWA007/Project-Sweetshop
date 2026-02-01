<?php session_start();
include 'db.php'; ?>
<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8">
    <title>Sweet Shop | Bakery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body,
        html {
            height: 100%;
            margin: 0;
            font-family: 'Sarabun', sans-serif;
            overflow: hidden;
        }

        .bg-overlay {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
                url('https://images.unsplash.com/photo-1551024506-0bccd828d307?q=80&w=1928&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* เมนูขวาบน */
        .top-nav {
            position: absolute;
            top: 30px;
            right: 50px;
        }

        .nav-link-custom {
            color: white;
            text-decoration: none;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
        }

        .nav-link-custom:hover {
            color: #ff85a2;
        }
    </style>
</head>

<body>

    <div class="bg-overlay">

        <div class="brand-logo"
            style="position: absolute; top: 30px; left: 50px; display: flex; align-items: center; color: white;">
            <div style="background: #ff85a2; padding: 8px 12px; border-radius: 12px; margin-right: 12px;">
                <i class="bi bi-cake2-fill" style="font-size: 1.8rem;"></i>
            </div>
            <div style="line-height: 1.1;">
                <div style="font-size: 1.6rem; font-weight: 800; letter-spacing: 1px;">SWEET SHOP</div>
                <div style="font-size: 0.75rem; font-weight: 400; letter-spacing: 4px; color: #a2d2ff;">BAKERY</div>
            </div>
        </div>



        <div class="container text-center text-white">
            <h1 class="display-2 fw-bold mb-4">บริการขนมหวาน <span style="color: #ff85a2;">Sweet Shop</span></h1>
            <p class="lead mb-5" style="opacity: 0.9;">สัมผัสรสชาติความอร่อยที่ส่งตรงถึงหน้าบ้านคุณ <br> ใช้งานง่าย
                สะดวก รวดเร็ว ในราคามิตรภาพ</p>
            <a href="home.php" class="btn shadow-lg sweet-btn" style="
              background:#f0e1eb;
              color:#e97792;
              padding:15px 50px;
              border-radius:50px;
              font-weight:bold;
              font-size:1.2rem;
              text-decoration:none;
              transition:all 0.3s ease;">สั่งเบเกอรี่ตอนนี้
            </a>
            <style>
                .sweet-btn:hover {
                    transform: translateY(-3px) scale(1.03);
                    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.25);
                    color: #e55c7c;
                }

                .sweet-btn:active {
                    transform: scale(0.96);
                }
            </style>
        </div>
    </div>

</body>

</html>