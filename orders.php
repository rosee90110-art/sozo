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

// ดึงข้อมูลคำสั่งซื้อของผู้ใช้ (เพิ่ม size และ is_paid ด้วย)
$sql = "SELECT o.product_id, o.product_name, o.quantity, o.price, o.order_date, o.size, pi.product_im, o.is_paid
        FROM orders o
        LEFT JOIN product_image pi ON o.product_name = pi.product_name
        WHERE o.username = ?
        ORDER BY o.order_date DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
$total_price = 0; // ตัวแปรเก็บราคาสินค้าทั้งหมดที่ยังไม่ชำระ
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;

    // คำนวณรวมราคาสินค้าที่ยังไม่ชำระเงิน
    if (!$row['is_paid']) {
        $total_price += $row['price'] * $row['quantity'];
    }
}

$stmt->close();
$conn->close();

// เซ็ตราคาสินค้าทั้งหมดลงใน session
$_SESSION['total_price'] = $total_price;
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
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
      width: 95%;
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
    a {
      color: #00aaff;
      text-decoration: none;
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
    img.product-img {
      width: 80px;
      height: auto;
    }
    #backButton {
      position: fixed;
      top: 10px;
      left: 10px;
      background-color: #0071e3;
      color: white;
      padding: 8px 15px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,0.4);
      transition: background-color 0.3s ease;
    }
    #backButton:hover {
      background-color: #0059b3;
    }
    #payButton {
      position: fixed;
      top: 10px;
      right: 10px;
      background-color: #27ae60;
      color: white;
      padding: 8px 15px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
      z-index: 1000;
      box-shadow: 0 2px 6px rgba(0,0,0,0.4);
      transition: background-color 0.3s ease;
      border: none;
      cursor: pointer;
    }
    #payButton:hover {
      background-color: #1e8449;
    }
    .paid {
      color: #2ecc71;
      font-weight: bold;
    }
    .unpaid {
      color: #e74c3c;
      font-weight: bold;
    }
  </style>
</head>
<body>

<a href="index.php" id="backButton">← กลับหน้าหลัก</a>

<!-- ปุ่มชำระเงินที่มุมขวาบน -->
<form method="POST" action="payment.php" style="margin:0;">
  <button id="payButton" type="submit" name="pay_all" value="1" onclick="return confirm('ยืนยันชำระเงินสินค้าทั้งหมดในคำสั่งซื้อ?');">
    ชำระเงินทั้งหมด
  </button>
</form>

<h2>คำสั่งซื้อของคุณ: <?= htmlspecialchars($username) ?></h2>

<?php if (empty($orders)) : ?>
  <p style="text-align: center;">ยังไม่มีคำสั่งซื้อ</p>
<?php else : ?>
  <table>
    <tr>
      <th>รูปสินค้า</th>
      <th>สินค้า</th>
      <th>ขนาด</th>
      <th>จำนวน</th>
      <th>ราคา (บาท)</th>
      <th>วันที่สั่งซื้อ</th>
      <th>สถานะชำระเงิน</th>
      <th>ลบ</th>
    </tr>
    <?php foreach ($orders as $order): ?>
    <tr>
      <td>
        <?php
        $image_url = "/sozo/product_image/" . htmlspecialchars($order['product_im']);
        $image_path = $_SERVER['DOCUMENT_ROOT'] . $image_url;

        if (!empty($order['product_im']) && file_exists($image_path)) {
            echo '<img class="product-img" src="' . $image_url . '" alt="' . htmlspecialchars($order['product_name']) . '">';
        } else {
            echo '<span>ไม่มีรูปภาพ</span>';
        }
        ?>
      </td>
      <td><?= htmlspecialchars($order['product_name']) ?></td>
      <td><?= htmlspecialchars($order['size']) ?: '-' ?></td>
      <td><?= $order['quantity'] ?></td>
      <td><?= number_format($order['price'], 2) ?></td>
      <td><?= $order['order_date'] ?></td>
      <td>
        <?= $order['is_paid'] ? '<span class="paid">ชำระเงินแล้ว</span>' : '<span class="unpaid">ยังไม่ได้ชำระ</span>' ?>
      </td>
      <td>
        <form method="POST" action="delete_order.php" onsubmit="return confirm('ยืนยันการลบคำสั่งซื้อสินค้านี้?');" style="margin:0;">
          <input type="hidden" name="order_id" value="<?= $order['product_id'] ?>">
          <button type="submit" class="delete-btn">ลบ</button>
        </form>
      </td>
    </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

</body>
</html>
