<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "sozo");
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// ดึงข้อมูลคำสั่งซื้อพร้อมรูปภาพ
$sql = "SELECT id, product_name, quantity, price, order_date, product_image 
        FROM orders 
        WHERE username = ? 
        ORDER BY order_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>คำสั่งซื้อของคุณ</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #111;
      color: #fff;
      padding: 30px;
    }
    h2 {
      text-align: center;
      margin-bottom: 30px;
    }
    table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      background: #222;
    }
    th, td {
      padding: 12px 20px;
      border: 1px solid #444;
      text-align: center;
    }
    th {
      background-color: #333;
    }
    tr:nth-child(even) {
      background-color: #2c2c2c;
    }
    img {
      width: 80px;
      height: auto;
      border-radius: 6px;
    }
    a {
      color: #00aaff;
      text-decoration: none;
      display: block;
      text-align: center;
      margin-top: 20px;
    }
    button.delete-btn {
      background-color: #e74c3c;
      border: none;
      padding: 6px 12px;
      color: white;
      border-radius: 4px;
      cursor: pointer;
    }
    button.delete-btn:hover {
      background-color: #c0392b;
    }
  </style>
</head>
<body>

<h2>คำสั่งซื้อของคุณ: <?= htmlspecialchars($username) ?></h2>

<?php if (empty($orders)) : ?>
  <p style="text-align: center;">ยังไม่มีคำสั่งซื้อ</p>
<?php else : ?>
  <table>
    <tr>
      <th>รูปสินค้า</th>
      <th>สินค้า</th>
      <th>จำนวน</th>
      <th>ราคา (บาท)</th>
      <th>วันที่สั่งซื้อ</th>
      <th>ลบ</th>
    </tr>
    <?php foreach ($orders as $order): ?>
      <tr>
        <td>
          <?php
            $imageFile = $order['product_image'];
            $webImagePath = "product_image/" . htmlspecialchars($imageFile); // ใช้แสดง
            $serverImagePath = __DIR__ . "/product_image/" . $imageFile;     // ใช้เช็ค

            if (!empty($imageFile) && file_exists($serverImagePath)) {
                echo '<img src="' . $webImagePath . '" alt="' . htmlspecialchars($order['product_name']) . '">';
                echo '<div style="font-size:12px; color:gray; margin-top:4px;">' . htmlspecialchars($imageFile) . '</div>';
            } else {
                echo '<div style="color:#777;">ไม่มีรูปภาพ</div>';
            }
          ?>
        </td>
        <td><?= htmlspecialchars($order['product_name']) ?></td>
        <td><?= $order['quantity'] ?></td>
        <td><?= number_format($order['price'], 2) ?></td>
        <td><?= $order['order_date'] ?></td>
        <td>
          <form method="POST" action="delete_order.php" onsubmit="return confirm('ยืนยันการลบคำสั่งซื้อสินค้านี้?');">
            <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
            <button type="submit" class="delete-btn">ลบ</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<a href="ShopNew.php">← กลับหน้าหลัก</a>

</body>
</html>
