<?php
session_start();
require_once "../config/db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if ($username == "" || $password == "") {
        $message = "Vui lòng nhập tài khoản và mật khẩu";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id, username, password, full_name, role FROM users WHERE username = ?");
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["role"] = $user["role"];
            header("Location: ../dashboard.php");
            exit;
        } else {
            $message = "Sai tài khoản hoặc mật khẩu";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>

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

        .login-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-card {
            width: 100%;
            max-width: 980px;
            border: 0;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 24px 70px rgba(0, 0, 0, 0.25);
        }

        .login-left {
            background: linear-gradient(135deg, #0d6efd, #052c65);
            color: white;
            padding: 48px;
            min-height: 560px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand-icon {
            width: 70px;
            height: 70px;
            border-radius: 22px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 34px;
            margin-bottom: 24px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 18px;
            color: rgba(255, 255, 255, 0.88);
        }

        .feature-item i {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-right {
            background: white;
            padding: 48px;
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

        .btn-login {
            border-radius: 14px;
            padding: 13px;
            font-weight: 800;
            font-size: 16px;
        }

        .register-box {
            background: #f8f9fa;
            border-radius: 18px;
            padding: 16px;
            margin-top: 24px;
            text-align: center;
        }

        .register-box a {
            font-weight: 800;
            text-decoration: none;
        }

        .alert {
            border-radius: 16px;
        }

        @media (max-width: 768px) {
            .login-left {
                display: none;
            }

            .login-right {
                padding: 32px 24px;
            }

            .login-card {
                border-radius: 24px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <div class="card login-card">

        <div class="row g-0">

            <!-- Left Banner -->
            <div class="col-md-6 login-left">
                <div class="brand-icon">
                    <i class="bi bi-box-seam"></i>
                </div>

                <h1 class="fw-bold mb-3">
                    Shipping Web
                </h1>

                <p class="mb-4 opacity-75">
                    Hệ thống quản lý đơn hàng, hãng vận chuyển và lịch sử tracking đơn giản, dễ sử dụng.
                </p>

                <div class="feature-item">
                    <i class="bi bi-truck"></i>
                    <span>Quản lý đơn hàng nhanh chóng</span>
                </div>

                <div class="feature-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>Theo dõi lịch sử vận đơn</span>
                </div>

                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    <span>Phân quyền người dùng và admin</span>
                </div>
            </div>

            <!-- Login Form -->
            <div class="col-md-6 login-right">

                <div class="mb-4">
                    <p class="text-primary fw-bold mb-2">
                        <i class="bi bi-person-circle me-1"></i>
                        Đăng nhập tài khoản
                    </p>

                    <h2 class="fw-bold mb-2">Chào mừng trở lại</h2>

                    <p class="text-muted mb-0">
                        Nhập tài khoản và mật khẩu để tiếp tục vào hệ thống.
                    </p>
                </div>

                <?php if ($message != "") { ?>
                    <div class="alert alert-danger mb-4">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <?= htmlspecialchars($message) ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <div class="mb-4">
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

                    <button type="submit" class="btn btn-primary w-100 btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Đăng nhập
                    </button>

                </form>

                <div class="register-box">
                    <span class="text-muted">Chưa có tài khoản?</span>
                    <a href="register.php">Đăng ký ngay</a>
                </div>

            </div>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>