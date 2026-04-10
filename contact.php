<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$message_sent = false;
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_contact'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    
    if (empty($name) || empty($email) || empty($message)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_message = 'Please enter a valid email address.';
    } else {
        $message_sent = true;
        // Here you would save to database or send email
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Contact Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .contact-wrapper { display: grid; grid-template-columns: 1fr 1.5fr; gap: 2.5rem; }
        .contact-info-block { display: flex; gap: 1rem; margin-bottom: 2rem; }
        .contact-info-block i { font-size: 1.8rem; color: #2e7d32; }
        .contact-form-area input, .contact-form-area textarea { width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #c8e6c9; border-radius: 40px; font-family: 'Lora', serif; }
        .contact-form-area textarea { border-radius: 24px; }
        .success-message { background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #28a745; }
        .error-message { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; border-left: 4px solid #dc3545; }
        .page-header { text-align: center; margin-bottom: 3rem; }
        .page-header h1 { font-size: 3rem; color: #1b5e20; }
        .title-underline { width: 80px; height: 3px; background: #4caf50; margin: 0.8rem auto; }
        @media (max-width: 860px) { .contact-wrapper { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>Reach Out to Us</h1><div class="title-underline"></div><p>We would love to hear from you – questions, partnerships, or media inquiries</p></div>
        
        <?php if ($message_sent): ?>
            <div class="success-message"><i class="fas fa-check-circle"></i> Thank you for contacting us! We will respond within 48 hours.</div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>
        
        <?php if (!$message_sent): ?>
        <div class="contact-wrapper">
            <div class="contact-details">
                <div class="contact-info-block"><i class="fas fa-map-marker-alt"></i><div><h4>Headquarters</h4><p>1200 Conservation Way, Nairobi, Kenya</p></div></div>
                <div class="contact-info-block"><i class="fas fa-phone-alt"></i><div><h4>Phone</h4><p>+254 700 123 456</p></div></div>
                <div class="contact-info-block"><i class="fas fa-envelope"></i><div><h4>Email</h4><p>hello@wildguard.org</p></div></div>
                <div class="contact-info-block"><i class="fas fa-clock"></i><div><h4>Office Hours</h4><p>Monday - Friday: 8:00 AM - 6:00 PM EAT</p></div></div>
            </div>
            <div class="contact-form-area"><form method="POST" action=""><input type="text" name="name" placeholder="Full Name" required><input type="email" name="email" placeholder="Email Address" required><input type="text" name="subject" placeholder="Subject"><textarea name="message" rows="5" placeholder="Your message..." required></textarea><button type="submit" name="submit_contact" class="btn btn-primary">Send Message</button></form></div>
        </div>
        <?php endif; ?>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div><div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>