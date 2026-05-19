<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$message = "";
$user_id = $_SESSION["user_id"];

$service_sql = "SELECT carrier_services.id, carrier_services.service_name, carriers.name AS carrier_name
                FROM carrier_services
                JOIN carriers ON carrier_services.carrier_id = carriers.id
                WHERE carriers.status = 'ACTIVE'";

$service_result = mysqli_query($conn, $service_sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $carrier_service_id = $_POST["carrier_service_id"];
    $type = $_POST["type"];
    $sender_name = trim($_POST["sender_name"]);
    $receiver_name = trim($_POST["receiver_name"]);
    $reference_code = trim($_POST["reference_code"]);

    $tracking_code = "TRK" . time();

    if ($sender_name == "" || $receiver_name == "") {
        $message = "Vui lòng nhập người gửi và người nhận";
    } else {
        $sql = "INSERT INTO shipments 
                (user_id, carrier_service_id, type, reference_code, tracking_code, sender_name, receiver_name)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "iisssss",
            $user_id,
            $carrier_service_id,
            $type,
            $reference_code,
            $tracking_code,
            $sender_name,
            $receiver_name
        );

        if (mysqli_stmt_execute($stmt)) {
            header("Location: list.php");
            exit;
        } else {
            $message = "Tạo đơn hàng thất bại";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Tạo đơn hàng</title>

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
            padding: 35px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .create-card {
            width: 100%;
            max-width: 880px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(13, 110, 253, 0.15);
        }

        .create-header {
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

        .create-body {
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

        .section-title {
            font-weight: 800;
            color: #212529;
            margin-bottom: 4px;
        }

        .section-desc {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .info-box {
            background: #f8f9fa;
            border: 1px dashed #ced4da;
            border-radius: 18px;
            padding: 16px;
            margin-bottom: 26px;
        }

        .step-badge {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: #e7f1ff;
            color: #0d6efd;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            margin-right: 10px;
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

        .preview-box {
            background: #eef5ff;
            border: 1px solid #cfe2ff;
            border-radius: 18px;
            padding: 18px;
            height: 100%;
        }

        .preview-box h6 {
            color: #0d6efd;
            font-weight: 800;
        }

        .preview-item {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .preview-item i {
            color: #0d6efd;
            font-size: 20px;
        }

        @media (max-width: 576px) {
            .create-header {
                padding: 24px;
            }

            .create-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="card create-card">

        <!-- Header -->
        <div class="create-header">
            <div class="header-icon">
                <i class="bi bi-plus-circle"></i>
            </div>

            <h2 class="fw-bold mb-2">Tạo đơn hàng mới</h2>

            <p class="mb-0 opacity-75">
                Nhập thông tin người gửi, người nhận và chọn dịch vụ vận chuyển phù hợp.
            </p>
        </div>

        <!-- Body -->
        <div class="create-body">

            <?php if ($message != "") { ?>
                <div class="alert alert-danger rounded-4 mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php } ?>

            <div class="info-box">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>

                    <div>
                        <div class="fw-bold mb-1">Thông tin đơn hàng</div>
                        <div class="text-muted">
                            Mã tracking sẽ được hệ thống tự động tạo sau khi bạn bấm nút tạo đơn.
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST">

                <div class="row g-4">

                    <!-- Left Form -->
                    <div class="col-lg-8">

                        <div class="mb-4">
                            <h5 class="section-title">
                                <span class="step-badge">1</span>
                                Dịch vụ vận chuyển
                            </h5>

                            <p class="section-desc">
                                Chọn hãng vận chuyển và loại đơn hàng.
                            </p>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-truck me-1 text-primary"></i>
                                    Dịch vụ vận chuyển
                                </label>

                                <select name="carrier_service_id" class="form-select" required>
                                    <?php if (mysqli_num_rows($service_result) > 0) { ?>
                                        <?php while ($service = mysqli_fetch_assoc($service_result)) { ?>
                                            <option value="<?= $service["id"] ?>">
                                                <?= htmlspecialchars($service["carrier_name"]) ?> - <?= htmlspecialchars($service["service_name"]) ?>
                                            </option>
                                        <?php } ?>
                                    <?php } else { ?>
                                        <option value="">Chưa có dịch vụ vận chuyển đang hoạt động</option>
                                    <?php } ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-tags me-1 text-primary"></i>
                                    Loại đơn
                                </label>

                                <select name="type" class="form-select">
                                    <option value="DELIVERY">Giao hàng - DELIVERY</option>
                                    <option value="RETURN">Trả hàng - RETURN</option>
                                    <option value="EXCHANGE">Đổi hàng - EXCHANGE</option>
                                </select>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-4">
                            <h5 class="section-title">
                                <span class="step-badge">2</span>
                                Thông tin người gửi và người nhận
                            </h5>

                            <p class="section-desc">
                                Điền đầy đủ tên người gửi và người nhận để tạo đơn.
                            </p>

                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="bi bi-upc-scan me-1 text-primary"></i>
                                    Mã tham chiếu
                                </label>

                                <input 
                                    type="text" 
                                    name="reference_code" 
                                    class="form-control"
                                    placeholder="Ví dụ: REF001, DONHANG123..."
                                >
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-person-up me-1 text-primary"></i>
                                        Người gửi
                                    </label>

                                    <input 
                                        type="text" 
                                        name="sender_name" 
                                        class="form-control"
                                        placeholder="Nhập tên người gửi"
                                    >
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="bi bi-person-down me-1 text-primary"></i>
                                        Người nhận
                                    </label>

                                    <input 
                                        type="text" 
                                        name="receiver_name" 
                                        class="form-control"
                                        placeholder="Nhập tên người nhận"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-submit">
                                <i class="bi bi-check2-circle me-2"></i>
                                Tạo đơn hàng
                            </button>

                            <a href="list.php" class="btn btn-outline-secondary btn-back">
                                <i class="bi bi-arrow-left me-2"></i>
                                Quay lại danh sách
                            </a>
                        </div>

                    </div>

                    <!-- Right Preview -->
                    <div class="col-lg-4">
                        <div class="preview-box">
                            <h6 class="mb-3">
                                <i class="bi bi-lightning-charge me-1"></i>
                                Gợi ý sử dụng
                            </h6>

                            <div class="preview-item">
                                <i class="bi bi-1-circle"></i>
                                <div>
                                    <div class="fw-bold">Chọn dịch vụ</div>
                                    <small class="text-muted">
                                        Chỉ các hãng đang hoạt động mới hiển thị ở đây.
                                    </small>
                                </div>
                            </div>

                            <div class="preview-item">
                                <i class="bi bi-2-circle"></i>
                                <div>
                                    <div class="fw-bold">Nhập thông tin</div>
                                    <small class="text-muted">
                                        Người gửi và người nhận là hai thông tin bắt buộc.
                                    </small>
                                </div>
                            </div>

                            <div class="preview-item">
                                <i class="bi bi-3-circle"></i>
                                <div>
                                    <div class="fw-bold">Tạo tracking</div>
                                    <small class="text-muted">
                                        Hệ thống sẽ tự sinh mã tracking dạng TRK + thời gian.
                                    </small>
                                </div>
                            </div>

                            <hr>

                            <div class="small text-muted">
                                Sau khi tạo thành công, bạn sẽ được chuyển về trang danh sách đơn hàng.
                            </div>
                        </div>
                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>