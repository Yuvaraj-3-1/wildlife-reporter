<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not admin
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit();
}

$admin_name = $_SESSION['user_name'] ?? 'Administrator';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Admin Panel</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .admin-header { background: #1a3a1a; }
        .admin-header .logo a, .admin-header .nav-link { color: #c8e6c9; }
        .admin-main { padding: 2rem 0 4rem; background: #f4faf2; }
        .admin-stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; }
        .admin-stat-card { background: white; padding: 1.5rem; border-radius: 24px; display: flex; align-items: center; gap: 1rem; border: 1px solid #d0e8cf; }
        .admin-stat-card i { font-size: 2.5rem; color: #2e7d32; }
        .admin-stat-card h3 { font-size: 1.8rem; margin: 0; color: #1b5e20; }
        .admin-panels { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .admin-panel { background: white; border-radius: 28px; padding: 1.5rem; border: 1px solid #d4e8d2; }
        .admin-panel h3 { margin-bottom: 1.2rem; color: #1b5e20; }
        .admin-table { width: 100%; border-collapse: collapse; }
        .admin-table th, .admin-table td { text-align: left; padding: 0.75rem 0.5rem; border-bottom: 1px solid #e0f0de; }
        .status { padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status.pending { background: #fff3e0; color: #e67e22; }
        .status.in-progress { background: #e3f2fd; color: #1976d2; }
        .status.resolved { background: #e8f5e9; color: #2e7d32; }
        .status.active { background: #e8f5e9; color: #2e7d32; }
        .btn-small { padding: 0.3rem 0.8rem; background: #2e7d32; color: white; border: none; border-radius: 20px; cursor: pointer; font-size: 0.75rem; text-decoration: none; display: inline-block; }
        @media (max-width: 860px) { .admin-panels { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <header class="site-header admin-header">
        <div class="container nav-container"><div class="logo"><a href="admin.php"><i class="fas fa-leaf"></i> WildGuard Admin</a></div><nav class="main-nav"><ul><li><a href="admin.php" class="active">Dashboard</a></li><li><a href="admin-reports.php">Reports</a></li><li><a href="admin-users.php">Users</a></li><li><a href="index.php">View Site</a></li><li><a href="logout.php" class="nav-btn" style="background: #c33;">Logout</a></li></ul></nav><div class="mobile-toggle"><i class="fas fa-bars"></i></div></div>
    </header>

    <main class="admin-main">
        <div class="container">
            <div class="admin-welcome"><h1>Administrator Control Panel</h1><p>Welcome back, <?php echo htmlspecialchars($admin_name); ?>! Manage users, review incident reports, and oversee conservation efforts.</p></div>
            <div class="admin-stats-grid"><div class="admin-stat-card"><i class="fas fa-flag"></i><div><h3>12</h3><p>Pending Reports</p></div></div><div class="admin-stat-card"><i class="fas fa-users"></i><div><h3>1,247</h3><p>Registered Users</p></div></div><div class="admin-stat-card"><i class="fas fa-check-circle"></i><div><h3>892</h3><p>Resolved Cases</p></div></div><div class="admin-stat-card"><i class="fas fa-envelope"></i><div><h3>8</h3><p>Unread Messages</p></div></div></div>
            <div class="admin-panels">
                <div class="admin-panel"><h3><i class="fas fa-clipboard-list"></i> Recent Incident Reports</h3><table class="admin-table"><thead><tr><th>ID</th><th>Location</th><th>Type</th><th>Status</th><th>Action</th></tr></thead><tbody><tr><td>#WR-2341</td><td>Amboseli, Kenya</td><td>Poaching</td><td><span class="status pending">Pending</span></td><td><a href="#" class="btn-small">Review</a></td></tr><tr><td>#WR-2340</td><td>Borneo Forest</td><td>Deforestation</td><td><span class="status in-progress">In Progress</span></td><td><a href="#" class="btn-small">Review</a></td></tr><tr><td>#WR-2339</td><td>Amazon Basin</td><td>Illegal Trade</td><td><span class="status pending">Pending</span></td><td><a href="#" class="btn-small">Review</a></td></tr></tbody></table><div style="margin-top: 1rem; text-align: right;"><a href="admin-reports.php" class="btn-small">View All Reports →</a></div></div>
                <div class="admin-panel"><h3><i class="fas fa-user-shield"></i> User Management</h3><table class="admin-table"><thead><tr><th>User</th><th>Role</th><th>Reports</th><th>Status</th><th>Action</th></tr></thead><tbody><tr><td>john.ngo@wild.org</td><td>Field Officer</td><td>23</td><td><span class="status active">Active</span></td><td><a href="#" class="btn-small">Edit</a></td></tr><tr><td>sarah.conservation</td><td>Volunteer</td><td>12</td><td><span class="status active">Active</span></td><td><a href="#" class="btn-small">Edit</a></td></tr><tr><td>ranger.kenya</td><td>Ranger</td><td>47</td><td><span class="status active">Active</span></td><td><a href="#" class="btn-small">Edit</a></td></tr></tbody></table><div style="margin-top: 1rem; text-align: right;"><a href="admin-users.php" class="btn-small">Manage Users →</a></div></div>
            </div>
        </div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard Admin</h3><p>Secure administrative portal for wildlife conservation management.</p></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard | Admin Access Only</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>