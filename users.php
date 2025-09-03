<?php
// เชื่อมต่อฐานข้อมูล MySQL
$conn = new mysqli("localhost", "root", "", "sozo");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

// คำสั่ง SQL ดึงข้อมูลผู้ใช้
$sql = "SELECT id, username FROM users";
$result = $conn->query($sql);

// แสดงผลหน้าเว็บ
echo "<h2>รายชื่อผู้ใช้</h2>";

if ($result->num_rows > 0) {
    // แสดงตาราง
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Username</th></tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["id"] . "</td>";
        echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "ไม่มีผู้ใช้ในระบบ";
}

// ปิดการเชื่อมต่อ
$conn->close();
?>
