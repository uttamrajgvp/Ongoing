<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Product.php';

$slug = sanitize($_GET['slug'] ?? '');

if (empty($slug)) {
    redirect(SITE_URL . '/products.php');
}

$productClass = new Product();
$product = $productClass->getProductBySlug($slug);

if (!$product) {
    redirect(SITE_URL . '/products.php');
}

$pageTitle = $product['title'] . ' - ' . getSetting('site_name', 'DigitalPro');

// Get related products
$relatedProducts = $productClass->getRelatedProducts($product['id'], $product['category_id'], 4);

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <!-- Breadcrumb -->
    <div class="mb-3" style="color: var(--text-secondary); font-size: 0.875rem;">
        <a href="<?php echo SITE_URL; ?>/index.php">Home</a> /
        <a href="<?php echo SITE_URL; ?>/products.php">Products</a> /
        <?php if ($product['category_name']): ?>
            <a href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_id']; ?>">
                <?php echo htmlspecialchars($product['category_name']); ?>
            </a> /
        <?php endif; ?>
        <span><?php echo htmlspecialchars($product['title']); ?></span>
    </div>
    
    <div class="grid grid-cols-2" style="gap: 2rem;">
        <!-- Left Column - Images -->
        <div>
            <?php if (!empty($product['screenshots'])): ?>
                <div id="product-gallery">
                    <!-- Main Image -->
                    <img 
                        id="main-image" 
                        src="<?php echo SITE_URL . '/uploads/screenshots/' . $product['screenshots'][0]['image_path']; ?>" 
                        alt="<?php echo htmlspecialchars($product['title']); ?>"
                        style="width: 100%; border-radius: 0.75rem; box-shadow: var(--shadow-lg); margin-bottom: 1rem;"
                    >
                    
                    <!-- Thumbnail Gallery -->
                    <?php if (count($product['screenshots']) > 1): ?>
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem;">
                        <?php foreach ($product['screenshots'] as $index => $screenshot): ?>
                        <img 
                            src="<?php echo SITE_URL . '/uploads/screenshots/' . $screenshot['image_path']; ?>" 
                            alt="Screenshot <?php echo $index + 1; ?>"
                            style="width: 100%; height: 80px; object-fit: cover; border-radius: 0.5rem; cursor: pointer; border: 2px solid transparent; transition: all 0.3s ease;"
                            onclick="document.getElementById('main-image').src = this.src; document.querySelectorAll('.thumbnail').forEach(t => t.style.borderColor = 'transparent'); this.style.borderColor = 'var(--primary-color)';"
                            class="thumbnail"
                            <?php echo $index === 0 ? 'style="border-color: var(--primary-color);"' : ''; ?>
                        >
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <img 
                    src="https://via.placeholder.com/600x400?text=<?php echo urlencode($product['title']); ?>" 
                    alt="<?php echo htmlspecialchars($product['title']); ?>"
                    style="width: 100%; border-radius: 0.75rem; box-shadow: var(--shadow-lg);"
                >
            <?php endif; ?>
        </div>
        
        <!-- Right Column - Product Info -->
        <div>
            <h1 style="margin-bottom: 1rem;"><?php echo htmlspecialchars($product['title']); ?></h1>
            
            <?php if ($product['category_name']): ?>
            <div style="margin-bottom: 1rem;">
                <a 
                    href="<?php echo SITE_URL; ?>/products.php?category=<?php echo $product['category_id']; ?>" 
                    style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.5rem 1rem; background-color: var(--bg-secondary); border-radius: 0.5rem; font-size: 0.875rem;"
                >
                    <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Price -->
            <div style="margin-bottom: 1.5rem;">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <span style="font-size: 2.5rem; font-weight: 700; color: var(--primary-color);">
                        <?php echo formatPrice($product['discount_price'] ?? $product['price']); ?>
                    </span>
                    <?php if ($product['discount_price']): ?>
                        <span style="font-size: 1.5rem; color: var(--text-tertiary); text-decoration: line-through;">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <span class="product-badge" style="position: static;">
                            <?php 
                            $discount = (($product['price'] - $product['discount_price']) / $product['price']) * 100;
                            echo round($discount) . '% OFF';
                            ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Stats -->
            <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem; padding: 1rem; background-color: var(--bg-secondary); border-radius: 0.5rem;">
                <div>
                    <i class="fas fa-download" style="color: var(--primary-color);"></i>
                    <span style="margin-left: 0.5rem; font-weight: 600;"><?php echo number_format($product['downloads']); ?></span>
                    <small style="color: var(--text-secondary); margin-left: 0.25rem;">downloads</small>
                </div>
                <div>
                    <i class="fas fa-eye" style="color: var(--primary-color);"></i>
                    <span style="margin-left: 0.5rem; font-weight: 600;"><?php echo number_format($product['views']); ?></span>
                    <small style="color: var(--text-secondary); margin-left: 0.25rem;">views</small>
                </div>
            </div>
            
            <!-- Short Description -->
            <?php if ($product['short_description']): ?>
            <p style="font-size: 1.125rem; color: var(--text-secondary); margin-bottom: 1.5rem;">
                <?php echo nl2br(htmlspecialchars($product['short_description'])); ?>
            </p>
            <?php endif; ?>
            
            <!-- Demo URL -->
            <?php if ($product['demo_url']): ?>
            <div style="margin-bottom: 1.5rem;">
                <a href="<?php echo htmlspecialchars($product['demo_url']); ?>" target="_blank" class="btn btn-outline btn-lg btn-block">
                    <i class="fas fa-external-link-alt"></i> View Live Demo
                </a>
            </div>
            <?php endif; ?>
            
            <!-- Action Buttons -->
            <div style="display: flex; gap: 1rem; margin-bottom: 1.5rem;">
                <?php if (isLoggedIn()): ?>
                    <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn btn-primary btn-lg" style="flex: 1;">
                        <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <a href="<?php echo SITE_URL; ?>/checkout.php?product=<?php echo $product['id']; ?>" class="btn btn-success btn-lg" style="flex: 1;">
                        <i class="fas fa-bolt"></i> Buy Now
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/login.php" class="btn btn-primary btn-lg btn-block">
                        <i class="fas fa-sign-in-alt"></i> Login to Purchase
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Features -->
            <div class="card">
                <div class="card-body">
                    <h4 style="margin-bottom: 1rem;"><i class="fas fa-check-circle" style="color: var(--success-color);"></i> What's Included</h4>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-check" style="color: var(--success-color); margin-right: 0.5rem;"></i>
                            Instant digital download
                        </li>
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-check" style="color: var(--success-color); margin-right: 0.5rem;"></i>
                            Lifetime updates
                        </li>
                        <li style="padding: 0.5rem 0; border-bottom: 1px solid var(--border-color);">
                            <i class="fas fa-check" style="color: var(--success-color); margin-right: 0.5rem;"></i>
                            Documentation included
                        </li>
                        <li style="padding: 0.5rem 0;">
                            <i class="fas fa-check" style="color: var(--success-color); margin-right: 0.5rem;"></i>
                            Customer support
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Product Description -->
    <div class="card mt-4">
        <div class="card-body">
            <h3 class="mb-3"><i class="fas fa-info-circle"></i> Product Description</h3>
            <div style="color: var(--text-secondary); line-height: 1.8;">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </div>
        </div>
    </div>
    
    <!-- Related Products -->
    <?php if (!empty($relatedProducts)): ?>
    <div class="mt-4">
        <h3 class="mb-3">Related Products</h3>
        <div class="product-grid" style="grid-template-columns: repeat(4, 1fr);">
            <?php foreach ($relatedProducts as $relProduct): ?>
            <div class="product-card" onclick="window.location.href='<?php echo SITE_URL; ?>/product.php?slug=<?php echo $relProduct['slug']; ?>'">
                <div style="position: relative;">
                    <?php
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                    $stmt->execute([$relProduct['id']]);
                    $screenshot = $stmt->fetch();
                    $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/400x200?text=' . urlencode($relProduct['title']);
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($relProduct['title']); ?>" class="product-image">
                </div>
                
                <div class="product-info">
                    <h4 class="product-title"><?php echo htmlspecialchars($relProduct['title']); ?></h4>
                    <div class="product-price">
                        <span class="price-current">
                            <?php echo formatPrice($relProduct['discount_price'] ?? $relProduct['price']); ?>
                        </span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

