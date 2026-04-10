<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | My Reports</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .reports-table { width: 100%; border-collapse: collapse; background: white; border-radius: 24px; overflow: hidden; }
        .reports-table th, .reports-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e0f0de; }
        .reports-table th { background: #e8f5e9; color: #1b5e20; }
        .status-badge { padding: 0.2rem 0.6rem; border-radius: 20px; font-size: 0.75rem; font-weight: 600; display: inline-block; }
        .status-pending { background: #fff3e0; color: #e67e22; }
        .status-resolved { background: #e8f5e9; color: #2e7d32; }
        .status-progress { background: #e3f2fd; color: #1976d2; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>My Reports</h1><div class="title-underline"></div><p>Track all your submitted wildlife incident reports</p></div>
        <table class="reports-table">
            <thead><tr><th>Report ID</th><th>Type</th><th>Location</th><th>Date</th><th>Status</th><th>Action</th></tr></thead>
            <tbody>
                <tr><td>#WR-2025-001</td><td>Poaching</td><td>Tsavo East, Kenya</td><td>Mar 15, 2025</td><td><span class="status-badge status-resolved">Resolved</span></td><td><a href="view-report.php?id=1" class="btn-small">View</a></td></tr>
                <tr><td>#WR-2025-002</td><td>Injured Animal</td><td>Maasai Mara, Kenya</td><td>Mar 20, 2025</td><td><span class="status-badge status-progress">In Progress</span></td><td><a href="view-report.php?id=2" class="btn-small">View</a></td></tr>
                <tr><td>#WR-2025-003</td><td>Habitat Destruction</td><td>Amazon Basin</td><td>Mar 25, 2025</td><td><span class="status-badge status-pending">Pending</span></td><td><a href="view-report.php?id=3" class="btn-small">View</a></td></tr>
            </tbody>
        </table>
        <div style="margin-top: 2rem; text-align: center;"><a href="report.php" class="btn btn-primary"><i class="fas fa-plus"></i> Submit New Report</a></div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>