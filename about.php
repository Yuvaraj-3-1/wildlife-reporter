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
    <title>WildGuard | About Us</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; margin-bottom: 3rem; }
        .about-image img { width: 100%; border-radius: 28px; box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
        .about-text p { margin-bottom: 1.2rem; line-height: 1.6; }
        .values-section { margin-top: 4rem; }
        .values-section h2 { text-align: center; font-size: 2.2rem; color: #1b5e20; margin-bottom: 2rem; }
        .values-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; }
        .value-card { text-align: center; background: #f3faf0; padding: 2rem; border-radius: 32px; transition: transform 0.3s; border: 1px solid #d0e8cf; }
        .value-card:hover { transform: translateY(-5px); }
        .value-card i { font-size: 2.5rem; color: #2e7d32; margin-bottom: 1rem; }
        .value-card h3 { font-size: 1.5rem; margin-bottom: 0.8rem; color: #1b5e20; }
        .page-header { text-align: center; margin-bottom: 3rem; }
        .page-header h1 { font-size: 3rem; color: #1b5e20; }
        .title-underline { width: 80px; height: 3px; background: #4caf50; margin: 0.8rem auto; }
        @media (max-width: 860px) { .about-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>Our Story & Mission</h1><div class="title-underline"></div></div>
        <div class="about-grid">
            <div class="about-text">
                <p>Founded in 2010, WildGuard emerged from a collective of biologists, environmental lawyers, and local community leaders determined to halt the decline of Earth's most vulnerable species. Our approach combines field research, legal advocacy, and grassroots mobilization to create lasting change for wildlife.</p>
                <p>We believe that every creature has a right to thrive in its natural habitat. From the savannas of Africa to the rainforests of South America, our teams work alongside indigenous communities and government agencies to establish protected corridors, combat poaching networks, and restore degraded ecosystems.</p>
                <p>Our success depends on collaboration. We partner with zoological institutions, universities, and technology innovators to deploy anti-poaching drones, camera trap AI, and rapid response units. To date, we have helped reduce elephant poaching by 47% in key reserves and restored over 500,000 hectares of critical habitat.</p>
            </div>
            <div class="about-image"><img src="https://images.pexels.com/photos/847393/pexels-photo-847393.jpeg?auto=compress&cs=tinysrgb&w=800" alt="Conservation team in forest"></div>
        </div>
        <div class="values-section"><h2>Our Core Values</h2><div class="values-grid"><div class="value-card"><i class="fas fa-hand-holding-heart"></i><h3>Compassion</h3><p>Respect for all living beings guides every decision.</p></div><div class="value-card"><i class="fas fa-chart-line"></i><h3>Science First</h3><p>Data-driven strategies ensure maximum impact.</p></div><div class="value-card"><i class="fas fa-globe"></i><h3>Global Unity</h3><p>Cross-border partnerships for wildlife survival.</p></div></div></div>
        <div style="background: #eef5ea; padding: 2rem; border-radius: 32px; text-align: center; margin-top: 3rem;"><h3><i class="fas fa-hand-holding-heart"></i> Join Our Mission</h3><p>Be part of the solution. Together, we can protect wildlife for future generations.</p><?php if (isset($_SESSION['user_id'])): ?><a href="dashboard.php" class="btn btn-primary">Go to Dashboard</a><a href="report.php" class="btn btn-outline-light" style="background: transparent; border-color: #2e7d32; color: #2e7d32;">Report an Incident</a><?php else: ?><a href="login.php" class="btn btn-primary">Become a Member</a><a href="contact.php" class="btn btn-outline-light" style="background: transparent; border-color: #2e7d32; color: #2e7d32;">Contact Us</a><?php endif; ?></div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div><div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>