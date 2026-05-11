<?php
require_once '../includes/config.php';

if (isLoggedIn('admin')) redirect('dashboard.php');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    $sql = "SELECT * FROM admins WHERE username = '$username' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) === 1) {
        $admin = mysqli_fetch_assoc($result);
        if (password_verify($password, $admin['password'])) {
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            redirect('dashboard.php');
        } else {
            $error = 'Invalid username or password.';
        }
    } else {
        $error = 'Invalid username or password.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — LifeFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'DM Sans', sans-serif;
            background: #0d0103;
            min-height: 100vh;
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow: hidden;
        }
        body::before {
            content: '';
            position: fixed; inset: 0;
            background: radial-gradient(ellipse at 30% 40%, rgba(192,21,42,0.2) 0%, transparent 60%),
                        radial-gradient(ellipse at 70% 70%, rgba(192,21,42,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        .login-box {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(192,21,42,0.3);
            border-radius: 28px;
            padding: 52px 48px;
            width: 440px;
            position: relative;
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
        }
        .back-link {
            position: absolute; top: 22px; left: 24px;
            color: rgba(255,255,255,0.4); text-decoration: none;
            font-size: 13px; display: flex; align-items: center; gap: 6px;
            transition: color 0.2s;
        }
        .back-link:hover { color: white; }
        .shield-icon {
            width: 72px; height: 72px;
            background: linear-gradient(135deg, #C0152A, #8B0E1E);
            border-radius: 22px;
            display: flex; align-items: center; justify-content: center;
            font-size: 32px; margin: 0 auto 24px;
            box-shadow: 0 10px 30px rgba(192,21,42,0.5);
        }
        h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px; font-weight: 900; color: white;
            text-align: center; margin-bottom: 6px;
        }
        .subtitle {
            text-align: center; color: rgba(255,255,255,0.4);
            font-size: 14px; margin-bottom: 36px;
        }
        .form-group { margin-bottom: 20px; }
        label {
            display: block; font-size: 13px; font-weight: 500;
            color: rgba(255,255,255,0.6); margin-bottom: 8px; letter-spacing: 0.3px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap i {
            position: absolute; left: 16px; top: 50%; transform: translateY(-50%);
            color: rgba(255,255,255,0.25); font-size: 15px;
        }
        input[type="text"], input[type="password"] {
            width: 100%; padding: 14px 16px 14px 44px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px; color: white;
            font-family: 'DM Sans', sans-serif; font-size: 15px;
            transition: all 0.3s;
            outline: none;
        }
        input:focus {
            background: rgba(255,255,255,0.08);
            border-color: rgba(192,21,42,0.6);
            box-shadow: 0 0 0 3px rgba(192,21,42,0.1);
        }
        .btn-login {
            width: 100%; padding: 16px;
            background: linear-gradient(135deg, #E63950, #C0152A);
            color: white; border: none; border-radius: 12px;
            font-family: 'DM Sans', sans-serif; font-size: 16px; font-weight: 600;
            cursor: pointer; transition: all 0.3s; margin-top: 8px;
            box-shadow: 0 8px 25px rgba(192,21,42,0.4);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 35px rgba(192,21,42,0.55);
        }
        .error-msg {
            background: rgba(192,21,42,0.15); border: 1px solid rgba(192,21,42,0.4);
            border-radius: 10px; padding: 12px 16px; margin-bottom: 20px;
            color: #ff6b80; font-size: 14px; display: flex; align-items: center; gap: 8px;
        }
        .default-creds {
            margin-top: 20px; padding: 14px 18px;
            background: rgba(232,184,75,0.08); border: 1px solid rgba(232,184,75,0.2);
            border-radius: 10px; font-size: 12px; color: rgba(232,184,75,0.7);
            line-height: 1.6;
        }
    </style>
</head>
<body>

<div class="login-box">
    <a href="../index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
    <div class="shield-icon">🛡️</div>
    <h2>Admin Access</h2>
    <p class="subtitle">Restricted to authorized personnel only</p>
    <?php if ($error): ?>
    <div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Username</label>
            <div class="input-wrap">
                <i class="fas fa-user"></i>
                <input type="text" name="username" placeholder="Enter admin username" required>
            </div>
        </div>
        <div class="form-group">
            <label>Password</label>
            <div class="input-wrap">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Enter password" required>
            </div>
        </div>
        <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp;Login to Admin Panel</button>
    </form>
</div>
</body>
</html>
