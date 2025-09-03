<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>adidas Clone</title>
  <style>
    body {
      margin: 0;
      background-color: #000;
      color: #fff;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    }
    header {
      background-color: #000;
      color: rgb(0, 132, 255);
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: relative;
      z-index: 1000;
    }
    header .logo {
      font-size: 20px;
      font-weight: bold;
    }
    nav a {
      color: rgb(255, 255, 255);
      margin-left: 20px;
      text-decoration: none;
      font-size: 16px;
    }
    nav a:hover {
      text-decoration: underline;
    }
    .icons {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .user-box {
      position: relative;
      cursor: pointer;
      z-index: 1100;
    }

    .user-box span {
      color: #fff;
      margin-left: 5px;
    }

    /* ปิด dropdown default */
    .user-box .dropdown {
      display: none;
      position: absolute;
      top: 35px;
      right: 0;
      background: #222;
      padding: 10px;
      border-radius: 8px;
      min-width: 140px;
      z-index: 1200;
    }

    /* เปิดเมื่อมี class active */
    .user-box.active .dropdown {
      display: block;
    }

    .dropdown a {
      display: block;
      color: #fff;
      text-decoration: none;
      margin: 5px 0;
    }

    .dropdown a:hover {
      background-color: #333;
      border-radius: 5px;
      padding-left: 5px;
    }

    /* ซ่อน guest / loggedIn ไว้ก่อน */
    #guest, #loggedIn {
      display: none;
    }

    /* hero section */
    .hero, .hero1, .hero2 {
      height: 85vh;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      text-align: center;
      color: #fff;
      position: relative;
      background-size: cover;
      background-position: center;
    }
    .hero { background-image: url('Blakgraw-1.jpg'); }
    .hero1 { background-image: url('Blakgraw-2.png'); }
    .hero2 { background-image: url('Blakgraw-3.png'); }
    .hero::after, .hero1::after, .hero2::after {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background-color: rgba(0, 0, 0, 0.5);
    }
    .hero h2, .hero p, .hero button,
    .hero1 h2, .hero1 p, .hero1 button,
    .hero2 h2, .hero2 p, .hero2 button {
      position: relative;
      z-index: 1;
    }

    footer {
      text-align: center;
      padding: 30px;
      background: #000;
      color: #666;
    }
  </style>
</head>   
<body>
  <header>
    <div class="logo">ADIDAS</div>
    <nav>
      <a href="ShopNIKE.php">NIKE</a>
      <a href="ShopPURMA.php">PURMA</a>
      <a href="ShopADIDAS.php">ADIDAS</a>
      <a href="ShopALL.php">ALL</a>
      <a href="ShopPomotion.html">ลดราคา</a>
    </nav>
    <div class="icons">
      <a href="#">🔍</a>
      <a href="orders.php">🛒</a>

      <!-- guest -->
      <div id="guest">
        <a href="login.php">👤 เข้าสู่ระบบ</a>
      </div>

      <!-- logged in -->
      <div id="loggedIn" class="user-box">
        👤 <span id="username"></span>
        <div class="dropdown">
          <a href="account.php">โปรไฟล์</a>
          <a href="orders.php">คำสั่งซื้อ</a>
          <a href="#" onclick="logout()">ออกจากระบบ</a>
        </div>
      </div>
    </div>
  </header>

  <section class="hero"></section>
  <h3>.</h3><h3>.</h3>
  <section class="hero1"></section>
  <h3>.</h3><h3>.</h3>
  <section class="hero2"></section>
  <h3>.</h3><h3>.</h3>

  <footer>
    <p>&copy; ร้านเสื้อผ้าอาดิดาสรวมสินค้าประสิทธิภาพ สไตล์ และนวัตกรรมตั้งแต่ปี 1949</p>
  </footer>

  <script>
    // จำลองว่า login แล้ว
    let isLoggedIn = true;
    let userName = <?= json_encode($_SESSION['username']) ?>;

    const guestBox = document.getElementById("guest");
    const loggedBox = document.getElementById("loggedIn");
    const userSpan = document.getElementById("username");

    if (isLoggedIn) {
      guestBox.style.display = "none";
      loggedBox.style.display = "block";
      userSpan.innerText = userName;
    } else {
      guestBox.style.display = "block";
      loggedBox.style.display = "none";
    }

    function logout() {
      window.location.href = "logout.php";  
    }

    // คลิกเปิด/ปิด dropdown
    const userBox = document.querySelector('.user-box');
    userBox.addEventListener('click', function (event) {
      event.stopPropagation();
      userBox.classList.toggle('active');
    });

    // ปิด dropdown เมื่อคลิกนอก
    document.body.addEventListener('click', function () {
      userBox.classList.remove('active');
    });
  </script>
</body>
</html>
