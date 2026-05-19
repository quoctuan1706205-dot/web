<?php
require_once "../auth/check_admin.php";
require_once "../config/db.php";

if (!isset($_GET["id"])) {
    header("Location: list.php");
    exit;
}

$id = $_GET["id"];

// Lấy dữ liệu hãng theo id
$sql = "SELECT * FROM carriers WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: list.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $code = $_POST["code"];
    $name = $_POST["name"]; 
    $status = $_POST["status"];

    $update = "UPDATE carriers
               SET code='$code', name='$name', status='$status'
               WHERE id=$id";

    mysqli_query($conn, $update);

    header("Location: list.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa hãng vận chuyển</title>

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

        .edit-body {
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

        .carrier-code {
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
            <div class="header-icon">
                <i class="bi bi-pencil-square"></i>
            </div>

            <h2 class="fw-bold mb-2">Sửa hãng vận chuyển</h2>

            <p class="mb-0 opacity-75">
                Cập nhật mã hãng, tên hãng và trạng thái hoạt động.
            </p>
        </div>

        <!-- Body -->
        <div class="edit-body">

            <div class="current-box">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                    <div>
                        <div class="fw-bold mb-1">
                            <i class="bi bi-building text-primary me-1"></i>
                            Hãng đang chỉnh sửa
                        </div>

                        <div class="text-muted small">
                            <?= htmlspecialchars($data["name"]) ?>
                        </div>
                    </div>

                    <div class="carrier-code">
                        <?= htmlspecialchars($data["code"]) ?>
                    </div>
                </div>
            </div>

            <div class="info-box">
                <div class="d-flex align-items-start gap-3">
                    <i class="bi bi-info-circle text-primary fs-4"></i>

                    <div>
                        <div class="fw-bold mb-1">Lưu ý</div>

                        <div class="text-muted">
                            Hãng có trạng thái <b>ACTIVE</b> sẽ được sử dụng trong hệ thống.
                            Nếu chọn <b>INACTIVE</b>, hãng sẽ tạm ngừng hoạt động.
                        </div>
                    </div>
                </div>
            </div>

            <form method="POST">

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-upc-scan me-1 text-primary"></i>
                        Code
                    </label>

                    <input 
                        type="text" 
                        class="form-control" 
                        name="code" 
                        value="<?= htmlspecialchars($data['code']) ?>"
                        placeholder="Ví dụ: GHN, GHTK, DHL..."
                    >
                </div>
                
                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-building me-1 text-primary"></i>
                        Name
                    </label>

                    <input 
                        type="text" 
                        class="form-control" 
                        name="name" 
                        value="<?= htmlspecialchars($data['name']) ?>"
                        placeholder="Nhập tên hãng vận chuyển"
                    >
                </div>

                <div class="mb-4">
                    <label class="form-label">
                        <i class="bi bi-toggle-on me-1 text-primary"></i>
                        Status
                    </label>

                    <select name="status" class="form-select"> 
                        <option value="ACTIVE" <?= $data['status']=="ACTIVE" ? "selected" : "" ?>>
                            ACTIVE - Đang hoạt động
                        </option>

                        <option value="INACTIVE" <?= $data['status']=="INACTIVE" ? "selected" : "" ?>>
                            INACTIVE - Tạm ngừng
                        </option>
                    </select>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                    <button type="submit" class="btn btn-primary btn-submit">
                        <i class="bi bi-check2-circle me-2"></i>
                        Cập nhật hãng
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