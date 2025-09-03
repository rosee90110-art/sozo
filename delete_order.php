<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id'])) {
    $orderId = $_POST['order_id'];

    // เชื่อมต่อฐานข้อมูล
    $conn = new mysqli("localhost", "root", "", "sozo");
    if ($conn->connect_error) {
        die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
    }

    // ลบคำสั่งซื้อ โดยใช้ product_id แทน id
    $sql = "DELETE FROM orders WHERE product_id = ? AND username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("is", $orderId, $_SESSION['username']);
    $stmt->execute();
    $stmt->close();
    $conn->close();

    header("Location: orders.php"); // กลับไปยังหน้าแสดงคำสั่งซื้อ
    exit();
} else {
    echo "ข้อมูลไม่ถูกต้อง";
}
?>
