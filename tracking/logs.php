<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$shipment_id = $_GET["shipment_id"];

$sql = "SELECT * FROM shipments WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $shipment_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$shipment = mysqli_fetch_assoc($result);

if (!$shipment) {
    die("Không tìm thấy đơn hàng");
}

$log_sql = "SELECT * FROM tracking_logs 
            WHERE shipment_id = ?
            ORDER BY logged_at DESC";

$stmt = mysqli_prepare($conn, $log_sql);
mysqli_stmt_bind_param($stmt, "i", $shipment_id);
mysqli_stmt_execute($stmt);
$logs = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Lịch sử vận đơn</title>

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

        .hero-card {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            border-radius: 28px;
            padding: 34px;
            box-shadow: 0 18px 45px rgba(13, 110, 253, 0.22);
            margin-bottom: 28px;
        }

        .hero-icon {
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

        .tracking-code {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 999px;
            padding: 9px 16px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .info-card {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.07);
            margin-bottom: 28px;
        }

        .info-item {
            background: #f8f9fa;
            border-radius: 18px;
            padding: 18px;
            height: 100%;
        }

        .info-label {
            color: #6c757d;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 18px;
            font-weight: 800;
            color: #212529;
        }

        .timeline-card {
            border: 0;
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.07);
            overflow: hidden;
        }

        .timeline-header {
            padding: 24px;
            border-bottom: 1px solid #e9ecef;
            background: white;
        }

        .timeline {
            padding: 28px;
            background: white;
        }

        .timeline-item {
            position: relative;
            padding-left: 44px;
            padding-bottom: 28px;
            border-left: 3px solid #e7f1ff;
            margin-left: 14px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-dot {
            position: absolute;
            left: -15px;
            top: 0;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            box-shadow: 0 0 0 6px #e7f1ff;
        }

        .timeline-content {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 20px;
            padding: 20px;
        }

        .status-title {
            font-size: 18px;
            font-weight: 800;
            color: #212529;
            margin-bottom: 10px;
        }

        .location-badge {
            display: inline-block;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 999px;
            padding: 7px 13px;
            font-weight: 700;
            font-size: 14px;
        }

        .time-text {
            color: #6c757d;
            font-size: 14px;
            font-weight: 600;
        }

        .empty-box {
            padding: 60px 20px;
            text-align: center;
            color: #6c757d;
            background: white;
        }

        .empty-box i {
            font-size: 58px;
            color: #adb5bd;
            margin-bottom: 16px;
        }

        .btn-main {
            border-radius: 14px;
            font-weight: 800;
            padding: 12px 20px;
        }

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 18px;
            }

            .hero-card {
                padding: 24px;
            }

            .timeline {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <!-- Header -->
    <div class="hero-card">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
            <div>
                <div class="hero-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>

                <h2 class="fw-bold mb-2">Lịch sử vận đơn</h2>

                <p class="mb-3 opacity-75">
                    Theo dõi toàn bộ quá trình cập nhật trạng thái của đơn hàng.
                </p>

                <div class="tracking-code">
                    <i class="bi bi-upc-scan me-2"></i>
                    <?= htmlspecialchars($shipment["tracking_code"]) ?>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="create.php?shipment_id=<?= htmlspecialchars($shipment_id) ?>" class="btn btn-light btn-main">
                    <i class="bi bi-plus-lg me-2"></i>
                    Thêm trạng thái
                </a>

                <a href="../shipments/list.php" class="btn btn-outline-light btn-main">
                    <i class="bi bi-arrow-left me-2"></i>
                    Quay lại
                </a>
            </div>
        </div>
    </div>

    <!-- Shipment Info -->
    <div class="card info-card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Thông tin đơn hàng</h5>
                    <p class="text-muted mb-0 small">
                        Thông tin cơ bản của vận đơn đang xem.
                    </p>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="bi bi-box-seam me-1"></i>
                    Shipment
                </span>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-upc-scan me-1 text-primary"></i>
                            Mã tracking
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars($shipment["tracking_code"]) ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-person-up me-1 text-primary"></i>
                            Người gửi
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars($shipment["sender_name"]) ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="info-item">
                        <div class="info-label">
                            <i class="bi bi-person-down me-1 text-primary"></i>
                            Người nhận
                        </div>

                        <div class="info-value">
                            <?= htmlspecialchars($shipment["receiver_name"]) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tracking Logs -->
    <div class="card timeline-card">
        <div class="timeline-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Dòng thời gian vận chuyển</h5>
                    <p class="text-muted mb-0 small">
                        Trạng thái mới nhất được hiển thị ở trên cùng.
                    </p>
                </div>

                <span class="badge bg-success rounded-pill px-3 py-2">
                    <i class="bi bi-clock-history me-1"></i>
                    Tracking logs
                </span>
            </div>
        </div>

        <?php if (mysqli_num_rows($logs) > 0) { ?>
            <div class="timeline">

                <?php while ($row = mysqli_fetch_assoc($logs)) { ?>
                    <div class="timeline-item">
                        <div class="timeline-dot">
                            <i class="bi bi-check-lg"></i>
                        </div>

                        <div class="timeline-content">
                            <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mb-3">
                                <div class="status-title">
                                    <?= htmlspecialchars($row["status_update"]) ?>
                                </div>

                                <div class="time-text">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    <?= htmlspecialchars($row["logged_at"]) ?>
                                </div>
                            </div>

                            <div>
                                <span class="location-badge">
                                    <i class="bi bi-pin-map me-1"></i>
                                    <?= htmlspecialchars($row["location"]) ?>
                                </span>
                            </div>
                        </div>
                    </div>
                <?php } ?>

            </div>
        <?php } else { ?>
            <div class="empty-box">
                <div>
                    <i class="bi bi-inbox"></i>
                </div>

                <h5 class="fw-bold">Chưa có trạng thái tracking</h5>

                <p class="mb-4">
                    Vận đơn này chưa có lịch sử cập nhật trạng thái.
                </p>

                <a href="create.php?shipment_id=<?= htmlspecialchars($shipment_id) ?>" class="btn btn-primary btn-main">
                    <i class="bi bi-plus-lg me-2"></i>
                    Thêm trạng thái đầu tiên
                </a>
            </div>
        <?php } ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>