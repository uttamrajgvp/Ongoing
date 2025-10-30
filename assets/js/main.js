/**
 * DigitalPro - Main JavaScript
 */

// Theme Management
const themeToggle = document.getElementById('theme-toggle');
const htmlElement = document.documentElement;

// Load saved theme or default to light
const currentTheme = localStorage.getItem('theme') || 'light';
htmlElement.setAttribute('data-theme', currentTheme);

// Update theme toggle icon
function updateThemeIcon() {
    const theme = htmlElement.getAttribute('data-theme');
    const icon = themeToggle?.querySelector('i');
    if (icon) {
        icon.className = theme === 'dark' ? 'fas fa-sun' : 'fas fa-moon';
    }
}

// Toggle theme
if (themeToggle) {
    updateThemeIcon();
    
    themeToggle.addEventListener('click', () => {
        const currentTheme = htmlElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        htmlElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        updateThemeIcon();
    });
}

// Mobile Menu Toggle
const navbarToggle = document.querySelector('.navbar-toggle');
const navbarMenu = document.querySelector('.navbar-menu');

if (navbarToggle && navbarMenu) {
    navbarToggle.addEventListener('click', () => {
        navbarMenu.classList.toggle('active');
    });
}

// Mobile Bottom Navigation
const bottomNavItems = document.querySelectorAll('.bottom-nav-item');
const currentPage = window.location.pathname.split('/').pop() || 'index.php';

bottomNavItems.forEach(item => {
    const link = item.getAttribute('data-link');
    if (currentPage === link || (currentPage === '' && link === 'index.php')) {
        item.classList.add('active');
    }
    
    item.addEventListener('click', () => {
        const link = item.getAttribute('data-link');
        if (link) {
            window.location.href = link;
        }
    });
});

// Cart Functions
function addToCart(productId) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'add',
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Product added to cart!', 'success');
            updateCartCount();
        } else {
            showAlert(data.message || 'Failed to add to cart', 'danger');
        }
    })
    .catch(error => {
        showAlert('An error occurred', 'danger');
        console.error('Error:', error);
    });
}

function removeFromCart(productId) {
    fetch('api/cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'remove',
            product_id: productId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Product removed from cart', 'success');
            updateCartCount();
            location.reload();
        } else {
            showAlert(data.message || 'Failed to remove from cart', 'danger');
        }
    })
    .catch(error => {
        showAlert('An error occurred', 'danger');
        console.error('Error:', error);
    });
}

// Update cart count badge
function updateCartCount() {
    // Don't update cart count in admin panel
    if (window.location.pathname.includes('/admin/')) {
        return;
    }
    
    fetch('api/cart.php?action=count')
        .then(response => response.json())
        .then(data => {
            const badges = document.querySelectorAll('.cart-count');
            badges.forEach(badge => {
                badge.textContent = data.count || 0;
                badge.style.display = data.count > 0 ? 'flex' : 'none';
            });
        })
        .catch(error => console.error('Error updating cart count:', error));
}

// Apply coupon
function applyCoupon() {
    const code = document.getElementById('coupon-code')?.value;
    
    if (!code) {
        showAlert('Please enter a coupon code', 'warning');
        return;
    }
    
    fetch('api/coupon.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            action: 'apply',
            code: code
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('Coupon applied successfully!', 'success');
            setTimeout(() => location.reload(), 1000);
        } else {
            showAlert(data.message || 'Invalid coupon code', 'danger');
        }
    })
    .catch(error => {
        showAlert('An error occurred', 'danger');
        console.error('Error:', error);
    });
}

// Alert/Toast Notification
function showAlert(message, type = 'info') {
    const alertContainer = document.getElementById('alert-container') || createAlertContainer();
    
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.textContent = message;
    alert.style.animation = 'slideInDown 0.3s ease';
    
    alertContainer.appendChild(alert);
    
    setTimeout(() => {
        alert.style.animation = 'slideOutUp 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 3000);
}

function createAlertContainer() {
    const container = document.createElement('div');
    container.id = 'alert-container';
    container.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        max-width: 400px;
    `;
    document.body.appendChild(container);
    return container;
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInDown {
        from {
            transform: translateY(-100%);
            opacity: 0;
        }
        to {
            transform: translateY(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOutUp {
        from {
            transform: translateY(0);
            opacity: 1;
        }
        to {
            transform: translateY(-100%);
            opacity: 0;
        }
    }
    
    .navbar-menu.active {
        display: flex;
        flex-direction: column;
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        background-color: var(--bg-color);
        padding: 1rem;
        border-bottom: 1px solid var(--border-color);
        box-shadow: var(--shadow-lg);
    }
`;
document.head.appendChild(style);

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return false;
    
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}

// Image Preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Confirm Dialog
function confirmAction(message, callback) {
    if (confirm(message)) {
        callback();
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', () => {
    updateCartCount();
    
    // Add smooth scrolling
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Auto-hide flash messages
    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(msg => {
        setTimeout(() => {
            msg.style.animation = 'slideOutUp 0.3s ease';
            setTimeout(() => msg.remove(), 300);
        }, 5000);
    });
});

// Search functionality
const searchInput = document.getElementById('search-input');
if (searchInput) {
    let searchTimeout;
    searchInput.addEventListener('input', (e) => {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const query = e.target.value.trim();
            if (query.length >= 2) {
                window.location.href = `products.php?search=${encodeURIComponent(query)}`;
            }
        }, 500);
    });
}

// Password strength indicator
const passwordInput = document.querySelector('input[type="password"]');
if (passwordInput) {
    passwordInput.addEventListener('input', (e) => {
        const password = e.target.value;
        const strength = calculatePasswordStrength(password);
        updatePasswordStrength(strength);
    });
}

function calculatePasswordStrength(password) {
    let strength = 0;
    if (password.length >= 6) strength++;
    if (password.length >= 10) strength++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[^a-zA-Z\d]/.test(password)) strength++;
    return strength;
}

function updatePasswordStrength(strength) {
    const indicator = document.getElementById('password-strength');
    if (!indicator) return;
    
    const levels = ['Very Weak', 'Weak', 'Fair', 'Good', 'Strong'];
    const colors = ['#ef4444', '#f59e0b', '#eab308', '#10b981', '#059669'];
    
    indicator.textContent = levels[strength - 1] || levels[0];
    indicator.style.color = colors[strength - 1] || colors[0];
}

// Export functions for global use
window.addToCart = addToCart;
window.removeFromCart = removeFromCart;
window.applyCoupon = applyCoupon;
window.showAlert = showAlert;
window.validateForm = validateForm;
window.previewImage = previewImage;
window.confirmAction = confirmAction;

