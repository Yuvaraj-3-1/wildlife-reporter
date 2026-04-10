<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION['user_name'] ?? 'Guardian';
$user_email = $_SESSION['user_email'] ?? '';
$member_since = '2024';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | My Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .dashboard-main { padding: 2rem 0 4rem; background: #f9fff8; }
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; }
        .user-badge { background: #e8f5e9; padding: 0.5rem 1.2rem; border-radius: 40px; color: #2e7d32; }
        .dashboard-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; }
        .dash-card { background: white; padding: 1.2rem; border-radius: 24px; display: flex; align-items: center; gap: 1rem; border: 1px solid #c8e6c9; }
        .dash-card i { font-size: 2rem; color: #2e7d32; }
        .dash-card h3 { font-size: 1.6rem; margin: 0; }
        .dashboard-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }
        .dash-panel { background: white; border-radius: 28px; padding: 1.5rem; border: 1px solid #d4e8d2; }
        .dash-panel.full-width { grid-column: span 2; }
        .activity-list { list-style: none; }
        .activity-list li { padding: 0.8rem 0; border-bottom: 1px solid #e8f5e9; display: flex; align-items: center; gap: 0.8rem; }
        .activity-list li i { color: #2e7d32; width: 24px; }
        .update-item { margin-bottom: 1.2rem; padding-bottom: 1rem; border-bottom: 1px solid #e8f5e9; }
        .update-item h4 { color: #1b5e20; margin-bottom: 0.3rem; }
        .update-date { font-size: 0.75rem; color: #7a9e7a; }
        .impact-meter { background: #e8f5e9; border-radius: 40px; height: 20px; overflow: hidden; margin: 1rem 0; }
        .meter-fill { background: #2e7d32; height: 100%; width: 68%; border-radius: 40px; }
        @media (max-width: 860px) { .dashboard-grid { grid-template-columns: 1fr; } .dash-panel.full-width { grid-column: span 1; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="dashboard-main">
        <div class="container">
            <div class="dashboard-header"><div><h1>My Dashboard</h1><p>Welcome back, <?php echo htmlspecialchars($user_name); ?>!</p></div><div class="user-badge"><i class="fas fa-user-circle"></i> Member since <?php echo $member_since; ?></div></div>
            <div class="dashboard-stats"><div class="dash-card"><i class="fas fa-file-alt"></i><div><h3>5</h3><p>Reports Submitted</p></div></div><div class="dash-card"><i class="fas fa-check-circle"></i><div><h3>3</h3><p>Resolved Cases</p></div></div><div class="dash-card"><i class="fas fa-clock"></i><div><h3>12</h3><p>Volunteer Hours</p></div></div><div class="dash-card"><i class="fas fa-trophy"></i><div><h3>Bronze</h3><p>Guardian Level</p></div></div></div>
            <div class="dashboard-grid">
                <div class="dash-panel"><h3><i class="fas fa-history"></i> Recent Activity</h3><ul class="activity-list"><li><i class="fas fa-paw"></i> You reported a sighting in Tsavo East - March 28, 2025</li><li><i class="fas fa-check"></i> Your report #WR-2332 was marked resolved</li><li><i class="fas fa-leaf"></i> You joined the reforestation event - March 20, 2025</li></ul><a href="report.php" class="btn-small" style="display: inline-block; margin-top: 1rem;"><i class="fas fa-plus"></i> Submit New Report</a></div>
                <div class="dash-panel"><h3><i class="fas fa-bell"></i> Impact Updates</h3><div class="update-item"><h4>New Anti-Poaching Unit Deployed</h4><p>A specialized rapid response team has been activated in the Maasai Mara region.</p><span class="update-date">2 days ago</span></div><div class="update-item"><h4>Record Sea Turtle Nests</h4><p>Over 200 nests recorded this season on Costa Rican beaches.</p><span class="update-date">5 days ago</span></div></div>
                <div class="dash-panel full-width"><h3><i class="fas fa-chart-line"></i> Your Conservation Impact</h3><div class="impact-meter"><div class="meter-fill"></div></div><p>You have helped protect approximately 340 acres through your reports and volunteer work.</p><div style="margin-top: 1.5rem; display: flex; gap: 1rem;"><a href="report.php" class="btn btn-primary"><i class="fas fa-plus"></i> New Report</a></div></div>
            </div>
        </div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Quick Links</h4><ul><li><a href="report.php"><i class="fas fa-plus-circle"></i> New Report</a></li><li><a href="contact.php"><i class="fas fa-envelope"></i> Support</a></li></ul></div><div class="footer-col"><h4>Account</h4><ul><li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li><li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>