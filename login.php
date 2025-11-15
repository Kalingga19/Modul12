<?php
    require_once "Auth.php";
    require_once "m_user.php";

    Auth::startSession();

    if (Auth::isLoggedIn()) {
        header("Location: index.php");
        exit;
    }

    $error = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $error = "Username dan password harus diisi!";
        } else {
            $userModel = new m_user();
            $user = $userModel->authenticate($username, $password);

            if ($user) {
                Auth::login($user);
                header("Location: index.php");
                exit;
            } else {
                $error = "Username atau password salah!";
            }
        }
    }

    $msg = $_GET['msg'] ?? '';
?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Login - Sistem Program Kerja BEM</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: #d4deedff;
                min-height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
                padding: 20px;
            }
            .login-container {
                background: white;
                border-radius: 10px;
                box-shadow: 0 10px 25px rgba(0,0,0,0.2);
                padding: 40px;
                width: 100%;
                max-width: 400px;
            }
            .login-header {
                text-align: center;
                margin-bottom: 30px;
            }
            .login-header h1 {
                color: #000000;
                font-size: 28px;
                margin-bottom: 10px;
            }
            .login-header p {
                color: #000000;
                font-size: 14px;
            }
            .form-group {
                margin-bottom: 20px;
            }
            .form-group label {
                display: block;
                color: #000000;
                font-weight: 600;
                margin-bottom: 8px;
                font-size: 14px;
            }
            .form-group input {
                width: 100%;
                padding: 12px;
                border: 2px solid #e0e0e0;
                border-radius: 5px;
                font-size: 14px;
                transition: border-color 0.3s;
            }
            .form-group input:focus {
                outline: none;
                border-color: #45559cff;
            }
            .btn-login {
                width: 100%;
                padding: 12px;
                background: #45559cff;
                color: white;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                font-weight: 600;
                cursor: pointer;
                transition: transform 0.2s;
            }
            .btn-login:hover {
                transform: translateY(-2px);
            }
            .alert {
                padding: 12px;
                border-radius: 5px;
                margin-bottom: 20px;
                font-size: 14px;
            }
            .alert-danger {
                background: #fee;
                color: #c00;
                border: 1px solid #fcc;
            }
            .alert-info {
                background: #e7f3ff;
                color: #0066cc;
                border: 1px solid #b3d9ff;
            }
            .demo-info {
                margin-top: 20px;
                padding: 15px;
                background: #f8f9fa;
                border-radius: 5px;
                font-size: 13px;
            }
            .demo-info h4 {
                margin-bottom: 10px;
                color: #333;
            }
            .demo-info ul {
                list-style: none;
            }
            .demo-info li {
                padding: 5px 0;
                color: #666;
            }
            .demo-info strong {
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="login-container">
            <div class="login-header">
                <h1>Sistem BEM</h1>
                <p>Program Kerja Management System</p>
            </div>

            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($msg === 'logout'): ?>
                <div class="alert alert-info">Anda telah berhasil logout.</div>
            <?php endif; ?>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required autofocus>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>

                <button type="submit" class="btn-login">Login</button>
            </form>

            <div class="demo-info">
                <h4>Demo Accounts:</h4>
                <ul>
                    <li><strong>Menteri:</strong> menteri1 / 123456</li>
                    <li><strong>Kepala Dept:</strong> kepala1 / 123456</li>
                </ul>
            </div>
        </div>
    </body>
    </html>
