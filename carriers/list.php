<?php
require_once "../auth/check_admin.php";
require_once "../config/db.php";
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách hãng vận chuyển</title>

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

        .carrier-code {
            display: inline-block;
            background: #e7f1ff;
            color: #0d6efd;
            border-radius: 999px;
            padding: 7px 13px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .carrier-name {
            font-weight: 800;
            color: #212529;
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

        @media (max-width: 768px) {
            .page-wrapper {
                padding: 18px;
            }

            .page-header {
                padding: 24px;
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
                    <i class="bi bi-building"></i>
                </div>

                <h2 class="fw-bold mb-2">Danh sách hãng vận chuyển</h2>

                <p class="mb-0 opacity-75">
                    Quản lý các hãng vận chuyển đang sử dụng trong hệ thống.
                </p>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-2">
                <a href="create.php" class="btn btn-light btn-main">
                    <i class="bi bi-plus-lg me-2"></i>
                    Thêm hãng
                </a>

                <a href="../dashboard.php" class="btn btn-outline-light btn-main">
                    <i class="bi bi-speedometer2 me-2"></i>
                    Dashboard
                </a>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card table-card">
        <div class="table-card-header">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
                <div>
                    <h5 class="fw-bold mb-1">Bảng hãng vận chuyển</h5>
                    <p class="text-muted mb-0 small">
                        Danh sách các hãng vận chuyển trong cơ sở dữ liệu.
                    </p>
                </div>

                <span class="badge bg-primary rounded-pill px-3 py-2">
                    <i class="bi bi-list-ul me-1"></i>
                    Carriers
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th class="text-center">Hành động</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $sql = "SELECT * FROM carriers";
                        $result = mysqli_query($conn, $sql);

                        if (mysqli_num_rows($result) > 0) {
                            while ($row = mysqli_fetch_assoc($result)) {
                        ?>
                            <tr>
                                <td class="fw-bold text-muted">
                                    #<?= htmlspecialchars($row['id']) ?>
                                </td>

                                <td>
                                    <span class="carrier-code">
                                        <?= htmlspecialchars($row['code']) ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="carrier-name">
                                        <i class="bi bi-building me-1 text-primary"></i>
                                        <?= htmlspecialchars($row['name']) ?>
                                    </div>
                                </td>

                                <td>
                                    <?php if ($row['status'] == "ACTIVE") { ?>
                                        <span class="badge bg-success rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle me-1"></i>
                                            ACTIVE
                                        </span>
                                    <?php } else { ?>
                                        <span class="badge bg-secondary rounded-pill px-3 py-2">
                                            <i class="bi bi-pause-circle me-1"></i>
                                            INACTIVE
                                        </span>
                                    <?php } ?>
                                </td>

                                <td>
                                    <div class="d-flex justify-content-center gap-2 action-buttons">
                                        <a href="edit.php?id=<?= htmlspecialchars($row['id']) ?>" 
                                           class="btn btn-warning btn-sm">
                                            <i class="bi bi-pencil-square me-1"></i>
                                            Sửa
                                        </a>

                                        <a href="delete.php?id=<?= htmlspecialchars($row['id']) ?>" 
                                           class="btn btn-danger btn-sm"
                                           onclick="return confirm('Xóa không?')">
                                            <i class="bi bi-trash me-1"></i>
                                            Xóa
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php 
                            }
                        } else {
                        ?>
                            <tr>
                                <td colspan="5">
                                    <div class="empty-box">
                                        <div>
                                            <i class="bi bi-inbox"></i>
                                        </div>

                                        <h5 class="fw-bold">Chưa có hãng vận chuyển</h5>

                                        <p class="mb-4">
                                            Hiện tại chưa có hãng vận chuyển nào trong hệ thống.
                                        </p>

                                        <a href="create.php" class="btn btn-primary btn-main">
                                            <i class="bi bi-plus-lg me-2"></i>
                                            Thêm hãng đầu tiên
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