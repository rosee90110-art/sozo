<?php
session_start();
if (!isset($_SESSION['username'])) {
    echo "ต้องเข้าสู่ระบบก่อน";
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_SESSION['username'];
    $product_name = $_POST['product_name'];
    $price = floatval($_POST['price']); // แปลงเป็น float
    $quantity = 1;

    // รับค่า size และ product_im ถ้ามี
    $size = isset($_POST['size']) ? $_POST['size'] : null;
    $product_im = isset($_POST['product_im']) ? $_POST['product_im'] : null;

    // เชื่อมต่อฐานข้อมูล
    $conn = new mysqli("localhost", "root", "", "sozo");
    if ($conn->connect_error) {
        die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
    }

    // เพิ่มคำสั่ง INSERT พร้อม size และ product_im
    $stmt = $conn->prepare("INSERT INTO orders (username, product_name, quantity, price, size, product_im, order_date)
                            VALUES (?, ?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("ssidss", $username, $product_name, $quantity, $price, $size, $product_im);

    if ($stmt->execute()) {
        header("Location: orders.php");
        exit();
    } else {
        echo "เกิดข้อผิดพลาด: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
