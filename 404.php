<?php
require_once __DIR__ . '/config/config.php';

$pageTitle = '404 - Page Not Found - ' . getSetting('site_name', 'DigitalPro');

// Log 404 error
error_log("404 Error - Requested URL: " . ($_SERVER['REQUEST_URI'] ?? 'Unknown'));

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-body text-center" style="padding: 4rem 2rem;">
            <!-- Error Icon -->
            <div style="margin-bottom: 2rem;">
                <i class="fas fa-exclamation-triangle" style="font-size: 6rem; color: var(--warning-color); opacity: 0.8;"></i>
            </div>
            
            <!-- Error Code -->
            <h1 style="font-size: 4rem; font-weight: 800; color: var(--text-primary); margin-bottom: 1rem;">404</h1>
            
            <!-- Error Message -->
            <h2 style="font-size: 2rem; font-weight: 600; color: var(--text-primary); margin-bottom: 1rem;">
                Page Not Found
            </h2>
            
            <p style="font-size: 1.125rem; color: var(--text-secondary); margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
                Sorry, the page you are looking for doesn't exist or has been moved. 
                Don't worry, you can find plenty of other things on our homepage.
            </p>
            
            <!-- Search Box -->
            <div style="max-width: 500px; margin: 0 auto 2rem;">
                <form action="<?php echo SITE_URL; ?>/products.php" method="GET" style="display: flex; gap: 0.5rem;">
                    <input 
                        type="text" 
                        name="search" 
                        class="form-control" 
                        placeholder="Search for products..." 
                        style="flex: 1;"
                    >
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </form>
            </div>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; margin-bottom: 3rem;">
                <a href="<?php echo SITE_URL; ?>/index.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-home"></i> Go to Homepage
                </a>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline btn-lg">
                    <i class="fas fa-shopping-bag"></i> Browse Products
                </a>
                <button onclick="window.history.back()" class="btn btn-outline btn-lg">
                    <i class="fas fa-arrow-left"></i> Go Back
                </button>
            </div>
            
            <!-- Helpful Links -->
            <div style="border-top: 1px solid var(--border-color); padding-top: 2rem;">
                <h4 style="margin-bottom: 1rem; color: var(--text-primary);">Popular Pages</h4>
                <div style="display: flex; gap: 1.5rem; justify-content: center; flex-wrap: wrap; color: var(--text-secondary);">
                    <a href="<?php echo SITE_URL; ?>/products.php" style="text-decoration: none; color: var(--primary-color);">
                        <i class="fas fa-shopping-bag"></i> All Products
                    </a>
                    <?php if (isLoggedIn()): ?>
                        <a href="<?php echo SITE_URL; ?>/orders.php" style="text-decoration: none; color: var(--primary-color);">
                            <i class="fas fa-receipt"></i> My Orders
                        </a>
                        <a href="<?php echo SITE_URL; ?>/profile.php" style="text-decoration: none; color: var(--primary-color);">
                            <i class="fas fa-user"></i> My Profile
                        </a>
                    <?php endif; ?>
                    <a href="<?php echo SITE_URL; ?>/faq.php" style="text-decoration: none; color: var(--primary-color);">
                        <i class="fas fa-question-circle"></i> FAQ
                    </a>
                    <a href="<?php echo SITE_URL; ?>/contact.php" style="text-decoration: none; color: var(--primary-color);">
                        <i class="fas fa-envelope"></i> Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Additional Help Section -->
    <div class="grid grid-cols-3" style="margin-top: 3rem;">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-headset" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Need Help?</h4>
                <p class="card-text" style="margin-bottom: 1rem;">Our support team is here to assist you</p>
                <a href="<?php echo SITE_URL; ?>/contact.php" class="btn btn-outline">Contact Support</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-shopping-cart" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Browse Products</h4>
                <p class="card-text" style="margin-bottom: 1rem;">Explore our collection of digital products</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">View Products</a>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-tags" style="font-size: 2.5rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Special Offers</h4>
                <p class="card-text" style="margin-bottom: 1rem;">Check out our latest deals and discounts</p>
                <a href="<?php echo SITE_URL; ?>/products.php?filter=sale" class="btn btn-outline">View Deals</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

