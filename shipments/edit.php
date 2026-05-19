<?php
require_once "../auth/check_login.php";
require_once "../config/db.php";

$user_id = $_SESSION["user_id"];
$role = $_SESSION["role"];
$id = $_GET["id"];

if ($role == "ADMIN") {
    $sql = "SELECT * FROM shipments WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
} else {
    $sql = "SELECT * FROM shipments WHERE id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$shipment = mysqli_fetch_assoc($result);

if (!$shipment) {
    die("Không tìm thấy đơn hàng hoặc bạn không có quyền sửa");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sender_name = trim($_POST["sender_name"]);
    $receiver_name = trim($_POST["receiver_name"]);
    $status = $_POST["status"];

    if ($role == "ADMIN") {
        $update = "UPDATE shipments
                   SET sender_name = ?, receiver_name = ?, status = ?
                   WHERE id = ?";

        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, "sssi", $sender_name, $receiver_name, $status, $id);
    } else {
        $update = "UPDATE shipments
                   SET sender_name = ?, receiver_name = ?, status = ?
                   WHERE id = ? AND user_id = ?";

        $stmt = mysqli_prepare($conn, $update);
        mysqli_stmt_bind_param($stmt, "sssii", $sender_name, $receiver_name, $status, $id, $user_id);
    }

    mysqli_stmt_execute($stmt);

    header("Location: list.php");
    exit;
}
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa đơn hàng</title>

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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .edit-card {
            width: 100%;
            max-width: 760px;
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 18px 50px rgba(13, 110, 253, 0.15);
        }

        .edit-header {
            background: linear-gradient(135deg, #0d6efd, #084298);
            color: white;
            padding: 32px;
        }

        .edit-header-icon {
            width: 58px;
            height: 58px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 18px;
        }

        .edit-body {
            padding: 34px;
            background: white;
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

        .tracking-box {
            background: #e7f1ff;
            color: #0d6efd;
            border: 1px solid #cfe2ff;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .info-box {
            background: #f8f9fa;
            border: 1px dashed #ced4da;
            border-radius: 18px;
            padding: 16px;
            color: #6c757d;
            margin-bottom: 24px;
        }

        .btn-submit {
            border-radius: 14px;
            padding: 12px 22px;
            font-weight: 800;
        }

        .btn-back {
            border-radius: 14px;
            padding: 12px 22px;
            font-weight: 800;
        }

        @media (max-width: 576px) {
            .page-wrapper {
                padding: 16px;
            }

            .edit-header {
                padding: 24px;
            }

            .edit-body {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

<div class="page-wrapper">

    <div class="card edit-card">

        <!-- Header -->
        <div class="edit-header">
            <div class="edit-header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <h2 class="fw-bold mb-2">Sửa đơn hàng</h2>

            <p class="mb-0 opacity-75">
                Cập nhật thông tin người gửi, người nhận và trạng thái đơn hàng.
            </p>
        </div>

        <!-- Body -->
        <div class="edit-body">

            <div class="info-box">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>

                    <div>
                        <div class="fw-bold text-dark mb-1">Thông tin chỉnh sửa</div>
                        <div>
                            Bạn chỉ có thể sửa đơn hàng thuộc tài khoản của mình.
                            Sau khi cập nhật, hệ thống sẽ quay lại danh sách đơn hàng.
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-upc-scan me-1 text-primary"></i>
                        Mã tracking
                    </label>

                    <input 
                        type="text" 
                        class="form-control tracking-box" 
                        value="<?= htmlspecialchars($shipment["tracking_code"]) ?>" 
                        disabled
                    >
                </div>

                <div class="row">
                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="bi bi-person-up me-1 text-primary"></i>
                            Người gửi
                        </label>

                        <input 
                            type="text" 
                            name="sender_name" 
                            class="form-control" 
                            value="<?= htmlspecialchars($shipment["sender_name"]) ?>"
                            placeholder="Nhập tên người gửi"
                        >
                    </div>

                    <div class="col-md-6 mb-4">
                        <label class="form-label">
                            <i class="bi bi-person-down me-1 text-primary"></i>
                            Người nhận
                        </label>

                        <input 
                            type="text" 
                            name="receiver_name" 
                            class="form-control" 
                            value="<?= htmlspecialchars($shipment["receiver_name"]) ?>"
                            placeholder="Nhập tên người nhận"
                        >
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-truck me-1 text-primary"></i>
                        Trạng thái
                    </label>

                    <select name="status" class="form-select">
                        <option value="PENDING" <?= $shipment["status"] == "PENDING" ? "selected" : "" ?>>
                            Chờ xử lý - PENDING
                        </option>

                        <option value="PICKED_UP" <?= $shipment["status"] == "PICKED_UP" ? "selected" : "" ?>>
                            Đã lấy hàng - PICKED_UP
                        </option>

                        <option value="IN_TRANSIT" <?= $shipment["status"] == "IN_TRANSIT" ? "selected" : "" ?>>
                            Đang vận chuyển - IN_TRANSIT
                        </option>

                        <option value="DELIVERED" <?= $shipment["status"] == "DELIVERED" ? "selected" : "" ?>>
                            Đã giao - DELIVERED
                        </option>

                        <option value="CANCELLED" <?= $shipment["status"] == "CANCELLED" ? "selected" : "" ?>>
                            Đã hủy - CANCELLED
                        </option>
                    </select>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="bi bi-check2-circle me-2"></i>
                        Cập nhật đơn hàng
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