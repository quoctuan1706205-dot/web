<?php
require_once "../auth/check_admin.php";
require_once "../config/db.php";

$id = $_GET["id"];

$stmt = mysqli_prepare($conn, "SELECT * FROM carrier_services WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$service = mysqli_fetch_assoc($result);

if (!$service) {
    die("Không tìm thấy dịch vụ");
}

$carriers = mysqli_query($conn, "SELECT * FROM carriers WHERE status = 'ACTIVE'");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $carrier_id = $_POST["carrier_id"];
    $service_code = trim($_POST["service_code"]);
    $service_name = trim($_POST["service_name"]);

    $sql = "UPDATE carrier_services
            SET carrier_id = ?, service_code = ?, service_name = ?
            WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issi", $carrier_id, $service_code, $service_name, $id);
    mysqli_stmt_execute($stmt);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa dịch vụ vận chuyển</title>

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

        .current-box {
            background: #eef5ff;
            border: 1px solid #cfe2ff;
            border-radius: 18px;
            padding: 18px;
            margin-bottom: 26px;
        }

        .service-code-badge {
            display: inline-block;
            background: white;
            color: #0d6efd;
            border: 1px solid #cfe2ff;
            border-radius: 999px;
            padding: 8px 14px;
            font-weight: 800;
            letter-spacing: 0.4px;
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
                <i class="bi bi-pencil-square"></i>
            </div>

            <h2 class="fw-bold mb-2">Sửa dịch vụ vận chuyển</h2>

            <p class="mb-0 opacity-75">
                Cập nhật hãng vận chuyển, mã dịch vụ và tên dịch vụ trong hệ thống.
            </p>
        </div>

        <!-- Body -->
        <div class="service-body">

            <div class="current-box">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="fw-bold mb-1">
                            <i class="bi bi-box-seam text-primary me-1"></i>
                            Dịch vụ đang chỉnh sửa
                        </div>

                        <div class="text-muted small">
                            <?= htmlspecialchars($service["service_name"]) ?>
                        </div>
                    </div>

                    <div class="service-code-badge">
                        <?= htmlspecialchars($service["service_code"]) ?>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>

                    <div>
                        <div class="fw-bold mb-1">Thông tin chỉnh sửa</div>
                        <div class="text-muted">
                            Bạn có thể đổi hãng vận chuyển, mã dịch vụ hoặc tên dịch vụ.
                            Danh sách hãng chỉ hiển thị các hãng có trạng thái <b>ACTIVE</b>.
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-building me-1 text-primary"></i>
                        Hãng vận chuyển
                    </label>

                    <select name="carrier_id" class="form-select">
                        <?php while ($carrier = mysqli_fetch_assoc($carriers)) { ?>
                            <option value="<?= htmlspecialchars($carrier["id"]) ?>"
                                <?= $carrier["id"] == $service["carrier_id"] ? "selected" : "" ?>>
                                <?= htmlspecialchars($carrier["name"]) ?>
                            </option>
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
                        value="<?= htmlspecialchars($service["service_code"]) ?>"
                        placeholder="Ví dụ: EXPRESS, STANDARD, ECONOMY..."
                    >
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
                        value="<?= htmlspecialchars($service["service_name"]) ?>"
                        placeholder="Ví dụ: Chuyển phát nhanh, Giao hàng tiết kiệm..."
                    >
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="bi bi-check2-circle me-2"></i>
                        Cập nhật dịch vụ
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