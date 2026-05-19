<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];
$id = $_GET["id"];

if ($role == "ADMIN") {
    $sql = "DELETE FROM shipments WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
} else {
    $sql = "DELETE FROM shipments WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
}

mysqli_stmt_execute($stmt);

header("Location: list.php");
exit;