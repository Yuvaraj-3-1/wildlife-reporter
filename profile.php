<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_name = $_SESSION['user_name'] ?? '';
$user_email = $_SESSION['user_email'] ?? '';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = trim($_POST['full_name'] ?? '');
    
    if (empty($full_name)) {
        $error = 'Name cannot be empty.';
    } else {
        $_SESSION['user_name'] = $full_name;
        $success = 'Profile updated successfully!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | My Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .profile-container { max-width: 600px; margin: 0 auto; }
        .profile-card { background: white; border-radius: 32px; padding: 2rem; border: 1px solid #d0e8cf; }
        .profile-form input { width: 100%; padding: 0.8rem; margin-bottom: 1rem; border: 1px solid #c8e6c9; border-radius: 40px; font-family: 'Lora', serif; }
        .success-message { background: #d4edda; color: #155724; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #28a745; }
        .error-message { background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <main class="page-content container">
        <div class="profile-container">
            <div class="page-header"><h1>My Profile</h1><div class="title-underline"></div></div>
            <?php if ($success): ?><div class="success-message"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div><?php endif; ?>
            <?php if ($error): ?><div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div><?php endif; ?>
            <div class="profile-card"><form method="POST"><input type="text" name="full_name" value="<?php echo htmlspecialchars($user_name); ?>" placeholder="Full Name" required><input type="email" value="<?php echo htmlspecialchars($user_email); ?>" disabled placeholder="Email"><button type="submit" name="update_profile" class="btn btn-primary btn-block">Update Profile</button></form></div>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>