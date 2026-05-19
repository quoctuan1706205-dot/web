<?php
require_once "../auth/check_admin.php";
require_once "../config/db.php";

$id = $_GET["id"];

$sql = "DELETE FROM carrier_services WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

header("Location: list.php");
exit;