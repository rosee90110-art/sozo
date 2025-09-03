<?php
session_start();

// เชื่อมต่อฐานข้อมูล
$conn = new mysqli("localhost", "root", "", "sozo");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = "กรุณากรอกชื่อผู้ใช้และรหัสผ่าน";
    } else {
        $sql = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("s", $username);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            // ตรวจสอบรหัสผ่าน (ถ้าเข้ารหัสไว้ใช้ password_verify แทน)
            if ($user && $password === $user['password']) {
    $_SESSION['username'] = $user['username'];
    header("Location: index.php"); // รีไดเรคไปหน้า index.php
exit();
            } else {
                $error = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
            }

            $stmt->close();
        } else {
            $error = "เกิดข้อผิดพลาดในการเตรียมคำสั่ง SQL";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>เข้าสู่ระบบ</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: Arial, sans-serif;
    }

    body {
      background: linear-gradient(to bottom, #000000, #333333);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
    }

    .login-container {
      background-color: #1c1c1c;
      padding: 40px;
      border-radius: 10px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    }

    .login-container h2 {
      text-align: center;
      margin-bottom: 30px;
    }

    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
    }

    .form-group input {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 6px;
      font-size: 16px;
    }

    .btn-login {
      width: 100%;
      padding: 12px;
      background-color: #0071e3;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }

    .btn-login:hover {
      background-color: #005bb5;
    }

    .form-footer {
      text-align: center;
      margin-top: 20px;
      font-size: 14px;
    }

    .form-footer a {
      color: #00aaff;
      text-decoration: none;
    }

    .form-footer a:hover {
      text-decoration: underline;
    }

    .container {
      position: absolute;
      top: 0;
      left: 0;
      padding: 10px;
    }
  </style>
</head>
<body>
<div class="container">
   <a href="index.php">Blak</a>
</div>
<div class="login-container">
  <h2>เข้าสู่ระบบ</h2>

  <?php if (isset($error)) : ?>
    <p style="color: red; text-align: center; margin-bottom: 15px;">
      <?= htmlspecialchars($error) ?>
    </p>
  <?php endif; ?>

  <form method="post" action="">
    <div class="form-group">
      <label for="username">ชื่อผู้ใช้</label>
      <input type="text" id="username" name="username" required />
    </div>

    <div class="form-group">
      <label for="password">รหัสผ่าน</label>
      <input type="password" id="password" name="password" required />
    </div>

    <button type="submit" class="btn-login">เข้าสู่ระบบ</button>

    <div class="form-footer">
      ยังไม่มีบัญชี? <a href="register.php">สมัครสมาชิก</a>
    </div>
  </form>
</div>
</body>
</html>
