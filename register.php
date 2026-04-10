<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    if (empty($full_name) || empty($email) || empty($password)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        $success = 'Registration successful! You can now login.';
        // In production, save to database here
        header('refresh:2;url=login.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Register</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Lora:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/styles.css">
    <style>
        .auth-page { background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); }
        .auth-main { min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 3rem 1rem; }
        .auth-container { max-width: 480px; width: 100%; }
        .auth-card { background: white; border-radius: 48px; padding: 2.5rem; box-shadow: 0 20px 40px rgba(0, 32, 0, 0.1); }
        .auth-header { text-align: center; margin-bottom: 2rem; }
        .auth-header i { font-size: 3rem; color: #2e7d32; margin-bottom: 1rem; }
        .auth-header h2 { font-size: 2rem; color: #1b5e20; }
        .form-group { margin-bottom: 1.2rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: #2e5c2e; }
        .form-group input { width: 100%; padding: 0.8rem; border: 1px solid #c8e6c9; border-radius: 40px; font-family: 'Lora', serif; }
        .btn-block { display: block; width: 100%; text-align: center; }
        .auth-footer { text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e0f0de; }
        .error-message { background: #fee; color: #c33; padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #c33; }
        .success-message { background: #efe; color: #3c3; padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid #3c3; }
    </style>
</head>
<body class="auth-page">
    <?php include 'navbar.php'; ?>

    <main class="auth-main">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header"><i class="fas fa-leaf"></i><h2>Create an Account</h2><p>Join the WildGuard community</p></div>
                <?php if ($error): ?><div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>
                <?php if ($success): ?><div class="success-message"><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></div><?php endif; ?>
                <form method="POST" action="">
                    <div class="form-group"><label>Full Name *</label><input type="text" name="full_name" required></div>
                    <div class="form-group"><label>Email Address *</label><input type="email" name="email" required></div>
                    <div class="form-group"><label>Password * (min 6 characters)</label><input type="password" name="password" required></div>
                    <div class="form-group"><label>Confirm Password *</label><input type="password" name="confirm_password" required></div>
                    <button type="submit" class="btn btn-primary btn-block">Create Account</button>
                </form>
                <div class="auth-footer"><p>Already have an account? <a href="login.php">Sign In</a></p></div>
            </div>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>