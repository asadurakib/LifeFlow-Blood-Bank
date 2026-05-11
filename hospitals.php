<?php
require_once '../includes/config.php';
requireLogin('admin', 'login.php');
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM hospitals WHERE id=$id");
    redirect('hospitals.php');
}
$hospitals = mysqli_query($conn, "SELECT * FROM hospitals ORDER BY created_at DESC");
$total = mysqli_num_rows($hospitals);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Hospitals — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root{--crimson:#C0152A;--crimson-light:#E63950;--dark:#0d0103;--sidebar-bg:#110204;--card-bg:rgba(255,255,255,0.03);--border:rgba(255,255,255,0.08);--text:#fff;--text-dim:rgba(255,255,255,0.5)}
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'DM Sans',sans-serif;background:var(--dark);color:var(--text);display:flex;min-height:100vh}
        .sidebar{width:260px;background:var(--sidebar-bg);border-right:1px solid rgba(192,21,42,0.2);padding:0;display:flex;flex-direction:column;position:fixed;height:100vh;overflow-y:auto}
        .sidebar-logo{padding:28px 24px;border-bottom:1px solid rgba(192,21,42,0.15);display:flex;align-items:center;gap:12px}
        .logo-icon{width:40px;height:40px;background:linear-gradient(135deg,var(--crimson-light),var(--crimson));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px}
        .logo-text{font-family:'Playfair Display',serif;font-size:20px;font-weight:900}.logo-text span{color:var(--crimson-light)}
        .sidebar-nav{flex:1;padding:20px 0}
        .nav-section{padding:8px 20px 4px;font-size:11px;font-weight:600;letter-spacing:2px;color:rgba(255,255,255,0.25);text-transform:uppercase}
        .nav-item{display:flex;align-items:center;gap:12px;padding:12px 24px;margin:2px 12px;border-radius:12px;text-decoration:none;color:var(--text-dim);font-size:14px;font-weight:500;transition:all 0.2s}
        .nav-item:hover,.nav-item.active{background:rgba(192,21,42,0.12);color:white;border-left:3px solid var(--crimson)}
        .nav-item i{width:18px;text-align:center}
        .sidebar-footer{padding:20px 24px;border-top:1px solid rgba(255,255,255,0.06)}
        .logout-btn{display:flex;align-items:center;gap:10px;color:rgba(255,100,100,0.8);text-decoration:none;font-size:14px;font-weight:500}
        .main{margin-left:260px;flex:1;padding:40px}
        .page-header{margin-bottom:32px;display:flex;align-items:center;justify-content:space-between}
        .page-header h1{font-family:'Playfair Display',serif;font-size:32px;font-weight:900}
        .count-info{color:var(--text-dim);font-size:14px;margin-top:4px}
        .table-card{background:var(--card-bg);border:1px solid var(--border);border-radius:20px;overflow:hidden}
        table{width:100%;border-collapse:collapse}
        th{padding:12px 20px;font-size:12px;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;color:var(--text-dim);background:rgba(255,255,255,0.02);text-align:left}
        td{padding:14px 20px;font-size:14px;border-top:1px solid rgba(255,255,255,0.04)}
        tr:hover td{background:rgba(192,21,42,0.04)}
        .btn-sm{padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block}
        .btn-danger{background:rgba(192,21,42,0.2);color:var(--crimson-light)}
        .btn-danger:hover{background:var(--crimson);color:white}
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo"><div class="logo-icon">🩸</div><div class="logo-text">Life<span>Flow</span></div></div>
    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section">Management</div>
        <a href="donors.php" class="nav-item"><i class="fas fa-users"></i> All Donors</a>
        <a href="hospitals.php" class="nav-item active"><i class="fas fa-hospital"></i> All Hospitals</a>
        <a href="requests.php" class="nav-item"><i class="fas fa-tint"></i> Blood Requests</a>
        <a href="emergency.php" class="nav-item"><i class="fas fa-exclamation-triangle"></i> Emergencies</a>
    </nav>
    <div class="sidebar-footer"><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</aside>
<main class="main">
    <div class="page-header">
        <div><h1>All Hospitals</h1><p class="count-info"><?= $total ?> hospitals registered</p></div>
    </div>
    <div class="table-card">
        <table>
            <thead><tr><th>#</th><th>Hospital Name</th><th>Email</th><th>Phone</th><th>City</th><th>License</th><th>Joined</th><th>Action</th></tr></thead>
            <tbody>
            <?php $i=1; while ($h = mysqli_fetch_assoc($hospitals)): ?>
            <tr>
                <td style="color:rgba(255,255,255,0.3)"><?= $i++ ?></td>
                <td><strong><?= htmlspecialchars($h['hospital_name']) ?></strong></td>
                <td style="color:rgba(255,255,255,0.5)"><?= htmlspecialchars($h['email']) ?></td>
                <td><?= htmlspecialchars($h['phone']) ?></td>
                <td><?= htmlspecialchars($h['city']) ?></td>
                <td><?= htmlspecialchars($h['license_no']) ?></td>
                <td><?= date('d M Y', strtotime($h['created_at'])) ?></td>
                <td><a href="?delete=<?= $h['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Delete this hospital?')">Delete</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
