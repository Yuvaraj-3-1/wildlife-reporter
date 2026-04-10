<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="navbar">
    <div class="nav-container">
        <div class="nav-logo">
            <a href="index.php">
                <i class="fas fa-leaf"></i>
                <span>WildGuard</span>
            </a>
        </div>
        
        <div class="nav-toggle" id="navToggle">
            <i class="fas fa-bars"></i>
        </div>
        
        <ul class="nav-menu" id="navMenu">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-home"></i> Home
                </a>
            </li>
            <li class="nav-item">
                <a href="about.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>">
                    <i class="fas fa-info-circle"></i> About
                </a>
            </li>
            <li class="nav-item">
                <a href="impacts.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'impacts.php' ? 'active' : ''; ?>">
                    <i class="fas fa-exclamation-triangle"></i> Impacts
                </a>
            </li>
            <li class="nav-item">
                <a href="map.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'map.php' ? 'active' : ''; ?>">
                    <i class="fas fa-map-marked-alt"></i> Map
                </a>
            </li>
            <li class="nav-item">
                <a href="report.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'report.php' ? 'active' : ''; ?>">
                    <i class="fas fa-flag-checkered"></i> Report
                </a>
            </li>
            <li class="nav-item">
                <a href="contact.php" class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>">
                    <i class="fas fa-envelope"></i> Contact
                </a>
            </li>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <!-- User is logged in -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link dropdown-toggle">
                        <i class="fas fa-user-circle"></i> 
                        <?php echo htmlspecialchars($_SESSION['user_name'] ?? 'User'); ?>
                        <i class="fas fa-chevron-down"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
                            <li><a href="admin.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a></li>
                        <?php else: ?>
                            <li><a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                        <?php endif; ?>
                        <li><a href="profile.php"><i class="fas fa-user"></i> My Profile</a></li>
                        <li><a href="my-reports.php"><i class="fas fa-list"></i> My Reports</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </li>
            <?php else: ?>
                <!-- User is not logged in -->
                <li class="nav-item">
                    <a href="login.php" class="nav-btn">
                        <i class="fas fa-sign-in-alt"></i> Sign In
                    </a>
                </li>
                <li class="nav-item">
                    <a href="register.php" class="nav-btn nav-btn-outline">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>

<style>
/* Navbar Styles */
.navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 0;
    z-index: 1000;
    border-bottom: 2px solid #c8e6c9;
}

.nav-container {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    height: 70px;
}

.nav-logo a {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    text-decoration: none;
    font-size: 1.6rem;
    font-weight: 700;
    font-family: 'Cormorant Garamond', serif;
    color: #2e7d32;
}

.nav-logo i {
    font-size: 1.8rem;
    color: #388e3c;
}

.nav-logo span {
    letter-spacing: -0.5px;
}

.nav-menu {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    list-style: none;
    margin: 0;
    padding: 0;
}

.nav-item {
    position: relative;
}

.nav-link {
    text-decoration: none;
    color: #1b5e20;
    font-weight: 500;
    font-size: 1rem;
    padding: 0.5rem 0;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.nav-link i {
    font-size: 0.9rem;
}

.nav-link:hover {
    color: #0a3b0a;
}

.nav-link.active {
    color: #2e7d32;
    border-bottom: 2px solid #4caf50;
}

.nav-btn {
    background: #2e7d32;
    color: white !important;
    padding: 0.5rem 1.2rem !important;
    border-radius: 40px;
    transition: all 0.3s ease;
}

.nav-btn:hover {
    background: #1b5e20;
    transform: translateY(-2px);
}

.nav-btn-outline {
    background: transparent !important;
    color: #2e7d32 !important;
    border: 1px solid #2e7d32;
}

.nav-btn-outline:hover {
    background: #2e7d32 !important;
    color: white !important;
}

/* Dropdown Styles */
.dropdown-toggle {
    cursor: pointer;
}

.dropdown-toggle .fa-chevron-down {
    font-size: 0.7rem;
    transition: transform 0.3s;
}

.dropdown:hover .dropdown-toggle .fa-chevron-down {
    transform: rotate(180deg);
}

.dropdown-menu {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    min-width: 200px;
    border-radius: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
    list-style: none;
    padding: 0.5rem 0;
    margin: 0.5rem 0 0;
    opacity: 0;
    visibility: hidden;
    transition: all 0.3s ease;
    z-index: 100;
    border: 1px solid #e0f0de;
}

.dropdown:hover .dropdown-menu {
    opacity: 1;
    visibility: visible;
}

.dropdown-menu li a {
    display: flex;
    align-items: center;
    gap: 0.8rem;
    padding: 0.6rem 1.2rem;
    text-decoration: none;
    color: #1b5e20;
    font-size: 0.9rem;
    transition: background 0.3s;
}

.dropdown-menu li a:hover {
    background: #e8f5e9;
}

.dropdown-menu li a i {
    width: 20px;
    color: #2e7d32;
}

.dropdown-divider {
    margin: 0.3rem 0;
    border: none;
    border-top: 1px solid #e0f0de;
}

/* Mobile Toggle Button */
.nav-toggle {
    display: none;
    cursor: pointer;
    font-size: 1.5rem;
    color: #2e7d32;
}

/* Responsive Styles */
@media (max-width: 968px) {
    .nav-toggle {
        display: block;
    }
    
    .nav-menu {
        position: fixed;
        left: -100%;
        top: 70px;
        flex-direction: column;
        background: white;
        width: 100%;
        text-align: center;
        transition: 0.3s;
        box-shadow: 0 10px 27px rgba(0, 0, 0, 0.05);
        padding: 2rem 0;
        gap: 1rem;
        height: calc(100vh - 70px);
        overflow-y: auto;
    }
    
    .nav-menu.active {
        left: 0;
    }
    
    .nav-item {
        width: 100%;
    }
    
    .nav-link {
        justify-content: center;
        padding: 0.8rem;
    }
    
    .dropdown-menu {
        position: static;
        box-shadow: none;
        opacity: 1;
        visibility: visible;
        display: none;
        margin-top: 0;
        background: #f9fff7;
    }
    
    .dropdown.active .dropdown-menu {
        display: block;
    }
    
    .dropdown-toggle {
        justify-content: center;
    }
    
    .nav-btn {
        width: 80%;
        text-align: center;
        margin: 0 auto;
    }
}
</style>

<script>
// Mobile menu toggle
document.addEventListener('DOMContentLoaded', function() {
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    
    if (navToggle) {
        navToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
        });
    }
    
    // Mobile dropdown toggle
    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    dropdownToggles.forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            if (window.innerWidth <= 968) {
                e.preventDefault();
                const parent = this.parentElement;
                parent.classList.toggle('active');
            }
        });
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 968) {
            const isClickInside = navMenu.contains(event.target) || navToggle.contains(event.target);
            if (!isClickInside && navMenu.classList.contains('active')) {
                navMenu.classList.remove('active');
            }
        }
    });
});
</script>