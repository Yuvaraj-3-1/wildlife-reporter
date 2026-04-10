document.addEventListener('DOMContentLoaded', function() {
    const mobileToggle = document.querySelector('.mobile-toggle');
    const mainNav = document.querySelector('.main-nav ul');
    
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            if (mainNav) {
                if (mainNav.style.display === 'flex') {
                    mainNav.style.display = 'none';
                } else {
                    mainNav.style.display = 'flex';
                    mainNav.style.flexDirection = 'column';
                    mainNav.style.position = 'absolute';
                    mainNav.style.top = '70px';
                    mainNav.style.left = '0';
                    mainNav.style.width = '100%';
                    mainNav.style.backgroundColor = 'white';
                    mainNav.style.padding = '1.5rem';
                    mainNav.style.boxShadow = '0 8px 16px rgba(0,0,0,0.1)';
                    mainNav.style.zIndex = '99';
                }
            }
        });
    }

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value;
            const password = document.getElementById('loginPassword').value;
            
            if (email === 'admin@wildguard.org' && password === 'admin123') {
                sessionStorage.setItem('wildguard_user', 'admin');
                sessionStorage.setItem('wildguard_role', 'admin');
                window.location.href = 'admin.html';
            } else if (email === 'user@wildguard.org' && password === 'user123') {
                sessionStorage.setItem('wildguard_user', 'user');
                sessionStorage.setItem('wildguard_role', 'user');
                window.location.href = 'dashboard.html';
            } else {
                alert('Invalid credentials. Use admin@wildguard.org / admin123 or user@wildguard.org / user123');
            }
        });
    }

    const adminLogoutBtn = document.getElementById('adminLogoutBtn');
    if (adminLogoutBtn) {
        adminLogoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sessionStorage.clear();
            window.location.href = 'login.html';
        });
    }

    const dashboardLogoutBtn = document.getElementById('dashboardLogoutBtn');
    if (dashboardLogoutBtn) {
        dashboardLogoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            sessionStorage.clear();
            window.location.href = 'login.html';
        });
    }

    const reportForm = document.getElementById('reportForm');
    if (reportForm) {
        reportForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Report received. Thank you for protecting wildlife.');
            reportForm.reset();
        });
    }

    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Message sent successfully!');
            contactForm.reset();
        });
    }

    const protectedPages = ['admin.html', 'dashboard.html'];
    const currentPage = window.location.pathname.split('/').pop();
    
    if (protectedPages.includes(currentPage)) {
        const userRole = sessionStorage.getItem('wildguard_role');
        if (!userRole) {
            window.location.href = 'login.html';
        } else if (currentPage === 'admin.html' && userRole !== 'admin') {
            window.location.href = 'dashboard.html';
        }
    }
});