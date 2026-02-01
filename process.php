<?php
include 'db.php';

// ระบบเพิ่มข้อมูล
if(isset($_POST['add_btn'])) {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $price = $_POST['price'];
    $description = $_POST['description'];
    
    $image = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $folder = "uploads/" . $image;

    if(move_uploaded_file($tmp_name, $folder)) {
        $sql = "INSERT INTO products (name, category, price, description, image_url) VALUES ('$name', '$category', '$price', '$description', '$image')";
        mysqli_query($conn, $sql);
    }
    header("location: admin.php");
}

// ระบบลบข้อมูล
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id = $id");
    header("location: admin.php");
}
?>