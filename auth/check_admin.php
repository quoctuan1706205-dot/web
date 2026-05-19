<?php
require_once "check_login.php";

if ($_SESSION["role"] != "ADMIN") {
    die("Bạn không có quyền truy cập trang này");
}
?>