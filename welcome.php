<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ยินดีต้อนรับสู่ Sweet Shop</title>
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body, html { height: 100%; margin: 0; font-family: 'Sarabun', sans-serif; }
        
        /* พื้นหลังแบบ Overlay สวยๆ เหมือนในตัวอย่าง */
        .bg-overlay {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.8)), 
                        url('https://images.unsplash.com/photo-1551024506-0bccd828d307?q=80&w=1928&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* เมนูขวาบนตามที่คุณต้องการ */
        .top-nav {
            position: absolute;
            top: 30px;
            right: 50px;
        }
        .nav-link-custom {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1.1rem;
            transition: 0.3s;
        }
        .nav-link-custom:hover { color: #a2d2ff; }

        /* การตกแต่งข้อความกลางจอ */
        .hero-text h1 {
            font-size: 4.5rem;
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
        }
        .hero-text p {
            font-size: 1.4rem;
            color: #f1f1f1;
            margin-bottom: 40px;
        }

        /* ปุ่มเริ่มต้นใช้งานที่ดูพรีเมียมขึ้น */
        .btn-start {
            background-color: #a2d2ff;
            color: #003049;
            padding: 15px 45px;
            font-size: 1.2rem;
            font-weight: bold;
            border-radius: 50px;
            border: none;
            transition: 0.4s;
            text-decoration: none;
            box-shadow: 0 4px 15px rgba(162, 210, 255, 0.4);
        }
        .btn-start:hover {
            background-color: white;
            transform: translateY(-5px);
            box-shadow: 0 6px 20px rgba(255, 255, 255, 0.4);
        }
    </style>
</head>
<body>

    <div class="bg-overlay text-center text-white">
        <div class="top-nav">
            <a href="index.php" class="nav-link-custom border-bottom">หน้าหลัก</a>
        </div>

        <div class="hero-text container">
            <h1 class="display-1 mb-3">บริการขนมหวาน <span style="color: #ff85a2;">Sweet Shop</span></h1>
            <p class="lead shadow-sm">
                สัมผัสรสชาติความอร่อยที่ส่งตรงถึงหน้าบ้านคุณ <br>
                ใช้งานง่าย สะดวก รวดเร็ว ในราคามิตรภาพ
            </p>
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