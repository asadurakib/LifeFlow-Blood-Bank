<?php
require_once '../includes/config.php';
requireLogin('donor', 'login.php');
$donor_id = $_SESSION['donor_id'];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = sanitize($_POST['phone']);
    $city = sanitize($_POST['city']);
    $address = sanitize($_POST['address']);
    $last_donation = sanitize($_POST['last_donation']);
    mysqli_query($conn, "UPDATE donors SET phone='$phone',city='$city',address='$address',last_donation='$last_donation' WHERE id=$donor_id");
    $success = 'Profile updated successfully!';
}

$donor = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM donors WHERE id=$donor_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile — Donor</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:#0d0103;color:white;display:flex;min-height:100vh}
        .sidebar{width:250px;background:#060101;border-right:1px solid rgba(74,222,128,0.1);display:flex;flex-direction:column;position:fixed;height:100vh}
        .sidebar-logo{padding:24px;border-bottom:1px solid rgba(74,222,128,0.1);display:flex;align-items:center;gap:12px}
        .logo-icon{width:40px;height:40px;background:linear-gradient(135deg,#4ade80,#16a34a);border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px}
        .logo-text{font-family:'Playfair Display',serif;font-size:20px;font-weight:900}.logo-text span{color:#4ade80}
        .donor-info{padding:20px 24px;border-bottom:1px solid rgba(255,255,255,0.05)}
        .donor-name{font-weight:600;font-size:15px}
        .donor-blood{display:inline-block;background:rgba(192,21,42,0.2);color:#E63950;padding:3px 10px;border-radius:50px;font-size:13px;font-weight:700;margin-top:4px}
        .sidebar-nav{flex:1;padding:16px 0}
        .nav-item{display:flex;align-items:center;gap:12px;padding:12px 24px;margin:2px 12px;border-radius:12px;text-decoration:none;color:rgba(255,255,255,0.5);font-size:14px;font-weight:500;transition:all 0.2s}
        .nav-item:hover,.nav-item.active{background:rgba(74,222,128,0.08);color:white;border-left:3px solid #4ade80}
        .nav-item i{width:18px;text-align:center}
        .sidebar-footer{padding:20px 24px;border-top:1px solid rgba(255,255,255,0.06)}
        .logout-btn{display:flex;align-items:center;gap:10px;color:rgba(255,100,100,0.7);text-decoration:none;font-size:14px;font-weight:500}
        .main{margin-left:250px;flex:1;padding:40px}
        .page-header{margin-bottom:32px}
        .page-header h1{font-family:'Playfair Display',serif;font-size:32px;font-weight:900}
        .profile-card{background:rgba(255,255,255,0.03);border:1px solid rgba(255,255,255,0.08);border-radius:20px;padding:36px;margin-bottom:24px}
        .profile-card h3{font-family:'Playfair Display',serif;font-size:20px;font-weight:700;margin-bottom:24px;color:#4ade80}
        .info-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
        .info-item label{font-size:12px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:rgba(255,255,255,0.35);display:block;margin-bottom:6px}
        .info-item .value{font-size:15px;font-weight:500;color:white}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px}
        .form-grid .full{grid-column:1/-1}
        .form-group{display:flex;flex-direction:column;gap:7px}
        .form-group label{font-size:13px;font-weight:500;color:rgba(255,255,255,0.55)}
        .input-wrap{position:relative}
        .input-wrap i{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:rgba(255,255,255,0.25);font-size:13px}
        input,select{width:100%;padding:12px 14px 12px 38px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;color:white;font-family:'DM Sans',sans-serif;font-size:14px;transition:all 0.3s;outline:none}
        select option{background:#060101}
        input:focus,select:focus{border-color:rgba(74,222,128,0.5);box-shadow:0 0 0 3px rgba(74,222,128,0.08)}
        .btn-update{padding:13px 28px;background:linear-gradient(135deg,#4ade80,#16a34a);color:white;border:none;border-radius:10px;font-family:'DM Sans',sans-serif;font-size:15px;font-weight:600;cursor:pointer;transition:all 0.3s;box-shadow:0 6px 20px rgba(22,163,74,0.3)}
        .btn-update:hover{transform:translateY(-2px);box-shadow:0 10px 28px rgba(22,163,74,0.45)}
        .success-msg{background:rgba(40,200,100,0.1);border:1px solid rgba(40,200,100,0.3);border-radius:10px;padding:12px 16px;margin-bottom:20px;color:#4ade80;font-size:14px;display:flex;align-items:center;gap:8px}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo"><div class="logo-icon">💉</div><div class="logo-text">Life<span>Flow</span></div></div>
    <div class="donor-info">
        <div class="donor-name"><?= htmlspecialchars($donor['full_name']) ?></div>
        <span class="donor-blood"><?= $donor['blood_group'] ?></span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="requests.php" class="nav-item"><i class="fas fa-tint"></i> All Requests</a>
        <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i> My Profile</a>
    </nav>
    <div class="sidebar-footer"><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</aside>
<main class="main">
    <div class="page-header"><h1>My Profile</h1></div>
    <?php if ($success): ?><div class="success-msg"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
    <div class="profile-card">
        <h3>Personal Information</h3>
        <div class="info-grid">
            <div class="info-item"><label>Full Name</label><div class="value"><?= htmlspecialchars($donor['full_name']) ?></div></div>
            <div class="info-item"><label>Email</label><div class="value"><?= htmlspecialchars($donor['email']) ?></div></div>
            <div class="info-item"><label>Blood Group</label><div class="value" style="color:#E63950;font-size:22px;font-family:'Playfair Display',serif;font-weight:900"><?= $donor['blood_group'] ?></div></div>
            <div class="info-item"><label>Age / Gender</label><div class="value"><?= $donor['age'] ?> years / <?= $donor['gender'] ?></div></div>
            <div class="info-item"><label>Member Since</label><div class="value"><?= date('d F Y', strtotime($donor['created_at'])) ?></div></div>
            <div class="info-item"><label>Status</label><div class="value"><span style="color:<?= $donor['is_available']?'#4ade80':'#f87171' ?>"><?= $donor['is_available']?'✓ Available to Donate':'✗ Unavailable' ?></span></div></div>
        </div>
    </div>
    <div class="profile-card">
        <h3>Update Profile</h3>
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Phone</label>
                    <div class="input-wrap"><i class="fas fa-phone"></i>
                    <input type="text" name="phone" value="<?= htmlspecialchars($donor['phone']) ?>"></div>
                </div>
                <div class="form-group">
                    <label>City</label>
                    <div class="input-wrap"><i class="fas fa-city"></i>
                    <input type="text" name="city" value="<?= htmlspecialchars($donor['city']) ?>"></div>
                </div>
                <div class="form-group">
                    <label>Address</label>
                    <div class="input-wrap"><i class="fas fa-home"></i>
                    <input type="text" name="address" value="<?= htmlspecialchars($donor['address']) ?>"></div>
                </div>
                <div class="form-group">
                    <label>Last Donation Date</label>
                    <div class="input-wrap"><i class="fas fa-calendar"></i>
                    <input type="date" name="last_donation" value="<?= $donor['last_donation'] ?>"></div>
                </div>
            </div>
            <div style="margin-top:20px"><button type="submit" class="btn-update"><i class="fas fa-save"></i> &nbsp; Update Profile</button></div>
        </form>
    </div>
</main>
</body>
</html>
