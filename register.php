<?php
require_once '../includes/config.php';
if (isLoggedIn('donor')) redirect('dashboard.php');

$error = ''; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $phone = sanitize($_POST['phone']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $blood_group = sanitize($_POST['blood_group']);
    $age = (int)$_POST['age'];
    $gender = sanitize($_POST['gender']);
    $address = sanitize($_POST['address']);
    $city = sanitize($_POST['city']);

    if ($password !== $confirm) {
        $error = 'Passwords do not match!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($age < 18 || $age > 65) {
        $error = 'Donor age must be between 18 and 65.';
    } else {
        $check = mysqli_query($conn, "SELECT id FROM donors WHERE email='$email'");
        if (mysqli_num_rows($check) > 0) {
            $error = 'Email is already registered!';
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO donors (full_name,email,password,phone,blood_group,age,gender,address,city)
                    VALUES ('$full_name','$email','$hashed','$phone','$blood_group',$age,'$gender','$address','$city')";
            if (mysqli_query($conn, $sql)) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donor Registration — LifeFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family:'DM Sans',sans-serif;
            background:#0d0103; color:white; min-height:100vh;
            padding:40px 20px;
        }
        body::before {
            content:''; position:fixed; inset:0;
            background:radial-gradient(ellipse at 60% 20%, rgba(192,21,42,0.18) 0%, transparent 55%);
            pointer-events:none;
        }
        .container {
            max-width:780px; margin:0 auto; position:relative;
        }
        .back-link {
            display:inline-flex; align-items:center; gap:8px;
            color:rgba(255,255,255,0.4); text-decoration:none; font-size:14px;
            margin-bottom:28px; transition:color 0.2s;
        }
        .back-link:hover { color:white; }
        .form-card {
            background:rgba(255,255,255,0.03);
            border:1px solid rgba(192,21,42,0.25);
            border-radius:28px; padding:50px 48px;
            backdrop-filter:blur(10px);
        }
        .form-header { text-align:center; margin-bottom:40px; }
        .header-icon {
            width:72px; height:72px;
            background:linear-gradient(135deg,#E63950,#C0152A);
            border-radius:22px; margin:0 auto 20px;
            display:flex; align-items:center; justify-content:center;
            font-size:32px;
            box-shadow:0 10px 30px rgba(192,21,42,0.5);
        }
        h2 { font-family:'Playfair Display',serif; font-size:34px; font-weight:900; margin-bottom:8px; }
        .subtitle { color:rgba(255,255,255,0.4); font-size:15px; }

        .form-grid { display:grid; grid-template-columns:1fr 1fr; gap:20px; }
        .form-grid .full { grid-column:1/-1; }
        .form-group { display:flex; flex-direction:column; gap:8px; }
        label { font-size:13px; font-weight:500; color:rgba(255,255,255,0.6); letter-spacing:0.3px; }
        .input-wrap { position:relative; }
        .input-wrap i { position:absolute; left:16px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,0.25); font-size:14px; }
        input, select, textarea {
            width:100%; padding:14px 16px 14px 44px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:12px; color:white;
            font-family:'DM Sans',sans-serif; font-size:15px;
            transition:all 0.3s; outline:none;
        }
        select option { background:#1a0305; }
        textarea { min-height:90px; resize:vertical; padding-top:14px; }
        input:focus, select:focus, textarea:focus {
            background:rgba(255,255,255,0.07);
            border-color:rgba(192,21,42,0.6);
            box-shadow:0 0 0 3px rgba(192,21,42,0.1);
        }
        .btn-submit {
            width:100%; padding:16px; margin-top:12px;
            background:linear-gradient(135deg,#E63950,#C0152A);
            color:white; border:none; border-radius:12px;
            font-family:'DM Sans',sans-serif; font-size:16px; font-weight:600;
            cursor:pointer; transition:all 0.3s;
            box-shadow:0 8px 25px rgba(192,21,42,0.4);
        }
        .btn-submit:hover { transform:translateY(-2px); box-shadow:0 14px 35px rgba(192,21,42,0.55); }
        .login-link { text-align:center; margin-top:20px; color:rgba(255,255,255,0.4); font-size:14px; }
        .login-link a { color:#E63950; text-decoration:none; font-weight:600; }
        .error-msg, .success-msg {
            border-radius:10px; padding:14px 18px; margin-bottom:20px; font-size:14px;
            display:flex; align-items:center; gap:10px;
        }
        .error-msg { background:rgba(192,21,42,0.15); border:1px solid rgba(192,21,42,0.4); color:#ff6b80; }
        .success-msg { background:rgba(40,200,100,0.1); border:1px solid rgba(40,200,100,0.3); color:#4ade80; }
        .divider { border:none; border-top:1px solid rgba(255,255,255,0.06); margin:28px 0; }
        .section-label { font-family:'Playfair Display',serif; font-size:16px; font-weight:700; margin-bottom:20px; color:rgba(255,255,255,0.7); }

        @media(max-width:600px) {
            .form-card { padding:32px 24px; }
            .form-grid { grid-template-columns:1fr; }
        }
    </style>
</head>
<body>

<div class="container">
    <a href="../index.php" class="back-link"><i class="fas fa-arrow-left"></i> Back to Home</a>
    <div class="form-card">
        <div class="form-header">
            <div class="header-icon">💉</div>
            <h2>Become a Donor</h2>
            <p class="subtitle">Join thousands of heroes saving lives across Bangladesh</p>
        </div>
        <?php if ($error): ?><div class="error-msg"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div><?php endif; ?>
        <?php if ($success): ?><div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success ?> <a href="login.php" style="color:#4ade80;margin-left:8px">Login Now →</a></div><?php endif; ?>

        <form method="POST">
            <p class="section-label">Personal Information</p>
            <div class="form-grid">
                <div class="form-group full">
                    <label>Full Name *</label>
                    <div class="input-wrap"><i class="fas fa-user"></i>
                    <input type="text" name="full_name" placeholder="Your full name" required></div>
                </div>
                <div class="form-group">
                    <label>Email Address *</label>
                    <div class="input-wrap"><i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="example@email.com" required></div>
                </div>
                <div class="form-group">
                    <label>Phone Number *</label>
                    <div class="input-wrap"><i class="fas fa-phone"></i>
                    <input type="text" name="phone" placeholder="01XXXXXXXXX" required></div>
                </div>
                <div class="form-group">
                    <label>Age *</label>
                    <div class="input-wrap"><i class="fas fa-birthday-cake"></i>
                    <input type="number" name="age" placeholder="18-65" min="18" max="65" required></div>
                </div>
                <div class="form-group">
                    <label>Gender *</label>
                    <div class="input-wrap"><i class="fas fa-venus-mars"></i>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                    </select></div>
                </div>
            </div>

            <hr class="divider">
            <p class="section-label">Blood Information</p>
            <div class="form-grid">
                <div class="form-group">
                    <label>Blood Group *</label>
                    <div class="input-wrap"><i class="fas fa-tint"></i>
                    <select name="blood_group" required>
                        <option value="">Select Blood Group</option>
                        <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
                        <option value="<?=$bg?>"><?=$bg?></option>
                        <?php endforeach; ?>
                    </select></div>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <div class="input-wrap"><i class="fas fa-map-marker-alt"></i>
                    <input type="text" name="city" placeholder="Your city"></div>
                </div>
                <div class="form-group full">
                    <label>Address</label>
                    <div class="input-wrap"><i class="fas fa-home"></i>
                    <input type="text" name="address" placeholder="Full address"></div>
                </div>
            </div>

            <hr class="divider">
            <p class="section-label">Set Password</p>
            <div class="form-grid">
                <div class="form-group">
                    <label>Password *</label>
                    <div class="input-wrap"><i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Min 6 characters" required></div>
                </div>
                <div class="form-group">
                    <label>Confirm Password *</label>
                    <div class="input-wrap"><i class="fas fa-lock"></i>
                    <input type="password" name="confirm_password" placeholder="Repeat password" required></div>
                </div>
            </div>

            <button type="submit" class="btn-submit"><i class="fas fa-user-plus"></i> &nbsp; Register as Donor</button>
        </form>
        <p class="login-link">Already registered? <a href="login.php">Login here</a></p>
    </div>
</div>
</body>
</html>
