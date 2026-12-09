<?php
require_once 'config.php';
require_once 'includes/functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';

    // Admin password - change this in production!
    $admin_password = 'admin123';

    if ($password === $admin_password) {
        session_start();
        $_SESSION['admin_logged_in'] = true;
        redirect('admin/dashboard.php');
        exit;
    } else {
        $message = 'Invalid password.';
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - FreshTable</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .login-container {
            max-width: 400px;
            margin: 4rem auto;
            padding: 2rem;
        }
        .login-card {
            background: var(--surface);
            border-radius: 12px;
            padding: 2rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }
        .login-card h1 { margin-bottom: 1.5rem; }
        .login-card label {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
        }
        .login-card input[type="password"] {
            padding: 0.75rem;
            border-radius: 8px;
            border: 1px solid var(--border);
            font-size: 1rem;
        }
        .login-card .btn-primary { width: 100%; }
        .login-note {
            text-align: center;
            margin-top: 1rem;
            color: var(--text-dim);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <h1>Admin Login</h1>
            <?php if ($message): ?>
                <div class="form-errors"><?= e($message) ?></div>
            <?php endif; ?>
            <form method="post">
                <label>
                    <span>Password</span>
                    <input type="password" name="password" required autocomplete="current-password">
                </label>
                <button type="submit" class="btn-primary">Login</button>
            </form>
            <p class="login-note">Enter the admin password to access the dashboard.</p>
        </div>
    </div>
</body>
</html>