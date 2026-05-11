<?php
require_once '../includes/config.php';
requireLogin('admin', 'login.php');

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM donors WHERE id=$id");
    redirect('donors.php');
}

$filter_bg = isset($_GET['bg']) ? sanitize($_GET['bg']) : '';
$search = isset($_GET['search']) ? sanitize($_GET['search']) : '';

$where = "WHERE 1=1";
if ($filter_bg) $where .= " AND blood_group='$filter_bg'";
if ($search) $where .= " AND (full_name LIKE '%$search%' OR phone LIKE '%$search%' OR city LIKE '%$search%')";

$donors = mysqli_query($conn, "SELECT * FROM donors $where ORDER BY created_at DESC");
$total = mysqli_num_rows($donors);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Donors — Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --crimson:#C0152A; --crimson-light:#E63950; --dark:#0d0103; --sidebar-bg:#110204; --card-bg:rgba(255,255,255,0.03); --border:rgba(255,255,255,0.08); --text:#fff; --text-dim:rgba(255,255,255,0.5); }
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'DM Sans',sans-serif; background:var(--dark); color:var(--text); display:flex; min-height:100vh; }
        .sidebar { width:260px; background:var(--sidebar-bg); border-right:1px solid rgba(192,21,42,0.2); padding:0; display:flex; flex-direction:column; position:fixed; height:100vh; overflow-y:auto; }
        .sidebar-logo { padding:28px 24px; border-bottom:1px solid rgba(192,21,42,0.15); display:flex; align-items:center; gap:12px; }
        .logo-icon { width:40px;height:40px;background:linear-gradient(135deg,var(--crimson-light),var(--crimson));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:18px; }
        .logo-text { font-family:'Playfair Display',serif;font-size:20px;font-weight:900; }
        .logo-text span { color:var(--crimson-light); }
        .sidebar-nav { flex:1;padding:20px 0; }
        .nav-section { padding:8px 20px 4px;font-size:11px;font-weight:600;letter-spacing:2px;color:rgba(255,255,255,0.25);text-transform:uppercase; }
        .nav-item { display:flex;align-items:center;gap:12px;padding:12px 24px;margin:2px 12px;border-radius:12px;text-decoration:none;color:var(--text-dim);font-size:14px;font-weight:500;transition:all 0.2s; }
        .nav-item:hover,.nav-item.active { background:rgba(192,21,42,0.12);color:white;border-left:3px solid var(--crimson); }
        .nav-item i { width:18px;text-align:center; }
        .sidebar-footer { padding:20px 24px;border-top:1px solid rgba(255,255,255,0.06); }
        .logout-btn { display:flex;align-items:center;gap:10px;color:rgba(255,100,100,0.8);text-decoration:none;font-size:14px;font-weight:500; }
        .main { margin-left:260px;flex:1;padding:40px; }
        .page-header { margin-bottom:32px;display:flex;align-items:center;justify-content:space-between; }
        .page-header h1 { font-family:'Playfair Display',serif;font-size:32px;font-weight:900; }
        .search-bar { display:flex;gap:12px;margin-bottom:24px; }
        .search-bar input { flex:1;padding:12px 18px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;color:white;font-family:'DM Sans',sans-serif;font-size:14px;outline:none; }
        .search-bar input:focus { border-color:rgba(192,21,42,0.5); }
        .search-bar select { padding:12px 18px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);border-radius:10px;color:white;font-family:'DM Sans',sans-serif;font-size:14px;outline:none; }
        .search-bar select option { background:#110204; }
        .table-card { background:var(--card-bg);border:1px solid var(--border);border-radius:20px;overflow:hidden; }
        table { width:100%;border-collapse:collapse; }
        th { padding:12px 20px;font-size:12px;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;color:var(--text-dim);background:rgba(255,255,255,0.02);text-align:left; }
        td { padding:14px 20px;font-size:14px;border-top:1px solid rgba(255,255,255,0.04); }
        tr:hover td { background:rgba(192,21,42,0.04); }
        .badge { padding:4px 12px;border-radius:50px;font-size:12px;font-weight:600; }
        .badge-green { background:rgba(40,200,100,0.15);color:#4ade80; }
        .badge-red { background:rgba(192,21,42,0.15);color:var(--crimson-light); }
        .btn-sm { padding:6px 14px;border-radius:8px;font-size:12px;font-weight:600;border:none;cursor:pointer;transition:all 0.2s;text-decoration:none;display:inline-block; }
        .btn-danger { background:rgba(192,21,42,0.2);color:var(--crimson-light); }
        .btn-danger:hover { background:var(--crimson);color:white; }
        .count-info { color:var(--text-dim);font-size:14px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">🩸</div>
        <div class="logo-text">Life<span>Flow</span></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section">Overview</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section">Management</div>
        <a href="donors.php" class="nav-item active"><i class="fas fa-users"></i> All Donors</a>
        <a href="hospitals.php" class="nav-item"><i class="fas fa-hospital"></i> All Hospitals</a>
        <a href="requests.php" class="nav-item"><i class="fas fa-tint"></i> Blood Requests</a>
        <a href="emergency.php" class="nav-item"><i class="fas fa-exclamation-triangle"></i> Emergencies</a>
    </nav>
    <div class="sidebar-footer"><a href="logout.php" class="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></div>
</aside>
<main class="main">
    <div class="page-header">
        <div>
            <h1>All Donors</h1>
            <p class="count-info"><?= $total ?> donors found</p>
        </div>
    </div>
    <form method="GET" class="search-bar">
        <input type="text" name="search" placeholder="Search by name, phone or city..." value="<?= htmlspecialchars($search) ?>">
        <select name="bg">
            <option value="">All Blood Groups</option>
            <?php foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bg): ?>
            <option value="<?=$bg?>" <?= $filter_bg===$bg?'selected':'' ?>><?=$bg?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" style="padding:12px 24px;background:linear-gradient(135deg,#E63950,#C0152A);color:white;border:none;border-radius:10px;font-weight:600;cursor:pointer;">Search</button>
        <a href="donors.php" style="padding:12px 20px;background:rgba(255,255,255,0.05);color:rgba(255,255,255,0.6);border:1px solid rgba(255,255,255,0.1);border-radius:10px;text-decoration:none;font-size:14px;">Reset</a>
    </form>
    <div class="table-card">
        <table>
            <thead><tr><th>#</th><th>Name</th><th>Blood Group</th><th>Age/Gender</th><th>Phone</th><th>City</th><th>Available</th><th>Joined</th><th>Action</th></tr></thead>
            <tbody>
            <?php $i=1; while ($d = mysqli_fetch_assoc($donors)): ?>
            <tr>
                <td style="color:rgba(255,255,255,0.3)"><?= $i++ ?></td>
                <td><strong><?= htmlspecialchars($d['full_name']) ?></strong><br><small style="color:rgba(255,255,255,0.35)"><?= htmlspecialchars($d['email']) ?></small></td>
                <td><strong style="color:#E63950;font-size:16px"><?= $d['blood_group'] ?></strong></td>
                <td><?= $d['age'] ?> / <?= $d['gender'] ?></td>
                <td><?= htmlspecialchars($d['phone']) ?></td>
                <td><?= htmlspecialchars($d['city']) ?></td>
                <td><span class="badge <?= $d['is_available']?'badge-green':'badge-red' ?>"><?= $d['is_available']?'Yes':'No' ?></span></td>
                <td><?= date('d M Y', strtotime($d['created_at'])) ?></td>
                <td><a href="?delete=<?= $d['id'] ?>" class="btn-sm btn-danger" onclick="return confirm('Delete donor <?= htmlspecialchars($d['full_name']) ?>?')">Delete</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>
