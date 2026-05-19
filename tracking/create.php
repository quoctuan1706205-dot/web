<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$shipment_id = $_GET["shipment_id"];
$message = "";

$check_sql = "SELECT * FROM shipments WHERE id = ? AND user_id = ?";
$stmt = mysqli_prepare($conn, $check_sql);
mysqli_stmt_bind_param($stmt, "ii", $shipment_id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$shipment = mysqli_fetch_assoc($result);

if (!$shipment) {
    die("Không tìm thấy đơn hàng");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $status_update = trim($_POST["status_update"]);
    $location = trim($_POST["location"]);

    if ($status_update == "") {
        $message = "Vui lòng nhập trạng thái";
    } else {
        $sql = "INSERT INTO tracking_logs (shipment_id, status_update, location)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iss", $shipment_id, $status_update, $location);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: logs.php?shipment_id=" . $shipment_id);
            exit;
        } else {
            $message = "Thêm trạng thái thất bại";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm trạng thái vận đơn</title>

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
            background: linear-gradient(135deg, #eef5ff, #f8f9fa);
            font-family: Arial, sans-serif;
        }

        .page-wrapper {
            min-height: 100vh;
            padding: 30px 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tracking-card {
            width: 100%;
            max-width: 760px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(13, 110, 253, 0.15);
        }

        .tracking-header {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 34px;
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

        .tracking-body {
            background: white;
            padding: 34px;
        }

        .tracking-code-box {
            background: #e7f1ff;
            border: 1px solid #cfe2ff;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 24px;
        }

        .tracking-code {
            display: inline-block;
            background: white;
            color: #0d6efd;
            border: 1px solid #cfe2ff;
            border-radius: 14px;
            padding: 8px 14px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .form-label {
            font-weight: 700;
            color: #343a40;
            margin-bottom: 8px;
        }

        .form-control {
            border-radius: 14px;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
            border-color: #0d6efd;
        }

        .suggest-box {
            background: #f8f9fa;
            border: 1px dashed #ced4da;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 24px;
        }

        .suggest-item {
            display: inline-block;
            background: #ffffff;
            color: #495057;
            border: 1px solid #dee2e6;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 600;
            margin: 4px;
        }

        .btn-submit {
            border-radius: 14px;
            padding: 12px 24px;
            font-weight: 800;
        }

        .btn-back {
            border-radius: 14px;
            padding: 12px 24px;
            font-weight: 800;
        }

        @media (max-width: 576px) {
            .tracking-header {
                padding: 24px;
            }

            .tracking-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="card tracking-card">

        <!-- Header -->
        <div class="tracking-header">
            <div class="header-icon">
                <i class="bi bi-geo-alt"></i>
            </div>

            <h2 class="fw-bold mb-2">Thêm trạng thái vận đơn</h2>

            <p class="mb-0 opacity-75">
                Cập nhật tiến trình vận chuyển cho đơn hàng của bạn.
            </p>
        </div>

        <!-- Body -->
        <div class="tracking-body">

            <!-- Tracking Code -->
            <div class="tracking-code-box">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="fw-bold text-dark mb-1">
                            <i class="bi bi-upc-scan me-1 text-primary"></i>
                            Mã tracking
                        </div>

                        <div class="text-muted small">
                            Trạng thái mới sẽ được thêm vào mã vận đơn này.
                        </div>
                    </div>

                    <div class="tracking-code">
                        <?= htmlspecialchars($shipment["tracking_code"]) ?>
                    </div>
                </div>
            </div>

            <?php if ($message != "") { ?>
                <div class="alert alert-danger rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php } ?>

            <!-- Suggest -->
            <div class="suggest-box">
                <div class="fw-bold mb-2">
                    <i class="bi bi-lightbulb text-warning me-1"></i>
                    Gợi ý trạng thái
                </div>

                <div class="text-muted small mb-2">
                    Bạn có thể nhập các trạng thái như:
                </div>

                <div>
                    <span class="suggest-item">Đã lấy hàng</span>
                    <span class="suggest-item">Đang vận chuyển</span>
                    <span class="suggest-item">Đã đến kho</span>
                    <span class="suggest-item">Đang giao hàng</span>
                    <span class="suggest-item">Giao hàng thành công</span>
                </div>
            </div>

            <!-- Form -->
            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-clipboard-check me-1 text-primary"></i>
                        Trạng thái cập nhật
                    </label>

                    <input 
                        type="text" 
                        name="status_update" 
                        class="form-control"
                        placeholder="Ví dụ: Đã lấy hàng"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-pin-map me-1 text-primary"></i>
                        Địa điểm
                    </label>

                    <input 
                        type="text" 
                        name="location" 
                        class="form-control"
                        placeholder="Ví dụ: Hà Nội"
                    >
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="bi bi-check2-circle me-2"></i>
                        Lưu trạng thái
                    </button>

                    <a href="logs.php?shipment_id=<?= htmlspecialchars($shipment_id) ?>" class="btn btn-outline-secondary btn-back">
                        <i class="bi bi-arrow-left me-2"></i>
                        Quay lại tracking
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>