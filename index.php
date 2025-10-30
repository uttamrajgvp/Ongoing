<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';

$pageTitle = 'Home - ' . getSetting('site_name', 'DigitalPro');

$productClass = new Product();
$categoryClass = new Category();

// Get featured products
$featuredProducts = $productClass->getFeaturedProducts(8);

// Get categories
$categories = $categoryClass->getAllCategories();

include __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<div class="container">
    <div class="hero">
        <h1>Welcome to <?php echo getSetting('site_name', 'DigitalPro'); ?></h1>
        <p>Discover and download premium digital products</p>
        <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                <i class="fas fa-shopping-bag"></i> Explore Products
            </a>
            <?php if (!isLoggedIn()): ?>
            <a href="<?php echo SITE_URL; ?>/signup.php" class="btn btn-outline btn-lg">
                <i class="fas fa-user-plus"></i> Get Started
            </a>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="container mt-4">
    <h2 class="text-center mb-4">Browse Categories</h2>
    <div class="grid grid-cols-4">
        <?php foreach ($categories as $category): ?>
        <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $category['id']; ?>" class="card" style="text-decoration: none;">
            <div class="card-body text-center">
                <i class="<?php echo htmlspecialchars($category['icon']); ?>" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4 class="card-title"><?php echo htmlspecialchars($category['name']); ?></h4>
                <?php if ($category['description']): ?>
                <p class="card-text"><?php echo htmlspecialchars($category['description']); ?></p>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Featured Products Section -->
<div class="container mt-4 mb-4">
    <h2 class="text-center mb-4">Featured Products</h2>
    
    <?php if (empty($featuredProducts)): ?>
        <div class="text-center" style="padding: 3rem; color: var(--text-secondary);">
            <i class="fas fa-box-open" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No featured products available at the moment.</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">Browse All Products</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="product-card" onclick="window.location.href='<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>'">
                <div style="position: relative;">
                    <?php
                    // Get first screenshot or placeholder
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                    $stmt->execute([$product['id']]);
                    $screenshot = $stmt->fetch();
                    $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/400x200?text=' . urlencode($product['title']);
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                    
                    <?php if ($product['discount_price']): ?>
                    <div class="product-badge">SALE</div>
                    <?php endif; ?>
                </div>
                
                <div class="product-info">
                    <?php if ($product['category_name']): ?>
                    <div class="product-category">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                    </div>
                    <?php endif; ?>
                    
                    <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                    
                    <?php if ($product['short_description']): ?>
                    <p class="product-description"><?php echo htmlspecialchars($product['short_description']); ?></p>
                    <?php endif; ?>
                    
                    <div class="product-price">
                        <span class="price-current">
                            <?php echo formatPrice($product['discount_price'] ?? $product['price']); ?>
                        </span>
                        <?php if ($product['discount_price']): ?>
                        <span class="price-old">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.875rem; color: var(--text-secondary);">
                        <span><i class="fas fa-download"></i> <?php echo number_format($product['downloads']); ?></span>
                        <span><i class="fas fa-eye"></i> <?php echo number_format($product['views']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                View All Products <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    <?php endif; ?>
</div>

<!-- Features Section -->
<div class="container mt-4 mb-4">
    <div class="grid grid-cols-3">
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-shield-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Secure Downloads</h4>
                <p class="card-text">All downloads are secure and verified for your safety.</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-headset" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>24/7 Support</h4>
                <p class="card-text">Our support team is always here to help you.</p>
            </div>
        </div>
        
        <div class="card">
            <div class="card-body text-center">
                <i class="fas fa-sync-alt" style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h4>Lifetime Updates</h4>
                <p class="card-text">Get free updates for all your purchased products.</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

