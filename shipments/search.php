<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];

$search = $_GET["search"] ?? "";
$status = $_GET["status"] ?? "";

$where = [];
$params = [];
$types = "";

if ($role != "ADMIN") {
    $where[] = "shipments.user_id = ?";
    $params[] = $user_id;
    $types .= "i";
}

if ($search != "") {
    $where[] = "shipments.tracking_code LIKE ?";
    $params[] = "%" . $search . "%";
    $types .= "s";
}

if ($status != "") {
    $where[] = "shipments.status = ?";
    $params[] = $status;
    $types .= "s";
}

$where_sql = "";

if (count($where) > 0) {
    $where_sql = "WHERE " . implode(" AND ", $where);
}

$limit = 5;

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) AS total
              FROM shipments
              $where_sql";

$stmt = mysqli_prepare($conn, $count_sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$count_result = mysqli_stmt_get_result($stmt);
$total_rows = mysqli_fetch_assoc($count_result)["total"];

$total_pages = ceil($total_rows / $limit);

$sql = "SELECT shipments.*,
               users.full_name,
               carrier_services.service_name,
               carriers.name AS carrier_name
        FROM shipments
        JOIN users ON shipments.user_id = users.id
        JOIN carrier_services ON shipments.carrier_service_id = carrier_services.id
        JOIN carriers ON carrier_services.carrier_id = carriers.id
        $where_sql
        ORDER BY shipments.id DESC
        LIMIT ? OFFSET ?";

$stmt = mysqli_prepare($conn, $sql);

$final_params = $params;
$final_params[] = $limit;
$final_params[] = $offset;

$final_types = $types . "ii";

mysqli_stmt_bind_param($stmt, $final_types, ...$final_params);

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tìm kiếm đơn hàng</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            border-radius: 28px;
            padding: 34px;
            box-shadow: 0 18px 45px rgba(13, 110, 253, 0.22);
            margin-bottom: 28px;
        }

        .header-icon {
            width: 62px;
            height: 62px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 18px;
        }

        .btn-main {
            border-radius: 14px;
            font-weight: 800;
            padding: 12px 20px;
        }

        .filter-card {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.07);
            margin-bottom: 28px;
        }

        .filter-card-header {
            background: linear-gradient(135deg, #ffffff, #eef5ff);
            padding: 24px;
            border-bottom: 1px solid #e9ecef;
        }

        .filter-card-body {
            background: white;
            padding: 26px;
        }

        .form-label {
            font-weight: 700;
            color: #343a40;
            margin-bottom: 8px;
        }

        .form-control,
        .form-select {
            border-radius: 14px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus,
        .form-select:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
            border-color: #0d6efd;
        }

        .result-summary {
            background: #e7f1ff;
            color: #0d6efd;
            border: 1px solid #cfe2ff;
            border-radius: 18px;
            padding: 18px 20px;
            margin-bottom: 28px;
            font-weight: 700;
        }

        .table-card {
            border: 0;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.07);
        }

        .table-card-header {
            background: white;
            padding: 24px;
            border-bottom: 1px solid #e9ecef;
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
            padding: 7px 12px;
            border-radius: 999px;
            display: inline-block;
            letter-spacing: 0.3px;
        }

        .carrier-badge {
            background: #f1f3f5;
            color: #343a40;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 999px;
            display: inline-block;
        }

        .type-badge {
            background: #fff3cd;
            color: #997404;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 999px;
            display: inline-block;
        }

        .user-badge {
            background: #f8f9fa;
            color: #495057;
            font-weight: 700;
            padding: 7px 11px;
            border-radius: 999px;
            display: inline-block;
            border: 1px solid #e9ecef;
        }

        .action-buttons .btn {
            border-radius: 10px;
            font-weight: 700;
        }

        .empty-box {
            padding: 60px 20px;
            text-align: center;
            color: #6c757d;
        }

        .empty-box i {
            font-size: 58px;
            color: #adb5bd;
            margin-bottom: 16px;
        }

        .pagination .page-link {
            border-radius: 12px;
            margin: 0 4px;
            font-weight: 700;
            color: #0d6efd;
        }

        .pagination .page-item.active .page-link {
            background: #0d6efd;
            border-color: #0d6efd;
            color: white;
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 18px;
            }

            .page-header {
                padding: 24px;
            }

            .filter-card-body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- Header -->
    <div class="page-header">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div>
                <div class="header-icon">
                    <i class="bi bi-search"></i>
                </div>

                <h2 class="fw-bold mb-2">Tìm kiếm / Lọc đơn hàng</h2>

                <p class="mb-0 opacity-75">
                    Tìm đơn hàng theo mã tracking, trạng thái và xem kết quả theo từng trang.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="list.php" class="btn btn-outline-light btn-main">
                    <i class="bi bi-arrow-left me-2"></i>
                    Quay lại danh sách
                </a>

                <a href="../dashboard.php" class="btn btn-light btn-main">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Filter Form -->
    <div class="card filter-card">
        <div class="filter-card-header">
            <h5 class="fw-bold mb-1">
                <i class="bi bi-funnel text-primary me-1"></i>
                Bộ lọc đơn hàng
            </h5>

            <p class="text-muted mb-0 small">
                Nhập mã tracking hoặc chọn trạng thái để lọc danh sách đơn hàng.
            </p>
        </div>

        <div class="filter-card-body">
            <form method="GET">
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">
                            <i class="bi bi-upc-scan me-1 text-primary"></i>
                            Mã tracking
                        </label>

                        <input 
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Tìm theo mã tracking"
                            value="<?= htmlspecialchars($search) ?>"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            <i class="bi bi-tags me-1 text-primary"></i>
                            Trạng thái
                        </label>

                        <select name="status" class="form-select">
                            <option value="">-- Tất cả trạng thái --</option>
                            <option value="PENDING" <?= $status == "PENDING" ? "selected" : "" ?>>PENDING</option>
                            <option value="PICKED_UP" <?= $status == "PICKED_UP" ? "selected" : "" ?>>PICKED_UP</option>
                            <option value="IN_TRANSIT" <?= $status == "IN_TRANSIT" ? "selected" : "" ?>>IN_TRANSIT</option>
                            <option value="DELIVERED" <?= $status == "DELIVERED" ? "selected" : "" ?>>DELIVERED</option>
                            <option value="CANCELLED" <?= $status == "CANCELLED" ? "selected" : "" ?>>CANCELLED</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary btn-main w-100" type="submit">
                            <i class="bi bi-search me-2"></i>
                            Tìm kiếm
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="search.php" class="btn btn-outline-secondary btn-main w-100">
                            <i class="bi bi-arrow-clockwise me-2"></i>
                            Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Result Summary -->
    <div class="result-summary">
        <i class="bi bi-clipboard-data me-2"></i>
        Tìm thấy <strong><?= htmlspecialchars($total_rows) ?></strong> đơn hàng
        <?php if ($total_pages > 0) { ?>
            <span class="ms-2 text-muted">
                - Trang <?= htmlspecialchars($page) ?> / <?= htmlspecialchars($total_pages) ?>
            </span>
        <?php } ?>
    </div>

    <!-- Table -->
    <div class="card table-card">
        <div class="table-card-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Kết quả tìm kiếm</h5>
                    <p class="text-muted mb-0 small">
                        Danh sách đơn hàng phù hợp với bộ lọc hiện tại.
                    </p>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="bi bi-list-ul me-1"></i>
                    Search results
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Người tạo</th>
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
                                    $row_status = $row["status"];

                                    if ($row_status == "PENDING") {
                                        $statusClass = "bg-warning text-dark";
                                        $statusText = "Chờ xử lý";
                                        $statusIcon = "bi-hourglass-split";
                                    } elseif ($row_status == "PICKED_UP") {
                                        $statusClass = "bg-primary";
                                        $statusText = "Đã lấy hàng";
                                        $statusIcon = "bi-box-seam";
                                    } elseif ($row_status == "IN_TRANSIT") {
                                        $statusClass = "bg-info text-dark";
                                        $statusText = "Đang vận chuyển";
                                        $statusIcon = "bi-truck";
                                    } elseif ($row_status == "DELIVERED") {
                                        $statusClass = "bg-success";
                                        $statusText = "Đã giao";
                                        $statusIcon = "bi-check-circle";
                                    } elseif ($row_status == "CANCELLED") {
                                        $statusClass = "bg-danger";
                                        $statusText = "Đã hủy";
                                        $statusIcon = "bi-x-circle";
                                    } else {
                                        $statusClass = "bg-secondary";
                                        $statusText = $row_status;
                                        $statusIcon = "bi-question-circle";
                                    }
                                ?>

                                <tr>
                                    <td class="fw-bold text-muted">
                                        #<?= htmlspecialchars($row["id"]) ?>
                                    </td>

                                    <td>
                                        <span class="user-badge">
                                            <i class="bi bi-person me-1"></i>
                                            <?= htmlspecialchars($row["full_name"]) ?>
                                        </span>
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
                                            <a href="../tracking/logs.php?shipment_id=<?= htmlspecialchars($row["id"]) ?>" 
                                               class="btn btn-info btn-sm text-white">
                                                <i class="bi bi-geo-alt me-1"></i>
                                                Tracking
                                            </a>

                                            <a href="edit.php?id=<?= htmlspecialchars($row["id"]) ?>" 
                                               class="btn btn-warning btn-sm">
                                                <i class="bi bi-pencil-square me-1"></i>
                                                Sửa
                                            </a>
                                        </div>
                                    </td>
                                </tr>

                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="11">
                                    <div class="empty-box">
                                        <div>
                                            <i class="bi bi-inbox"></i>
                                        </div>

                                        <h5 class="fw-bold">Không tìm thấy đơn hàng</h5>

                                        <p class="mb-4">
                                            Không có đơn hàng nào phù hợp với điều kiện tìm kiếm hiện tại.
                                        </p>

                                        <a href="search.php" class="btn btn-primary btn-main">
                                            <i class="bi bi-arrow-clockwise me-2"></i>
                                            Xóa bộ lọc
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

    <!-- Pagination -->
    <?php if ($total_pages > 1) { ?>
        <nav class="mt-4">
            <ul class="pagination justify-content-center flex-wrap">
                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <li class="page-item <?= $page == $i ? "active" : "" ?>">
                        <a class="page-link"
                           href="?page=<?= $i ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    <?php } ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>