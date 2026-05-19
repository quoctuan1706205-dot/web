<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

if ($role == "ADMIN") {
    $sql = "SELECT shipments.*, users.full_name,
                   carrier_services.service_name,
                   carriers.name AS carrier_name
            FROM shipments
            JOIN users ON shipments.user_id = users.id
            JOIN carrier_services ON shipments.carrier_service_id = carrier_services.id
            JOIN carriers ON carrier_services.carrier_id = carriers.id
            ORDER BY shipments.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
} else {
    $sql = "SELECT shipments.*, users.full_name,
                   carrier_services.service_name,
                   carriers.name AS carrier_name
            FROM shipments
            JOIN users ON shipments.user_id = users.id
            JOIN carrier_services ON shipments.carrier_service_id = carrier_services.id
            JOIN carriers ON carrier_services.carrier_id = carriers.id
            WHERE shipments.user_id = ?
            ORDER BY shipments.id DESC";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>  

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách đơn hàng</title>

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

        .page-wrapper {
            padding: 32px;
        }

        .page-header {
            background: linear-gradient(135deg, #ffffff, #eef5ff);
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 12px 35px rgba(13, 110, 253, 0.12);
            margin-bottom: 28px;
        }

        .page-title {
            font-weight: 800;
            color: #1f2937;
        }

        .page-subtitle {
            color: #6c757d;
            margin-bottom: 0;
        }

        .table-card {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.07);
        }

        .table thead th {
            background: #f8f9fa;
            color: #495057;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 16px;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 16px;
            vertical-align: middle;
            white-space: nowrap;
        }

        .tracking-code {
            font-weight: 800;
            color: #0d6efd;
            background: #e7f1ff;
            padding: 6px 10px;
            border-radius: 10px;
            display: inline-block;
        }

        .carrier-badge {
            background: #f1f3f5;
            color: #343a40;
            font-weight: 700;
            padding: 7px 10px;
            border-radius: 10px;
            display: inline-block;
        }

        .type-badge {
            background: #fff3cd;
            color: #997404;
            font-weight: 700;
            padding: 7px 10px;
            border-radius: 10px;
            display: inline-block;
        }

        .empty-box {
            padding: 55px 20px;
            text-align: center;
            color: #6c757d;
        }

        .empty-box i {
            font-size: 54px;
            color: #adb5bd;
            margin-bottom: 15px;
        }

        .action-buttons .btn {
            border-radius: 10px;
            font-weight: 700;
        }

        .btn-main {
            border-radius: 14px;
            font-weight: 700;
            padding: 11px 18px;
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 18px;
            }

            .page-header {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- Header -->
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <p class="text-primary fw-bold mb-2">
                    <i class="bi bi-truck me-1"></i>
                    Quản lý vận chuyển
                </p>

                <h2 class="page-title mb-2">Danh sách đơn hàng</h2>

                <p class="page-subtitle">
                    Theo dõi, chỉnh sửa và quản lý toàn bộ đơn hàng của bạn.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="create.php" class="btn btn-success btn-main">
                    <i class="bi bi-plus-lg me-2"></i>
                    Tạo đơn hàng
                </a>

                <a href="search.php" class="btn btn-primary btn-main">
                    <i class="bi bi-search me-2"></i>
                    Tìm kiếm / Lọc
                </a>
                
                <a href="../dashboard.php" class="btn btn-outline-secondary btn-main">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card table-card">
        <div class="card-body p-0">

            <div class="d-flex justify-content-between align-items-center p-4 border-bottom">
                <div>
                    <h5 class="fw-bold mb-1">Bảng đơn hàng</h5>
                    <p class="text-muted mb-0 small">
                        Danh sách được sắp xếp theo đơn mới nhất.
                    </p>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="bi bi-list-ul me-1"></i>
                    Danh sách
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Mã tracking</th>
                            <th>Người gửi</th>
                            <th>Người nhận</th>
                            <th>Hãng</th>
                            <th>Dịch vụ</th>
                            <th>Loại</th>
                            <th>Trạng thái</th>
                            <th>Ngày tạo</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($result)) { ?>

                            <?php
                                $status = $row["status"];

                                if ($status == "PENDING") {
                                    $statusClass = "bg-warning text-dark";
                                    $statusText = "Chờ xử lý";
                                    $statusIcon = "bi-hourglass-split";
                                } elseif ($status == "IN_TRANSIT") {
                                    $statusClass = "bg-info text-dark";
                                    $statusText = "Đang vận chuyển";
                                    $statusIcon = "bi-truck";
                                } elseif ($status == "DELIVERED") {
                                    $statusClass = "bg-success";
                                    $statusText = "Đã giao";
                                    $statusIcon = "bi-check-circle";
                                } else {
                                    $statusClass = "bg-secondary";
                                    $statusText = $status;
                                    $statusIcon = "bi-question-circle";
                                }
                            ?>

                            <tr>
                                <td class="fw-bold text-muted">
                                    #<?= $row["id"] ?>
                                </td>

                                <td>
                                    <span class="tracking-code">
                                        <?= htmlspecialchars($row["tracking_code"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <i class="bi bi-person-up me-1 text-muted"></i>
                                        <?= htmlspecialchars($row["sender_name"]) ?>
                                    </div>
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        <i class="bi bi-person-down me-1 text-muted"></i>
                                        <?= htmlspecialchars($row["receiver_name"]) ?>
                                    </div>
                                </td>

                                <td>
                                    <span class="carrier-badge">
                                        <i class="bi bi-building me-1"></i>
                                        <?= htmlspecialchars($row["carrier_name"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($row["service_name"]) ?>
                                </td>

                                <td>
                                    <span class="type-badge">
                                        <?= htmlspecialchars($row["type"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <span class="badge <?= $statusClass ?> rounded-pill px-3 py-2">
                                        <i class="bi <?= $statusIcon ?> me-1"></i>
                                        <?= htmlspecialchars($statusText) ?>
                                    </span>
                                </td>

                                <td class="text-muted">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= htmlspecialchars($row["created_at"]) ?>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2 action-buttons">
                                        <a href="../tracking/logs.php?shipment_id=<?= $row["id"] ?>" 
                                           class="btn btn-info btn-sm text-white">
                                            <i class="bi bi-geo-alt me-1"></i>
                                            Tracking
                                        </a>

                                        <a href="edit.php?id=<?= $row["id"] ?>" 
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Sửa
                                        </a>

                                        <a href="delete.php?id=<?= $row["id"] ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Bạn chắc chắn muốn xóa đơn này?')">
                                            <i class="bi bi-trash me-1"></i>
                                            Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="10">
                                <div class="empty-box">
                                    <div>
                                        <i class="bi bi-inbox"></i>
                                    </div>

                                    <h5 class="fw-bold">Chưa có đơn hàng nào</h5>

                                    <p class="mb-3">
                                        Bạn chưa tạo đơn hàng nào trong hệ thống.
                                    </p>

                                    <a href="create.php" class="btn btn-primary rounded-4 px-4">
                                        <i class="bi bi-plus-lg me-2"></i>
                                        Tạo đơn hàng đầu tiên
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>