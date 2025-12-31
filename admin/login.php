<?php
session_start();

// Nếu đã đăng nhập thì chuyển đến trang dashboard
if(isset($_SESSION['admin_user'])) {
    header("Location: index.php?page=dashboard");
    exit();
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Quản Lý Sân Bóng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: #f8f9fc;
        }

        .wrapper {
            position: relative;
            width: 1000px;
            height: 600px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 0 25px rgba(0,0,0,0.1);
            display: flex;
            overflow: hidden;
        }

        .form-side {
            width: 50%;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .banner-side {
            width: 50%;
            background: linear-gradient(135deg, #32C36C 0%, #32C36C 100%);
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #fff;
            position: relative;
            overflow: hidden;
        }

        .banner-side::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('assets/img/pattern.png');
            opacity: 0.1;
        }

        .form-title {
            font-size: 2rem;
            font-weight: 700;
            color: #2d3436;
            margin-bottom: 40px;
            text-align: center;
        }

        .form-group {
            position: relative;
            margin-bottom: 25px;
        }

        .form-control {
            width: 100%;
            height: 50px;
            background: #f8f9fc;
            border: 2px solid #32C36C;
            border-radius: 10px;
            padding: 10px 45px 10px 20px;
            font-size: 1rem;
            color: #2d3436;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: #32C36C;
            box-shadow: 0 0 0 4px rgba(78,115,223,0.1);
            background: #fff;
        }

        .form-label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: #f8f9fc;
            padding: 0 5px;
            color: #6e707e;
            transition: all 0.3s ease;
            pointer-events: none;
        }

        .form-control:focus ~ .form-label,
        .form-control:not(:placeholder-shown) ~ .form-label {
            top: 0;
            font-size: 0.85rem;
            color: #4e73df;
            background: #fff;
        }

        .form-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6e707e;
            transition: all 0.3s ease;
        }

        .form-control:focus ~ .form-icon {
            color: #32C36C;
        }

        .btn-login {
            width: 100%;
            height: 50px;
            background: #32C36C;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-login:hover {
            background: #32C36C;
            transform: translateY(-2px);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login.loading {
            pointer-events: none;
            opacity: 0.8;
        }

        .btn-login.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 3px solid #ffffff;
            border-top-color: transparent;
            border-radius: 50%;
            animation: button-loading-spinner 1s linear infinite;
        }

        @keyframes button-loading-spinner {
            from {
                transform: rotate(0turn);
            }
            to {
                transform: rotate(1turn);
            }
        }

        .error-message {
            color: #dc3545;
            background-color: #fff;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
            border: 2px solid rgba(220, 53, 69, 0.2);
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .banner-side h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .banner-side p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        @media (max-width: 768px) {
            .wrapper {
                width: 100%;
                height: 100vh;
                flex-direction: column;
                border-radius: 0;
                box-shadow: none;
            }

            .form-side,
            .banner-side {
                width: 100%;
                padding: 30px;
            }

            .banner-side {
                order: -1;
            }

            .form-title {
                font-size: 1.8rem;
            }

            .banner-side h1 {
                font-size: 2rem;
            }

            .banner-side p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="form-side">
            <h1 class="form-title">ĐĂNG NHẬP QUẢN TRỊ</h1>
            <?php if(isset($_SESSION['login_error'])): ?>
                <div class="error-message">
                    <i class="bi bi-exclamation-circle"></i>
                    <?php 
                    echo $_SESSION['login_error'];
                    unset($_SESSION['login_error']);
                    ?>
                </div>
            <?php endif; ?>
            <form action="process_login.php" method="POST" id="loginForm">
                <div class="form-group">
                    <input type="email" class="form-control" name="email" required placeholder=" ">
                    <label class="form-label">Email đăng nhập</label>
                    <i class="bi bi-envelope form-icon"></i>
                </div>
                <div class="form-group">
                    <input type="password" class="form-control" name="password" required placeholder=" ">
                    <label class="form-label">Mật khẩu</label>
                    <i class="bi bi-lock form-icon"></i>
                </div>
                <button type="submit" class="btn-login" id="loginButton">
                    <span>Đăng Nhập</span>
                </button>
            </form>
        </div>
        <div class="banner-side">
            <h1>ADMIN PANEL</h1>
            <p>Chào mừng đến với hệ thống quản lý sân bóng. Vui lòng đăng nhập để tiếp tục.</p>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const button = document.getElementById('loginButton');
            button.classList.add('loading');
            button.querySelector('span').style.opacity = '0';
        });
    </script>
</body>
</html> 