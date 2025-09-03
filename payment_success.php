<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

require 'vendor/autoload.php';

\Stripe\Stripe::setApiKey('sk_test_YourSecretKeyHere');

$username = $_SESSION['username'];

if (!isset($_GET['session_id'])) {
    die('ไม่พบ session_id');
}

$session_id = $_GET['session_id'];

try {
    $session = \Stripe\Checkout\Session::retrieve($session_id);

    if ($session->payment_status == 'paid') {
        // อัปเดตคำสั่งซื้อของผู้ใช้เป็นชำระเงินแล้ว
        $conn = new mysqli("localhost", "root", "", "sozo");
        if ($conn->connect_error) {
            die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
        }

        $sql = "UPDATE orders SET is_paid = 1 WHERE username = ? AND is_paid = 0";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $stmt->close();
        $conn->close();

        $message = "ชำระเงินสำเร็จ ขอบคุณที่ใช้บริการครับ!";
    } else {
        $message = "สถานะการชำระเงินไม่สำเร็จ";
    }
} catch (Exception $e) {
    $message = "เกิดข้อผิดพลาด: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8" />
<title>ผลการชำระเงิน</title>
<style>
  body {
    font-family: Arial, sans-serif;
    background: #111;
    color: #fff;
    padding: 30px;
    text-align: center;
  }
  a {
    color: #00aaff;
    text-decoration: none;
    font-weight: bold;
  }
</style>
</head>
<body>

<h2><?= htmlspecialchars($message) ?></h2>

<a href="orders.php">← กลับไปที่คำสั่งซื้อ</a>

</body>
</html>
