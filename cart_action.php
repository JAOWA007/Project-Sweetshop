<?php
session_start();

// --- 1. เพิ่มสินค้า (รองรับทั้งหน้าหลักและหน้าตะกร้า) ---
if (isset($_GET['add_id'])) {
    $id = $_GET['add_id'];
    $qty = isset($_GET['qty']) ? (int)$_GET['qty'] : 1;
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] += $qty;
    } else {
        $_SESSION['cart'][$id] = $qty;
    }
}

// --- 2. ลดจำนวนสินค้า (จากปุ่ม - ในตะกร้า) ---
if (isset($_GET['reduce_id'])) {
    $id = $_GET['reduce_id'];
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]--;
        // ถ้าลดจนเหลือ 0 ให้ลบรายการนั้นทิ้งเลย
        if ($_SESSION['cart'][$id] <= 0) {
            unset($_SESSION['cart'][$id]);
        }
    }
}

// --- 3. ลบรายการสินค้าทิ้งทันที (จากปุ่มถังขยะ) ---
if (isset($_GET['remove_id'])) {
    $id = $_GET['remove_id'];
    unset($_SESSION['cart'][$id]);
}

// ทำงานเสร็จแล้ว ให้เด้งกลับไปหน้าเดิมที่ลูกค้ากดมา
header("Location: " . $_SERVER['HTTP_REFERER']);
exit();
?>