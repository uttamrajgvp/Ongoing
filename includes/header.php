<?php
if (!defined('SITE_ROOT')) {
    require_once __DIR__ . '/../config/config.php';
}

$pageTitle = $pageTitle ?? 'DigitalPro - Digital Products Marketplace';
$cartCount = isLoggedIn() ? getCartCount() : 0;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    
    <!-- CSS -->
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo SITE_URL; ?>/assets/images/favicon.ico">
</head>
<body>
    <!-- Desktop Navigation -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="<?php echo SITE_URL; ?>/index.php" class="navbar-brand">
                <i class="fas fa-shopping-bag"></i>
                <?php echo getSetting('site_name', 'DigitalPro'); ?>
            </a>
            
            <button class="navbar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            
            <ul class="navbar-menu">
                <li><a href="<?php echo SITE_URL; ?>/index.php">Home</a></li>
                <li><a href="<?php echo SITE_URL; ?>/products.php">Products</a></li>
                <li><a href="<?php echo SITE_URL; ?>/faq.php">FAQ</a></li>
                <li><a href="<?php echo SITE_URL; ?>/contact.php">Contact</a></li>
                
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="<?php echo SITE_URL; ?>/admin/dashboard.php">Admin</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo SITE_URL; ?>/profile.php">Profile</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/orders.php">Orders</a></li>
                    <li>
                        <a href="<?php echo SITE_URL; ?>/cart.php" style="position: relative;">
                            <i class="fas fa-shopping-cart"></i>
                            <?php if ($cartCount > 0): ?>
                                <span class="badge cart-count"><?php echo $cartCount; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li><a href="<?php echo SITE_URL; ?>/logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo SITE_URL; ?>/login.php">Login</a></li>
                    <li><a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-primary btn-sm">Sign Up</a></li>
                <?php endif; ?>
                
                <li>
                    <button class="theme-toggle" id="theme-toggle" title="Toggle theme">
                        <i class="fas fa-moon"></i>
                    </button>
                </li>
            </ul>
        </div>
    </nav>
    
    <!-- Mobile Bottom Navigation -->
    <?php if (isLoggedIn()): ?>
    <div class="mobile-bottom-nav">
        <div class="bottom-nav-container">
            <div class="bottom-nav-item" data-link="index.php">
                <i class="fas fa-home"></i>
                <span>Home</span>
            </div>
            <div class="bottom-nav-item" data-link="products.php">
                <i class="fas fa-th"></i>
                <span>Products</span>
            </div>
            <div class="bottom-nav-item" data-link="cart.php">
                <i class="fas fa-shopping-cart"></i>
                <span>Cart</span>
                <?php if ($cartCount > 0): ?>
                    <span class="badge cart-count"><?php echo $cartCount; ?></span>
                <?php endif; ?>
            </div>
            <div class="bottom-nav-item" data-link="profile.php">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Flash Messages -->
    <?php
    $flash = getFlash();
    if ($flash):
    ?>
    <div class="container mt-3">
        <div class="alert alert-<?php echo $flash['type']; ?> flash-message">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    </div>
    <?php endif; ?>
    
    <!-- Main Content -->
    <main>

