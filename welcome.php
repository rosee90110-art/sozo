<?php
session_start();
if (!isset($_SESSION["userid"])) {
    header("Location: login.php");
    exit();
}
?>

<h2>ยินดีต้อนรับ, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</h2>
<a href="logout.php">ออกจากระบบ</a>