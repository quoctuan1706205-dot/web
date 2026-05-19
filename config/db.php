<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "shipping_db";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Kết nối database thất bại: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>