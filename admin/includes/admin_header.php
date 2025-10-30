<?php
if (!defined('SITE_ROOT')) {
    require_once __DIR__ . '/../../config/config.php';
}

// Require admin access
if (!isAdmin()) {
    setFlash('danger', 'Access denied. Admin privileges required.');
    redirect(SITE_URL . '/index.php');
}

$pageTitle = $pageTitle ?? 'Admin Panel - DigitalPro';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/admin.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Admin Navbar -->
    <nav class="navbar" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));">
        <div class="navbar-container">
            <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="navbar-brand" style="color: white;">
                <i class="fas fa-tachometer-alt"></i>
                Admin Panel
            </a>
            
            <button class="navbar-toggle" style="color: white;">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="navbar-menu">
                <li><a href="<?php echo SITE_URL; ?>/index.php" style="color: white; opacity: 0.9;"><i class="fas fa-home"></i> View Site</a></li>
                <li><a href="<?php echo SITE_URL; ?>/profile.php" style="color: white; opacity: 0.9;"><i class="fas fa-user"></i> Profile</a></li>
                <li><a href="<?php echo SITE_URL; ?>/logout.php" style="color: white; opacity: 0.9;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                <li>
                    <button class="theme-toggle" id="theme-toggle" title="Toggle theme" style="border-color: rgba(255,255,255,0.3); background-color: rgba(255,255,255,0.1);">
                        <i class="fas fa-moon" style="color: white;"></i>
                    </button>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- Admin Layout -->
    <div class="admin-layout">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <nav class="admin-nav">
                <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'products.php' || basename($_SERVER['PHP_SELF']) == 'product_edit.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i>
                    <span>Products</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i>
                    <span>Categories</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'orders.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i>
                    <span>Orders</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/users.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Users</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/coupons.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'coupons.php' ? 'active' : ''; ?>">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Coupons</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/support.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'support.php' ? 'active' : ''; ?>">
                    <i class="fas fa-headset"></i>
                    <span>Support Tickets</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/faqs.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'faqs.php' ? 'active' : ''; ?>">
                    <i class="fas fa-question-circle"></i>
                    <span>FAQs</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/testimonials.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'testimonials.php' ? 'active' : ''; ?>">
                    <i class="fas fa-star"></i>
                    <span>Testimonials</span>
                </a>
                
                <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="admin-nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <main class="admin-content">
            <?php
            $flash = getFlash();
            if ($flash):
            ?>
            <div class="alert alert-<?php echo $flash['type']; ?> flash-message" style="margin-bottom: 2rem;">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
            <?php endif; ?>

