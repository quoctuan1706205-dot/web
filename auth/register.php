<?php
require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $full_name = trim($_POST["full_name"]);
    $password = $_POST["password"];
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);

    if ($username == "" || $password == "") {
        $message = "Vui lòng nhập đầy đủ tài khoản và mật khẩu";
    } else {
        $check_sql = "SELECT * FROM users WHERE username = '$username'";
        $check_result = mysqli_query($conn, $check_sql);

        if (mysqli_num_rows($check_result) > 0) {
            $message = "Tên đăng nhập đã tồn tại";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, password, full_name, email, phone)
                    VALUES ('$username', '$hashed_password', '$full_name', '$email','$phone' )";

            if (mysqli_query($conn, $sql)) {
                $message = "Đăng ký thành công!";
            } else {
                $message = "Lỗi: " . mysqli_error($conn);
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký</title>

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
            background: linear-gradient(135deg, #0d6efd, #084298);
            font-family: Arial, sans-serif;
        }

        .register-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .register-card {
            width: 100%;
            max-width: 1050px;
            border: 0;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.25);
        }

        .register-left {
            background: linear-gradient(135deg, #0d6efd, #052c65);
            color: white;
            padding: 48px;
            min-height: 640px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 72px;
            height: 72px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin-bottom: 24px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 18px;
            color: rgba(255, 255, 255, 0.9);
        }

        .feature-item i {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .register-right {
            background: white;
            padding: 46px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-label {
            font-weight: 700;
            color: #343a40;
            margin-bottom: 8px;
        }

        .input-group-text {
            border-radius: 14px 0 0 14px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #0d6efd;
        }

        .form-control {
            border-radius: 0 14px 14px 0;
            padding: 12px 15px;
            border: 1px solid #dee2e6;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.12);
            border-color: #0d6efd;
        }

        .btn-register {
            border-radius: 14px;
            padding: 13px;
            font-weight: 800;
            font-size: 16px;
        }

        .login-box {
            background: #f8f9fa;
            border-radius: 18px;
            padding: 16px;
            margin-top: 24px;
            text-align: center;
        }

        .login-box a {
            font-weight: 800;
            text-decoration: none;
        }

        .alert {
            border-radius: 16px;
        }

        .small-note {
            background: #eef5ff;
            border: 1px solid #cfe2ff;
            color: #084298;
            border-radius: 18px;
            padding: 14px;
            font-size: 14px;
            margin-bottom: 22px;
        }

        @media (max-width: 768px) {
            .register-left {
                display: none;
            }

            .register-right {
                padding: 32px 24px;
            }

            .register-card {
                border-radius: 24px;
            }
        }
    </style>
</head>

<body>

<div class="register-wrapper">

    <div class="card register-card">

        <div class="row g-0">

            <!-- Left Banner -->
            <div class="col-md-5 register-left">
                <div class="brand-icon">
                    <i class="bi bi-person-plus"></i>
                </div>

                <h1 class="fw-bold mb-3">
                    Tạo tài khoản mới
                </h1>

                <p class="mb-4 opacity-75">
                    Đăng ký tài khoản để sử dụng hệ thống quản lý đơn hàng, vận chuyển và tracking.
                </p>

                <div class="feature-item">
                    <i class="bi bi-box-seam"></i>
                    <span>Tạo và quản lý đơn hàng</span>
                </div>

                <div class="feature-item">
                    <i class="bi bi-truck"></i>
                    <span>Theo dõi trạng thái vận chuyển</span>
                </div>

                <div class="feature-item">
                    <i class="bi bi-clock-history"></i>
                    <span>Xem lịch sử tracking đơn hàng</span>
                </div>

                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    <span>Bảo mật mật khẩu bằng password_hash</span>
                </div>
            </div>

            <!-- Register Form -->
            <div class="col-md-7 register-right">

                <div class="mb-4">
                    <p class="text-primary fw-bold mb-2">
                        <i class="bi bi-pencil-square me-1"></i>
                        Đăng ký tài khoản
                    </p>

                    <h2 class="fw-bold mb-2">Bắt đầu sử dụng hệ thống</h2>

                    <p class="text-muted mb-0">
                        Điền thông tin bên dưới để tạo tài khoản mới.
                    </p>
                </div>

                <div class="small-note">
                    <i class="bi bi-info-circle me-2"></i>
                    Tên đăng nhập và mật khẩu là thông tin bắt buộc.
                </div>

                <?php if ($message != "") { ?>
                    <?php if ($message == "Đăng ký thành công!") { ?>
                        <div class="alert alert-success mb-4">
                            <i class="bi bi-check-circle me-2"></i>
                            <?= htmlspecialchars($message) ?>
                            <div class="mt-2">
                                <a href="login.php" class="alert-link">Đi tới trang đăng nhập</a>
                            </div>
                        </div>
                    <?php } else { ?>
                        <div class="alert alert-danger mb-4">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <?= htmlspecialchars($message) ?>
                        </div>
                    <?php } ?>
                <?php } ?>

                <form method="POST">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                Tên đăng nhập
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-person"></i>
                                </span>

                                <input 
                                    type="text" 
                                    name="username" 
                                    class="form-control"
                                    placeholder="Nhập tên đăng nhập"
                                >
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                Họ và tên
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-card-text"></i>
                                </span>

                                <input 
                                    type="text" 
                                    name="full_name" 
                                    class="form-control"
                                    placeholder="Nhập họ và tên"
                                >
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">
                            Mật khẩu
                        </label>

                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input 
                                type="password" 
                                name="password" 
                                class="form-control"
                                placeholder="Nhập mật khẩu"
                            >
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                Email
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-envelope"></i>
                                </span>

                                <input 
                                    type="text" 
                                    name="email" 
                                    class="form-control"
                                    placeholder="Nhập email"
                                >
                            </div>
                        </div>

                        <div class="col-md-6 mb-4">
                            <label class="form-label">
                                Phone
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">
                                    <i class="bi bi-telephone"></i>
                                </span>

                                <input 
                                    type="text" 
                                    name="phone" 
                                    class="form-control"
                                    placeholder="Nhập số điện thoại"
                                >
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-register">
                        <i class="bi bi-person-plus me-2"></i>
                        Đăng ký
                    </button>

                </form>

                <div class="login-box">
                    <span class="text-muted">Đã có tài khoản?</span>
                    <a href="login.php">Đăng nhập</a>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>