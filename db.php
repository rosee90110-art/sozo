<?php
$conn = new mysqli("localhost", "root", "", "sozo");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
