<style>
    /* ตัวครอบปุ่มทั้งหมดให้ลอยอยู่มุมขวาล่าง */
    .floating-contact-wrap {
        position: fixed;
        bottom: 25px;
        right: 25px;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* เมนูย่อย Line, Messenger, Phone */
    .floating-menu {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 15px;
        opacity: 0;
        visibility: hidden;
        transform: translateY(20px);
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }

    .floating-contact-wrap.active .floating-menu {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .float-btn-item {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        font-size: 22px;
        transition: 0.3s;
    }

    .f-line { background: #06C755; }
    .f-messenger { background: #0084FF; }
    .f-phone { background: #e25778; }
    .float-btn-item:hover { transform: scale(1.1); color: white; }

    /* ปรับแต่งปุ่มโลโก้หลักให้เข้ากับรูป Sweet Shop */
    .main-contact-btn {
        width: 110px; /* ปรับขนาดให้โลโก้เห็นชัด */
        height: auto;
        cursor: pointer;
        transition: 0.4s;
        background: transparent;
        border: none;
        outline: none;
    }

    .main-contact-btn img {
        width: 100%;
        height: auto;
        /* ใส่เงาให้รูปโลโก้ดูเด้งออกมาจากพื้นหลังสีชมพู */
        filter: drop-shadow(0 5px 10px rgba(0,0,0,0.15));
    }

    .main-contact-btn:hover {
        transform: scale(1.05) rotate(3deg);
    }

    /* ซ่อนป้ายข้อความเดิมเพราะในโลโก้มีคำว่า ติดต่อเรา อยู่แล้ว */
    .contact-label {
        display: none !important;
    }
</style>

<div class="floating-contact-wrap" id="floatingContact">
    <div class="floating-menu">
        <a href="https://line.me/ti/p/@SweetShop" class="float-btn-item f-line" title="Line" target="_blank">
            <i class="bi bi-line"></i>
        </a>
        <a href="https://web.facebook.com/profile.php?id=100080366739683" class="float-btn-item f-messenger" title="Messenger" target="_blank">
            <i class="bi bi-messenger"></i>
        </a>
        <a href="tel:0814925741" class="float-btn-item f-phone" title="โทรหาเรา">
            <i class="bi bi-telephone-fill"></i>
        </a>
    </div>

    <div class="main-contact-btn" onclick="toggleContact()">
        <img src="uploads/logo.png" alt="Sweet Shop Contact">
    </div>
</div>

<script>
    function toggleContact() {
        document.getElementById('floatingContact').classList.toggle('active');
    }
</script>