<?php
session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: /shipping_web/auth/login.php");
    exit;
}
?>