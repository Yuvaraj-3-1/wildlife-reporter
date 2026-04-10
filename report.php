<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_report'])) {
    $reporter_name = trim($_POST['reporter_name'] ?? '');
    $reporter_email = trim($_POST['reporter_email'] ?? '');
    $incident_type = $_POST['incident_type'] ?? 'other';
    $location_address = trim($_POST['location_address'] ?? '');
    $description = trim($_POST['description'] ?? '');
    
    if (empty($reporter_email) || empty($location_address) || empty($description)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($reporter_email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $message_sent = true;
        // Here you would save to database
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Report Wildlife Incident</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .report-grid { display: grid; grid-template-columns: 1fr 1.5fr; gap: 2.5rem; }
        .report-info { background: #eef5ea; padding: 2rem; border-radius: 32px; }
        .report-info ul { margin: 1rem 0 0 1.5rem; }
        .report-info li { margin: 0.5rem 0; }
        .report-form input, .report-form select, .report-form textarea { width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #c8e6c9; border-radius: 40px; font-family: 'Lora', serif; }
        .report-form textarea { border-radius: 24px; }
        .success-message { background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #28a745; }
        .error-message { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #dc3545; }
        .page-header { text-align: center; margin-bottom: 3rem; }
        .page-header h1 { font-size: 3rem; color: #1b5e20; }
        .title-underline { width: 80px; height: 3px; background: #4caf50; margin: 0.8rem auto; }
        @media (max-width: 860px) { .report-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>Report a Wildlife Incident</h1><div class="title-underline"></div><p>Your report helps us take action against poaching, habitat destruction, and animal cruelty</p></div>
        
        <?php if ($message_sent): ?>
            <div class="success-message"><i class="fas fa-check-circle"></i> Thank you for your report! Our team will review it within 24 hours.<br><a href="index.php" class="btn-small">Return to Home</a> <a href="report.php" class="btn-small">Submit Another Report</a></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <?php if (!$message_sent): ?>
        <div class="report-grid">
            <div class="report-info"><i class="fas fa-info-circle"></i><h3>What to report</h3><ul><li>Suspected poaching or illegal trapping</li><li>Injured or distressed wildlife</li><li>Deforestation or habitat encroachment</li><li>Pollution affecting animals</li></ul><p>All reports are confidential and reviewed by our response team within 24 hours.</p></div>
            <div class="report-form"><form method="POST" action=""><select name="incident_type" required><option value="">Select incident type *</option><option value="poaching">Poaching</option><option value="habitat_destruction">Habitat Destruction</option><option value="injured_animal">Injured Animal</option><option value="illegal_trade">Illegal Trade</option><option value="pollution">Pollution</option></select><input type="text" name="location_address" placeholder="Location of incident *" required><textarea name="description" rows="5" placeholder="Describe what you witnessed... *" required></textarea><input type="text" name="reporter_name" placeholder="Your name (optional)" value="<?php echo isset($_SESSION['user_name']) ? $_SESSION['user_name'] : ''; ?>"><input type="email" name="reporter_email" placeholder="Your email address *" required value="<?php echo isset($_SESSION['user_email']) ? $_SESSION['user_email'] : ''; ?>"><button type="submit" name="submit_report" class="btn btn-primary">Submit Report</button></form></div>
        </div>
        <?php endif; ?>
        
        <div style="margin-top: 2rem; background: #fff3e0; padding: 1.5rem; border-radius: 24px; text-align: center;"><i class="fas fa-phone-alt" style="font-size: 2rem; color: #e67e22;"></i><h3>Emergency? Contact Local Authorities Immediately</h3><p>If you witness an active poaching incident or injured animal requiring immediate attention, please contact local wildlife authorities first.</p><p><strong>Kenya Wildlife Service Hotline:</strong> +254 800 597 000</p></div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div><div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>