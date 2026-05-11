<?php
require_once '../includes/config.php';
requireLogin('admin', 'login.php');

// Handle delete donor
if (isset($_GET['delete_donor'])) {
    $id = (int)$_GET['delete_donor'];
    mysqli_query($conn, "DELETE FROM donors WHERE id=$id");
    redirect('dashboard.php');
}

// Handle delete hospital
if (isset($_GET['delete_hospital'])) {
    $id = (int)$_GET['delete_hospital'];
    mysqli_query($conn, "DELETE FROM hospitals WHERE id=$id");
    redirect('dashboard.php');
}

// Fetch stats
$total_donors = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM donors"))['c'];
$total_hospitals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM hospitals"))['c'];
$total_requests = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM blood_requests"))['c'];
$emergency_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM emergency_alerts WHERE is_active=1"))['c'];

$donors = mysqli_query($conn, "SELECT * FROM donors ORDER BY created_at DESC LIMIT 10");
$hospitals = mysqli_query($conn, "SELECT * FROM hospitals ORDER BY created_at DESC LIMIT 10");
$requests = mysqli_query($conn, "SELECT r.*, h.hospital_name FROM blood_requests r JOIN hospitals h ON r.hospital_id=h.id ORDER BY r.created_at DESC LIMIT 10");
$emergencies = mysqli_query($conn, "SELECT e.*, h.hospital_name FROM emergency_alerts e JOIN hospitals h ON e.hospital_id=h.id WHERE e.is_active=1 ORDER BY e.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — LifeFlow</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --crimson: #C0152A; --crimson-light: #E63950;
            --dark: #0d0103; --sidebar-bg: #110204;
            --card-bg: rgba(255,255,255,0.03);
            --border: rgba(255,255,255,0.08);
            --text: #fff; --text-dim: rgba(255,255,255,0.5);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--dark); color:var(--text); display:flex; min-height:100vh; }

        /* SIDEBAR */
        .sidebar {
            width: 260px; background: var(--sidebar-bg);
            border-right: 1px solid rgba(192,21,42,0.2);
            padding: 0; display: flex; flex-direction: column;
            position: fixed; height: 100vh; overflow-y: auto;
        }
        .sidebar-logo {
            padding: 28px 24px;
            border-bottom: 1px solid rgba(192,21,42,0.15);
            display: flex; align-items: center; gap: 12px;
        }
        .logo-icon { width:40px;height:40px; background:linear-gradient(135deg,var(--crimson-light),var(--crimson)); border-radius:12px; display:flex;align-items:center;justify-content:center;font-size:18px; }
        .logo-text { font-family:'Playfair Display',serif; font-size:20px; font-weight:900; }
        .logo-text span { color:var(--crimson-light); }
        .sidebar-nav { flex:1; padding:20px 0; }
        .nav-section { padding: 8px 20px 4px; font-size:11px; font-weight:600; letter-spacing:2px; color:rgba(255,255,255,0.25); text-transform:uppercase; }
        .nav-item {
            display:flex; align-items:center; gap:12px;
            padding:12px 24px; margin:2px 12px;
            border-radius:12px; text-decoration:none; color:var(--text-dim);
            font-size:14px; font-weight:500; transition:all 0.2s;
        }
        .nav-item:hover, .nav-item.active {
            background:rgba(192,21,42,0.12);
            color:white; border-left:3px solid var(--crimson);
        }
        .nav-item i { width:18px; text-align:center; }
        .sidebar-footer { padding:20px 24px; border-top:1px solid rgba(255,255,255,0.06); }
        .logout-btn {
            display:flex; align-items:center; gap:10px; color:rgba(255,100,100,0.8);
            text-decoration:none; font-size:14px; font-weight:500; transition:color 0.2s;
        }
        .logout-btn:hover { color:#ff6b80; }

        /* MAIN */
        .main { margin-left:260px; flex:1; padding:40px; }

        .page-header { margin-bottom:36px; }
        .page-header h1 { font-family:'Playfair Display',serif; font-size:34px; font-weight:900; }
        .page-header p { color:var(--text-dim); font-size:14px; margin-top:6px; }

        /* STAT CARDS */
        .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:36px; }
        .stat-card {
            background:var(--card-bg); border:1px solid var(--border);
            border-radius:20px; padding:28px 24px; position:relative; overflow:hidden;
            transition:all 0.3s;
        }
        .stat-card:hover { border-color:rgba(192,21,42,0.4); transform:translateY(-3px); }
        .stat-card::before {
            content:''; position:absolute; top:-20px; right:-20px;
            width:80px;height:80px; border-radius:50%;
            background:radial-gradient(circle, rgba(192,21,42,0.15) 0%, transparent 70%);
        }
        .stat-icon { font-size:28px; margin-bottom:16px; }
        .stat-val { font-family:'Playfair Display',serif; font-size:40px; font-weight:700; color:var(--crimson-light); }
        .stat-name { font-size:13px; color:var(--text-dim); margin-top:6px; font-weight:400; }

        /* SECTION */
        .section-title { font-family:'Playfair Display',serif; font-size:22px; font-weight:700; margin-bottom:20px; }

        /* TABLE */
        .table-card {
            background:var(--card-bg); border:1px solid var(--border);
            border-radius:20px; overflow:hidden; margin-bottom:28px;
        }
        .table-header {
            padding:20px 24px; border-bottom:1px solid var(--border);
            display:flex; justify-content:space-between; align-items:center;
        }
        .table-title { font-weight:600; font-size:16px; }
        table { width:100%; border-collapse:collapse; }
        th { padding:12px 20px; font-size:12px; font-weight:600; letter-spacing:0.5px; text-transform:uppercase; color:var(--text-dim); background:rgba(255,255,255,0.02); text-align:left; }
        td { padding:14px 20px; font-size:14px; border-top:1px solid rgba(255,255,255,0.04); }
        tr:hover td { background:rgba(192,21,42,0.04); }
        .badge {
            padding:4px 12px; border-radius:50px; font-size:12px; font-weight:600;
        }
        .badge-green { background:rgba(40,200,100,0.15); color:#4ade80; }
        .badge-red { background:rgba(192,21,42,0.15); color:var(--crimson-light); }
        .badge-yellow { background:rgba(250,200,50,0.15); color:#fbbf24; }
        .badge-blue { background:rgba(50,120,250,0.15); color:#60a5fa; }
        .badge-emergency { background:rgba(192,21,42,0.3); color:#ff6b80; border:1px solid rgba(192,21,42,0.5); animation:pulse 1.5s infinite; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:0.6} }

        .btn-sm {
            padding:6px 14px; border-radius:8px; font-size:12px; font-weight:600;
            border:none; cursor:pointer; transition:all 0.2s; text-decoration:none; display:inline-block;
        }
        .btn-danger { background:rgba(192,21,42,0.2); color:var(--crimson-light); }
        .btn-danger:hover { background:var(--crimson); color:white; }
        .btn-success { background:rgba(40,200,100,0.15); color:#4ade80; }
        .btn-success:hover { background:#16a34a; color:white; }

        /* QUICK ACTIONS */
        .actions-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:36px; }
        .action-card {
            background:var(--card-bg); border:1px solid var(--border); border-radius:16px;
            padding:22px; text-align:center; cursor:pointer; transition:all 0.3s; text-decoration:none; color:white;
        }
        .action-card:hover { border-color:rgba(192,21,42,0.5); background:rgba(192,21,42,0.08); transform:translateY(-3px); }
        .action-icon { font-size:28px; margin-bottom:10px; }
        .action-name { font-size:14px; font-weight:600; }
        .action-desc { font-size:12px; color:var(--text-dim); margin-top:4px; }
    </style>
</head>
<body>


<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🩸</div>
        <div class="logo-text">Life<span>Flow</span></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <a href="dashboard.php" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>

        <div class="nav-section">Management</div>
        <a href="donors.php" class="nav-item"><i class="fas fa-users"></i> All Donors</a>
        <a href="hospitals.php" class="nav-item"><i class="fas fa-hospital"></i> All Hospitals</a>
        <a href="requests.php" class="nav-item"><i class="fas fa-tint"></i> Blood Requests</a>
        <a href="emergency.php" class="nav-item"><i class="fas fa-exclamation-triangle"></i> Emergencies</a>
    </nav>
    <div class="sidebar-footer">
        <a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</aside>

<!-- MAIN CONTENT -->
<main class="main">
    <div class="page-header">
        <h1>Admin Dashboard</h1>
        <p>Welcome back, <strong><?= $_SESSION['admin_name'] ?></strong> — here's your system overview</p>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">💉</div>
            <div class="stat-val"><?= $total_donors ?></div>
            <div class="stat-name">Registered Donors</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏥</div>
            <div class="stat-val"><?= $total_hospitals ?></div>
            <div class="stat-name">Partner Hospitals</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📋</div>
            <div class="stat-val"><?= $total_requests ?></div>
            <div class="stat-name">Blood Requests</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🚨</div>
            <div class="stat-val"><?= $emergency_count ?></div>
            <div class="stat-name">Active Emergencies</div>
        </div>
    </div>

    <!-- EMERGENCIES -->
    <?php if ($emergency_count > 0): ?>
    <div class="table-card" style="border-color:rgba(192,21,42,0.5);">
        <div class="table-header">
            <span class="table-title">🚨 Active Emergency Alerts</span>
        </div>
        <table>
            <thead><tr><th>Hospital</th><th>Blood Group</th><th>Message</th><th>Time</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($e = mysqli_fetch_assoc($emergencies)): ?>
            <tr>
                <td><?= htmlspecialchars($e['hospital_name']) ?></td>
                <td><span class="badge badge-emergency"><?= $e['blood_group'] ?></span></td>
                <td><?= htmlspecialchars($e['message']) ?></td>
                <td><?= date('d M Y, H:i', strtotime($e['created_at'])) ?></td>
                <td><a href="resolve_emergency.php?id=<?= $e['id'] ?>" class="btn-sm btn-success">Resolve</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>

    <!-- RECENT REQUESTS -->
    <div class="table-card">
        <div class="table-header">
            <span class="table-title">Recent Blood Requests</span>
        </div>
        <table>
            <thead><tr><th>Patient</th><th>Hospital</th><th>Blood Group</th><th>Units</th><th>Urgency</th><th>Status</th><th>Date</th></tr></thead>
            <tbody>
            <?php while ($r = mysqli_fetch_assoc($requests)): ?>
            <tr>
                <td><?= htmlspecialchars($r['patient_name']) ?></td>
                <td><?= htmlspecialchars($r['hospital_name']) ?></td>
                <td><strong style="color:#E63950"><?= $r['blood_group'] ?></strong></td>
                <td><?= $r['units_needed'] ?></td>
                <td>
                    <span class="badge <?= $r['urgency']==='Emergency'?'badge-emergency':($r['urgency']==='Urgent'?'badge-yellow':'badge-blue') ?>">
                        <?= $r['urgency'] ?>
                    </span>
                </td>
                <td>
                    <span class="badge <?= $r['status']==='Fulfilled'?'badge-green':($r['status']==='Cancelled'?'badge-red':'badge-yellow') ?>">
                        <?= $r['status'] ?>
                    </span>
                </td>
                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- DONORS TABLE -->
    <div class="table-card">
        <div class="table-header">
            <span class="table-title">Recent Donors</span>
            <a href="donors.php" style="font-size:13px;color:#E63950;text-decoration:none;">View All →</a>
        </div>
        <table>
            <thead><tr><th>Name</th><th>Blood Group</th><th>City</th><th>Phone</th><th>Available</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($d = mysqli_fetch_assoc($donors)): ?>
            <tr>
                <td><?= htmlspecialchars($d['full_name']) ?></td>
                <td><strong style="color:#E63950"><?= $d['blood_group'] ?></strong></td>
                <td><?= htmlspecialchars($d['city']) ?></td>
                <td><?= htmlspecialchars($d['phone']) ?></td>
                <td><span class="badge <?= $d['is_available']?'badge-green':'badge-red' ?>"><?= $d['is_available']?'Available':'Unavailable' ?></span></td>
                <td><a href="?delete_donor=<?= $d['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Delete this donor?')">Delete</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- HOSPITALS TABLE -->
    <div class="table-card">
        <div class="table-header">
            <span class="table-title">Registered Hospitals</span>
            <a href="hospitals.php" style="font-size:13px;color:#E63950;text-decoration:none;">View All →</a>
        </div>
        <table>
            <thead><tr><th>Hospital Name</th><th>City</th><th>Phone</th><th>License</th><th>Action</th></tr></thead>
            <tbody>
            <?php while ($h = mysqli_fetch_assoc($hospitals)): ?>
            <tr>
                <td><?= htmlspecialchars($h['hospital_name']) ?></td>
                <td><?= htmlspecialchars($h['city']) ?></td>
                <td><?= htmlspecialchars($h['phone']) ?></td>
                <td><?= htmlspecialchars($h['license_no']) ?></td>
                <td><a href="?delete_hospital=<?= $h['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Delete this hospital?')">Delete</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
