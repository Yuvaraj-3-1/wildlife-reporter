<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Home - Protecting Wildlife</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    
    <section class="hero" style="background-image: linear-gradient(rgba(30,60,30,0.5), rgba(20,50,20,0.6)), url('https://images.pexels.com/photos/247502/pexels-photo-247502.jpeg?auto=compress&cs=tinysrgb&w=1600');">
        <div class="hero-content">
            <h1>Preserve. Protect. Restore.</h1>
            <p>Defending wild habitats and endangered species across the globe.</p>
            <?php if (isset($_SESSION['user_id'])): ?>
                <a href="report.php" class="btn btn-primary">Report an Incident</a>
                <a href="map.php" class="btn btn-outline-light">Explore Map</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-primary">Join the Movement</a>
                <a href="report.php" class="btn btn-outline-light">Report an Incident</a>
            <?php endif; ?>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="stat-grid">
                <div class="stat-card"><i class="fas fa-tree"></i><h3>1.2M+</h3><p>Acres Protected</p></div>
                <div class="stat-card"><i class="fas fa-paw"></i><h3>340+</h3><p>Species Saved</p></div>
                <div class="stat-card"><i class="fas fa-globe-americas"></i><h3>45+</h3><p>Countries Active</p></div>
                <div class="stat-card"><i class="fas fa-users"></i><h3>12K+</h3><p>Volunteers</p></div>
            </div>
        </div>
    </section>

    <section class="featured">
        <div class="container">
            <div class="section-title"><h2>Wildlife at Risk</h2><div class="title-underline"></div><p>Discover magnificent creatures we fight to protect</p></div>
            <div class="animal-cards">
                <div class="animal-card"><img src="https://images.pexels.com/photos/247431/pexels-photo-247431.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Elephant"><h3>African Elephant</h3><p>Threatened by poaching and habitat loss. Populations decreased by 60% in 50 years.</p></div>
                <div class="animal-card"><img src="https://images.pexels.com/photos/33045/lion-wild-africa-african.jpg?auto=compress&cs=tinysrgb&w=600" alt="Lion"><h3>African Lion</h3><p>Fewer than 25,000 remain in the wild due to human-wildlife conflict.</p></div>
                <div class="animal-card"><img src="https://images.pexels.com/photos/162140/duckling-birds-yellow-fluffy-162140.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Sea Turtle"><h3>Sea Turtle</h3><p>All seven species are threatened or endangered by plastic and climate change.</p></div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-inner"><h2>Your Voice Matters for Wildlife</h2><p>Join thousands of advocates taking action to restore ecosystems.</p><a href="report.php" class="btn btn-light">Report an Incident</a><?php if (!isset($_SESSION['user_id'])): ?><a href="login.php" class="btn btn-outline-light">Become a Member</a><?php endif; ?></div>
    </section>

    <footer>
        <div class="container footer-grid">
            <div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action and research.</p></div>
            <div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div>
            <div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div>
            <div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div>
        </div>
        <div class="footer-bottom"><p>&copy; 2025 WildGuard Conservation Initiative</p></div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>