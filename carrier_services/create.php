<?php
require_once "../auth/check_admin.php";
require_once "../config/db.php";

$message = "";

$carriers = mysqli_query($conn, "SELECT * FROM carriers WHERE status = 'ACTIVE'");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $carrier_id = $_POST["carrier_id"];
    $service_code = trim($_POST["service_code"]);
    $service_name = trim($_POST["service_name"]);

    if ($service_code == "" || $service_name == "") {
        $message = "Vui lòng nhập đầy đủ thông tin";
    } else {
        $sql = "INSERT INTO carrier_services (carrier_id, service_code, service_name)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "iss", $carrier_id, $service_code, $service_name);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: list.php");
            exit;
        } else {
            $message = "Thêm dịch vụ thất bại";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm dịch vụ vận chuyển</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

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

        .service-card {
            width: 100%;
            max-width: 820px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(13, 110, 253, 0.15);
        }

        .service-header {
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

        .service-body {
            background: white;
            padding: 34px;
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

        .info-box {
            background: #f8f9fa;
            border: 1px dashed #ced4da;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 26px;
        }

        .suggest-box {
            background: #eef5ff;
            border: 1px solid #cfe2ff;
            border-radius: 18px;
            padding: 18px;
            margin-top: 6px;
        }

        .suggest-item {
            display: inline-block;
            background: white;
            color: #0d6efd;
            border: 1px solid #cfe2ff;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 700;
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
            .service-header {
                padding: 24px;
            }

            .service-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="card service-card">

        <!-- Header -->
        <div class="service-header">
            <div class="header-icon">
                <i class="bi bi-truck"></i>
            </div>

            <h2 class="fw-bold mb-2">Thêm dịch vụ vận chuyển</h2>

            <p class="mb-0 opacity-75">
                Tạo dịch vụ vận chuyển mới cho các hãng đang hoạt động trong hệ thống.
            </p>
        </div>

        <!-- Body -->
        <div class="service-body">

            <div class="info-box">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>

                    <div>
                        <div class="fw-bold mb-1">Thông tin dịch vụ</div>
                        <div class="text-muted">
                            Chỉ các hãng vận chuyển có trạng thái <b>ACTIVE</b> mới xuất hiện trong danh sách chọn.
                        </div>
                    </div>
                </div>
            </div>

            <?php if ($message != "") { ?>
                <div class="alert alert-danger rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-building me-1 text-primary"></i>
                        Hãng vận chuyển
                    </label>

                    <select name="carrier_id" class="form-select">
                        <?php if (mysqli_num_rows($carriers) > 0) { ?>
                            <?php while ($carrier = mysqli_fetch_assoc($carriers)) { ?>
                                <option value="<?= htmlspecialchars($carrier["id"]) ?>">
                                    <?= htmlspecialchars($carrier["name"]) ?>
                                </option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value="">Chưa có hãng vận chuyển đang hoạt động</option>
                        <?php } ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-upc-scan me-1 text-primary"></i>
                        Mã dịch vụ
                    </label>

                    <input 
                        type="text" 
                        name="service_code" 
                        class="form-control"
                        placeholder="Ví dụ: EXPRESS, STANDARD, ECONOMY..."
                    >

                    <div class="suggest-box">
                        <div class="fw-bold mb-2">
                            <i class="bi bi-lightbulb text-warning me-1"></i>
                            Gợi ý mã dịch vụ
                        </div>

                        <span class="suggest-item">EXPRESS</span>
                        <span class="suggest-item">STANDARD</span>
                        <span class="suggest-item">SAME_DAY</span>
                        <span class="suggest-item">ECONOMY</span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-box-seam me-1 text-primary"></i>
                        Tên dịch vụ
                    </label>

                    <input 
                        type="text" 
                        name="service_name" 
                        class="form-control"
                        placeholder="Ví dụ: Chuyển phát nhanh, Giao hàng tiết kiệm..."
                    >
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="bi bi-check2-circle me-2"></i>
                        Thêm dịch vụ
                    </button>

                    <a href="list.php" class="btn btn-outline-secondary btn-back">
                        <i class="bi bi-arrow-left me-2"></i>
                        Quay lại danh sách
                    </a>
                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>