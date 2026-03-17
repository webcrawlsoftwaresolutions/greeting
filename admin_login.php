<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// admin_login.php
session_start();
require 'config.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username !== "" && $password !== "") {
        $sql  = "SELECT id, password FROM admins WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($admin_id, $db_pass);
        if ($stmt->fetch()) {
            if ($password === $db_pass) {
                $_SESSION['admin_id']  = $admin_id;
                $_SESSION['username']  = $username;
                header("Location: admin_panel.php");
                exit;
            } else {
                $error = "Invalid username or password.";
            }
        } else {
            $error = "Invalid username or password.";
        }
        $stmt->close();
    } else {
        $error = "Please enter username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-gradient-start: #141e30;
            --bg-gradient-end: #243b55;
            --card-bg: rgba(255, 255, 255, 0.08);
            --accent: #00d4ff;
            --accent-soft: rgba(0, 212, 255, 0.25);
            --text-main: #f7f9fc;
            --text-muted: #b7c0d8;
            --danger: #ff6b6b;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--bg-gradient-start), var(--bg-gradient-end));
            font-family: 'Poppins', sans-serif;
            color: var(--text-main);
        }

        .login-wrapper {
            width: 100%;
            max-width: 400px;
            padding: 20px;
        }

        .login-card {
            position: relative;
            background: var(--card-bg);
            border-radius: 18px;
            padding: 32px 26px 28px;
            box-shadow:
                0 18px 45px rgba(0, 0, 0, 0.55),
                0 0 0 1px rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }

        .login-card::before {
            content: "";
            position: absolute;
            inset: -2px;
            border-radius: inherit;
            border: 1px solid transparent;
            background:
                linear-gradient(135deg, rgba(0, 212, 255, 0.5), transparent) border-box;
            mask:
                linear-gradient(#000 0 0) padding-box,
                linear-gradient(#000 0 0);
            mask-composite: exclude;
            opacity: 0.8;
            pointer-events: none;
        }

        .login-header {
            text-align: center;
            margin-bottom: 24px;
        }

        .login-title {
            font-size: 1.6rem;
            font-weight: 600;
            letter-spacing: 0.04em;
        }

        .login-subtitle {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 6px;
        }

        .badge-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 999px;
            background: rgba(0, 0, 0, 0.3);
            color: var(--accent);
            border: 1px solid var(--accent-soft);
            margin-bottom: 10px;
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--accent);
            box-shadow: 0 0 10px rgba(0, 212, 255, 0.8);
        }

        .error-message {
            margin-bottom: 18px;
            font-size: 0.82rem;
            color: var(--danger);
            background: rgba(255, 107, 107, 0.12);
            border: 1px solid rgba(255, 107, 107, 0.4);
            padding: 8px 10px;
            border-radius: 8px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 0.82rem;
            margin-bottom: 6px;
            color: var(--text-muted);
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            padding: 10px 12px;
            padding-right: 36px;
            background: rgba(7, 15, 32, 0.9);
            border-radius: 10px;
            border: 1px solid rgba(180, 196, 229, 0.3);
            color: var(--text-main);
            font-size: 0.9rem;
            outline: none;
            transition: border 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
        }

        .input-field::placeholder {
            color: rgba(183, 192, 216, 0.7);
        }

        .input-field:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 1px var(--accent-soft), 0 0 18px rgba(0, 212, 255, 0.4);
            background: rgba(7, 15, 32, 0.95);
        }

        .input-icon {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.92rem;
            color: var(--text-muted);
            pointer-events: none;
        }

        .login-footer {
            margin-top: 8px;
        }

        .btn-primary {
            width: 100%;
            padding: 10px 16px;
            border-radius: 999px;
            border: none;
            outline: none;
            cursor: pointer;
            font-size: 0.95rem;
            font-weight: 500;
            color: #050816;
            background: linear-gradient(135deg, #00d4ff, #40ffb7);
            box-shadow:
                0 10px 25px rgba(0, 212, 255, 0.4),
                0 0 18px rgba(64, 255, 183, 0.45);
            transition: transform 0.15s ease, box-shadow 0.15s ease, filter 0.15s ease;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow:
                0 14px 30px rgba(0, 212, 255, 0.55),
                0 0 22px rgba(64, 255, 183, 0.6);
        }

        .btn-primary:active {
            transform: translateY(1px) scale(0.99);
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.7);
        }

        .helper-text {
            margin-top: 10px;
            text-align: center;
            font-size: 0.78rem;
            color: var(--text-muted);
        }

        .helper-text span {
            color: var(--accent);
            font-weight: 500;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 26px 20px 22px;
            }
        }
    </style>
</head>
<body>
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-header">
            <div class="badge-pill">
                <span class="badge-dot"></span>
                <span>Secure Admin Access</span>
            </div>
            <h2 class="login-title">Admin Login</h2>
            <p class="login-subtitle">Log in to manage your dashboard and settings</p>
        </div>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="post" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-wrapper">
                    <input
                        type="text"
                        id="username"
                        name="username"
                        class="input-field"
                        placeholder="Enter admin username"
                        required
                    >
                    <span class="input-icon">👤</span>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="input-field"
                        placeholder="Enter password"
                        required
                    >
                    <span class="input-icon">🔒</span>
                </div>
            </div>

            <div class="login-footer">
                <button type="submit" class="btn-primary">Login</button>
                <p class="helper-text">
                    Protected area. <span>Authorized personnel only.</span>
                </p>
            </div>
        </form>
    </div>
</div>
</body>
</html>
