<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in, redirect
if (isset($_SESSION['user_id'])) {
    if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin') {
        header('Location: admin.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Demo login - In production, verify against database
        if ($email === 'admin@wildguard.org' && $password === 'admin123') {
            $_SESSION['user_id'] = 1;
            $_SESSION['user_name'] = 'Administrator';
            $_SESSION['user_email'] = 'admin@wildguard.org';
            $_SESSION['user_role'] = 'admin';
            header('Location: admin.php');
            exit();
        } elseif ($email === 'user@wildguard.org' && $password === 'user123') {
            $_SESSION['user_id'] = 2;
            $_SESSION['user_name'] = 'Wildlife Guardian';
            $_SESSION['user_email'] = 'user@wildguard.org';
            $_SESSION['user_role'] = 'user';
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WildGuard | Sign In</title>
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
        .auth-footer { text-align: center; margin-top: 1.5rem; padding-top: 1rem; border-top: 1px solid #e0f0de; font-size: 0.85rem; }
        .error-message { background: #fee; color: #c33; padding: 0.8rem; border-radius: 8px; margin-bottom: 1rem; text-align: center; border-left: 4px solid #c33; }
    </style>
</head>
<body class="auth-page">
    <?php include 'navbar.php'; ?>

    <main class="auth-main">
        <div class="auth-container">
            <div class="auth-card">
                <div class="auth-header"><i class="fas fa-leaf"></i><h2>Welcome Back</h2><p>Sign in to access your dashboard and report incidents</p></div>
                <?php if ($error): ?><div class="error-message"><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></div><?php endif; ?>
                <form method="POST" action="" class="auth-form">
                    <div class="form-group"><label>Email Address</label><input type="email" name="email" placeholder="hello@wildguard.org" required></div>
                    <div class="form-group"><label>Password</label><input type="password" name="password" placeholder="Enter your password" required></div>
                    <button type="submit" class="btn btn-primary btn-block">Sign In</button>
                </form>
                <div class="auth-footer"><p>Don't have an account? <a href="register.php">Register here</a></p><p><a href="forgot-password.php">Forgot your password?</a></p><hr><p><strong>Demo Credentials:</strong></p><p><strong>Admin:</strong> admin@wildguard.org / admin123</p><p><strong>User:</strong> user@wildguard.org / user123</p></div>
            </div>
        </div>
    </main>

    <script src="js/script.js"></script>
</body>
</html>