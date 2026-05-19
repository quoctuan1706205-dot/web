<?php
require_once "auth/check_login.php";
require_once "config/db.php";

$user_id = $_SESSION["user_id"];

$total_sql = "SELECT COUNT(*) AS total FROM shipments WHERE user_id = ?";
$stmt = mysqli_prepare($conn, $total_sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$total_result = mysqli_stmt_get_result($stmt);
$total = mysqli_fetch_assoc($total_result)["total"];

$pending_sql = "SELECT COUNT(*) AS total FROM shipments WHERE user_id = ? AND status = 'PENDING'";
$stmt = mysqli_prepare($conn, $pending_sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$pending_result = mysqli_stmt_get_result($stmt);
$pending = mysqli_fetch_assoc($pending_result)["total"];

$in_transit_sql = "SELECT COUNT(*) AS total FROM shipments WHERE user_id = ? AND status = 'IN_TRANSIT'";
$stmt = mysqli_prepare($conn, $in_transit_sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$in_transit_result = mysqli_stmt_get_result($stmt);
$in_transit = mysqli_fetch_assoc($in_transit_result)["total"];

$delivered_sql = "SELECT COUNT(*) AS total FROM shipments WHERE user_id = ? AND status = 'DELIVERED'";
$stmt = mysqli_prepare($conn, $delivered_sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$delivered_result = mysqli_stmt_get_result($stmt);
$delivered = mysqli_fetch_assoc($delivered_result)["total"];
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="../css/styles.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .dashboard-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 270px;
            background: linear-gradient(180deg, #0d6efd, #084298);
            color: white;
            padding: 24px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .sidebar-subtitle {
            font-size: 13px;
            opacity: 0.8;
            margin-bottom: 35px;
        }

        .sidebar a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 8px;
            font-weight: 600;
            transition: 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.18);
            color: white;
        }

        .main-content {
            margin-left: 270px;
            width: calc(100% - 270px);
            padding: 28px;
        }

        .top-card {
            background: linear-gradient(135deg, #ffffff, #eef5ff);
            border: 0;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(13, 110, 253, 0.12);
            padding: 32px;
        }

        .stat-card {
            border: 0;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
            transition: 0.2s;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.10);
        }

        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }

        .icon-total {
            background: #e7f1ff;
            color: #0d6efd;
        }

        .icon-pending {
            background: #fff3cd;
            color: #b58100;
        }

        .icon-transit {
            background: #cff4fc;
            color: #087990;
        }

        .icon-delivered {
            background: #d1e7dd;
            color: #146c43;
        }

        .action-card {
            border: 0;
            border-radius: 22px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.06);
        }

        .btn-soft-primary {
            background: #e7f1ff;
            color: #0d6efd;
            font-weight: 700;
            border: none;
        }

        .btn-soft-primary:hover {
            background: #0d6efd;
            color: white;
        }

        .btn-soft-success {
            background: #d1e7dd;
            color: #146c43;
            font-weight: 700;
            border: none;
        }

        .btn-soft-success:hover {
            background: #198754;
            color: white;
        }

        .btn-soft-warning {
            background: #fff3cd;
            color: #997404;
            font-weight: 700;
            border: none;
        }

        .btn-soft-warning:hover {
            background: #ffc107;
            color: #212529;
        }

        .btn-soft-info {
            background: #cff4fc;
            color: #087990;
            font-weight: 700;
            border: none;
        }

        .btn-soft-info:hover {
            background: #0dcaf0;
            color: #212529;
        }

        .user-avatar {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 800;
        }

        @media (max-width: 768px) {
            .dashboard-wrapper {
                display: block;
            }

            .sidebar {
                position: static;
                width: 100%;
                min-height: auto;
                border-radius: 0 0 24px 24px;
            }

            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<div class="dashboard-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <i class="bi bi-box-seam me-2"></i>
            Shipping Web
        </div>

        <div class="sidebar-subtitle">
            Hệ thống quản lý vận chuyển
        </div>

        <a href="#" class="active">
            <i class="bi bi-speedometer2"></i>
            Dashboard
        </a>

        <a href="shipments/list.php">
            <i class="bi bi-truck"></i>
            Quản lý đơn hàng
        </a>

        <a href="shipments/create.php">
            <i class="bi bi-plus-circle"></i>
            Tạo đơn mới
        </a>

        <?php if ($_SESSION["role"] == "ADMIN") { ?>
            <a href="carriers/list.php">
                <i class="bi bi-building"></i>
                Quản lý hãng vận chuyển
            </a>

            <a href="carrier_services/list.php">
                <i class="bi bi-box-seam"></i>
                Quản lý dịch vụ vận chuyển
            </a>
        <?php } ?>

        <a href="auth/logout.php" class="mt-4">
            <i class="bi bi-box-arrow-right"></i>
            Đăng xuất
        </a>
    </aside>

    <!-- Main -->
    <main class="main-content">

        <!-- Header -->
        <div class="top-card mb-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
                <div>
                    <p class="text-primary fw-bold mb-2">
                        <i class="bi bi-house-door me-1"></i>
                        Trang tổng quan
                    </p>

                    <h2 class="fw-bold mb-2">
                        Xin chào, <?= htmlspecialchars($_SESSION["full_name"]) ?>
                    </h2>

                    <p class="text-muted mb-0">
                        Theo dõi nhanh tình trạng đơn hàng và quản lý vận chuyển của bạn.
                    </p>
                </div>

                <div class="user-avatar">
                    <?= strtoupper(substr($_SESSION["full_name"], 0, 1)) ?>
                </div>
            </div>
        </div>

        <!-- Stats -->
        <div class="row g-4 mb-4">

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-semibold mb-1">Tổng đơn</p>
                                <h2 class="fw-bold mb-0"><?= $total ?></h2>
                            </div>

                            <div class="stat-icon icon-total">
                                <i class="bi bi-clipboard-data"></i>
                            </div>
                        </div>

                        <p class="text-muted mt-3 mb-0 small">
                            Tất cả đơn hàng của bạn
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-semibold mb-1">Chờ xử lý</p>
                                <h2 class="fw-bold mb-0"><?= $pending ?></h2>
                            </div>

                            <div class="stat-icon icon-pending">
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                        </div>

                        <p class="text-muted mt-3 mb-0 small">
                            Đơn đang chờ được xử lý
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-semibold mb-1">Đang vận chuyển</p>
                                <h2 class="fw-bold mb-0"><?= $in_transit ?></h2>
                            </div>

                            <div class="stat-icon icon-transit">
                                <i class="bi bi-truck"></i>
                            </div>
                        </div>

                        <p class="text-muted mt-3 mb-0 small">
                            Đơn đang trên đường giao
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 col-xl-3">
                <div class="card stat-card h-100">
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <p class="text-muted fw-semibold mb-1">Đã giao</p>
                                <h2 class="fw-bold mb-0"><?= $delivered ?></h2>
                            </div>

                            <div class="stat-icon icon-delivered">
                                <i class="bi bi-check2-circle"></i>
                            </div>
                        </div>

                        <p class="text-muted mt-3 mb-0 small">
                            Đơn đã hoàn tất giao hàng
                        </p>
                    </div>
                </div>
            </div>

        </div>

        <!-- Actions -->
        <div class="card action-card">
            <div class="card-body p-4">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                    <div>
                        <h4 class="fw-bold mb-1">Thao tác nhanh</h4>
                        <p class="text-muted mb-0">
                            Chọn chức năng bạn muốn sử dụng.
                        </p>
                    </div>
                </div>

                <div class="row g-3">

                    <div class="col-md-6 col-xl-3">
                        <a href="shipments/list.php" class="btn btn-soft-primary w-100 py-3 rounded-4">
                            <i class="bi bi-list-ul me-2"></i>
                            Quản lý đơn hàng
                        </a>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <a href="shipments/create.php" class="btn btn-soft-success w-100 py-3 rounded-4">
                            <i class="bi bi-plus-lg me-2"></i>
                            Tạo đơn mới
                        </a>
                    </div>

                    <?php if ($_SESSION["role"] == "ADMIN") { ?>
                        <div class="col-md-6 col-xl-3">
                            <a href="carriers/list.php" class="btn btn-soft-warning w-100 py-3 rounded-4">
                                <i class="bi bi-building me-2"></i>
                                Quản lý hãng vận chuyển
                            </a>
                        </div>

                        <div class="col-md-6 col-xl-3">
                            <a href="carrier_services/list.php" class="btn btn-soft-info w-100 py-3 rounded-4">
                                <i class="bi bi-box-seam me-2"></i>
                                Quản lý dịch vụ vận chuyển
                            </a>
                        </div>
                    <?php } ?>

                </div>
            </div>
        </div>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>