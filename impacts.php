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
    <title>WildGuard | Human Impacts on Wildlife</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .impacts-grid { display: flex; flex-direction: column; gap: 3rem; }
        .impact-item { display: grid; grid-template-columns: 1fr 2fr; gap: 2rem; align-items: center; background: #fafef7; padding: 1rem; border-radius: 32px; }
        .impact-item.reverse { direction: rtl; }
        .impact-item.reverse > div { direction: ltr; }
        .impact-item img { width: 100%; border-radius: 28px; height: 260px; object-fit: cover; }
        .impact-stats-banner { display: flex; justify-content: center; gap: 3rem; margin-top: 4rem; background: #eef5e8; padding: 2rem; border-radius: 48px; }
        .stat-banner { text-align: center; }
        .stat-number { font-size: 2.5rem; font-weight: 800; color: #1b5e20; display: block; }
        .page-header { text-align: center; margin-bottom: 3rem; }
        .page-header h1 { font-size: 3rem; color: #1b5e20; }
        .title-underline { width: 80px; height: 3px; background: #4caf50; margin: 0.8rem auto; }
        @media (max-width: 860px) { .impact-item { grid-template-columns: 1fr; } .impact-item.reverse { direction: ltr; } }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="page-header"><h1>Threats Facing Wildlife</h1><div class="title-underline"></div><p>Understanding the crisis is the first step toward action</p></div>
        <div class="impacts-grid">
            <div class="impact-item"><img src="https://images.pexels.com/photos/457882/pexels-photo-457882.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Deforestation"><div><h3>Habitat Destruction</h3><p>Over 80% of terrestrial biodiversity loss is linked to deforestation and agricultural expansion. Every minute, an area of forest the size of 40 football fields is cleared.</p></div></div>
            <div class="impact-item reverse"><img src="https://images.pexels.com/photos/1287567/pexels-photo-1287567.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Climate change"><div><h3>Climate Crisis</h3><p>Rising temperatures alter migration patterns, reduce prey availability, and destroy coral reefs. 50% of wildlife species are already shifting their ranges.</p></div></div>
            <div class="impact-item"><img src="https://images.pexels.com/photos/1659437/pexels-photo-1659437.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Poaching"><div><h3>Illegal Poaching & Trade</h3><p>Despite global bans, over 20,000 elephants are killed annually for ivory. Rhino horn trade fuels a black market worth billions.</p></div></div>
            <div class="impact-item reverse"><img src="https://images.pexels.com/photos/2468773/pexels-photo-2468773.jpeg?auto=compress&cs=tinysrgb&w=600" alt="Pollution"><div><h3>Plastic & Chemical Pollution</h3><p>Over 8 million tons of plastic enter oceans each year, entangling marine life and releasing toxins. 90% of seabirds have plastic in their stomachs.</p></div></div>
        </div>
        <div class="impact-stats-banner"><div class="stat-banner"><span class="stat-number">1 million</span><span>species face extinction within decades</span></div><div class="stat-banner"><span class="stat-number">68%</span><span>average decline in vertebrate populations since 1970</span></div></div>
        <div style="margin-top: 3rem; text-align: center; background: #eef5ea; padding: 2rem; border-radius: 32px;"><h3><i class="fas fa-hands-helping"></i> You Can Make a Difference</h3><p>Every action counts. Report incidents, spread awareness, or join our conservation efforts.</p><a href="report.php" class="btn btn-primary">Report an Incident</a><?php if (!isset($_SESSION['user_id'])): ?><a href="login.php" class="btn btn-outline-light" style="background: transparent; border-color: #2e7d32; color: #2e7d32;">Join WildGuard</a><?php endif; ?></div>
    </main>

    <footer><div class="container footer-grid"><div class="footer-col"><h3><i class="fas fa-leaf"></i> WildGuard</h3><p>Preserving biodiversity through community action.</p></div><div class="footer-col"><h4>Explore</h4><ul><li><a href="about.php">Mission</a></li><li><a href="impacts.php">Threats</a></li><li><a href="map.php">Conservation Map</a></li></ul></div><div class="footer-col"><h4>Support</h4><ul><?php if (isset($_SESSION['user_id'])): ?><li><a href="dashboard.php">Dashboard</a></li><?php else: ?><li><a href="login.php">Join Us</a></li><?php endif; ?><li><a href="contact.php">Contact</a></li><li><a href="report.php">Report Incident</a></li></ul></div><div class="footer-col"><h4>Follow</h4><div class="social-icons"><a href="#"><i class="fab fa-instagram"></i></a><a href="#"><i class="fab fa-twitter"></i></a><a href="#"><i class="fab fa-facebook"></i></a></div></div></div><div class="footer-bottom"><p>&copy; 2025 WildGuard</p></div></footer>
    <script src="js/script.js"></script>
</body>
</html>