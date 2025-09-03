<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["fullname"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirm = $_POST["confirm-password"];

    if ($password !== $confirm) {
        $error = "รหัสผ่านไม่ตรงกัน";
    } else {
        // เช็คว่ามี username ซ้ำไหม
        $check = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $check->bind_param("s", $username);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "ชื่อผู้ใช้นี้มีอยู่แล้ว";
        } else {
            // เข้ารหัสรหัสผ่านก่อนเก็บ
            $hashed_password = $password; // ไม่เข้ารหัส (ชั่วคราว)

            $stmt = $conn->prepare("INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $fullname, $email, $username, $hashed_password);

            if ($stmt->execute()) {
                $success = "สมัครสมาชิกสำเร็จ! <a href='login.php'>เข้าสู่ระบบ</a>";
            } else {
                $error = "เกิดข้อผิดพลาด: " . $stmt->error;
            }

            $stmt->close();
        }

        $check->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>สมัครสมาชิก</title>
  <style>
    /* โค้ด CSS เหมือนเดิม */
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
    .register-container {
      background-color: #1c1c1c;
      padding: 40px;
      border-radius: 10px;
      width: 100%;
      max-width: 450px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
    }
    .register-container h2 {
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
    .btn-register {
      width: 100%;
      padding: 12px;
      background-color: #28a745;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background 0.3s;
    }
    .btn-register:hover {
      background-color: #218838;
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
   <a href="index.html">Blak</a>
</div>

<div class="register-container">
  <h2>สมัครสมาชิก</h2>

  <?php if (isset($error)) : ?>
    <p style="color: red; text-align: center;"><?= htmlspecialchars($error) ?></p>
  <?php elseif (isset($success)) : ?>
    <p style="color: lightgreen; text-align: center;"><?= $success ?></p>
  <?php endif; ?>

  <form method="post" action="">
    <div class="form-group">
      <label for="fullname">ชื่อ-นามสกุล</label>
      <input type="text" id="fullname" name="fullname" required />
    </div>

    <div class="form-group">
      <label for="email">อีเมล</label>
      <input type="email" id="email" name="email" required />
    </div>

    <div class="form-group">
      <label for="username">ชื่อผู้ใช้</label>
      <input type="text" id="username" name="username" required />
    </div>

    <div class="form-group">
      <label for="password">รหัสผ่าน</label>
      <input type="password" id="password" name="password" required />
    </div>

    <div class="form-group">
      <label for="confirm-password">ยืนยันรหัสผ่าน</label>
      <input type="password" id="confirm-password" name="confirm-password" required />
    </div>

    <button type="submit" class="btn-register">สมัครสมาชิก</button>

    <div class="form-footer">
      มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบ</a>
    </div>
  </form>
</div>
</body>
</html>
