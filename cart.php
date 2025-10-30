<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Cart.php';

// Require login
if (!isLoggedIn()) {
    setFlash('warning', 'Please login to view your cart');
    redirect(SITE_URL . '/login.php');
}

$pageTitle = 'Shopping Cart - ' . getSetting('site_name', 'DigitalPro');

$cartClass = new Cart();
$userId = getCurrentUserId();

// Get cart items and totals
$cartData = $cartClass->getCartTotals($userId);
$items = $cartData['items'];
$subtotal = $cartData['subtotal'];

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="mb-4"><i class="fas fa-shopping-cart"></i> Shopping Cart</h1>
    
    <?php if (empty($items)): ?>
        <div class="card">
            <div class="card-body text-center" style="padding: 3rem;">
                <i class="fas fa-shopping-cart" style="font-size: 5rem; color: var(--text-tertiary); opacity: 0.5; margin-bottom: 1rem;"></i>
                <h3>Your cart is empty</h3>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Browse our products and add items to your cart</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-bag"></i> Browse Products
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-3" style="gap: 2rem;">
            <!-- Cart Items -->
            <div style="grid-column: span 2;">
                <?php foreach ($items as $item): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div style="display: flex; gap: 1.5rem; align-items: center;">
                            <?php
                            // Get product image
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                            $stmt->execute([$item['product_id']]);
                            $screenshot = $stmt->fetch();
                            $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/150';
                            ?>
                            <img 
                                src="<?php echo $imagePath; ?>" 
                                alt="<?php echo htmlspecialchars($item['title']); ?>"
                                style="width: 120px; height: 80px; object-fit: cover; border-radius: 0.5rem;"
                            >
                            
                            <div style="flex: 1;">
                                <h4 style="margin-bottom: 0.5rem;">
                                    <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $item['slug']; ?>">
                                        <?php echo htmlspecialchars($item['title']); ?>
                                    </a>
                                </h4>
                                
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <span style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color);">
                                        <?php echo formatPrice($item['final_price']); ?>
                                    </span>
                                    
                                    <?php if ($item['discount_price']): ?>
                                    <span style="color: var(--text-tertiary); text-decoration: line-through;">
                                        <?php echo formatPrice($item['price']); ?>
                                    </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <button 
                                onclick="confirmAction('Remove this item from cart?', () => removeFromCart(<?php echo $item['product_id']; ?>))" 
                                class="btn btn-danger"
                            >
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Order Summary -->
            <div>
                <div class="card" style="position: sticky; top: 100px;">
                    <div class="card-body">
                        <h3 class="mb-3">Order Summary</h3>
                        
                        <div style="margin-bottom: 1.5rem;">
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: var(--text-secondary);">Items (<?php echo count($items); ?>)</span>
                                <span style="font-weight: 600;"><?php echo formatPrice($subtotal); ?></span>
                            </div>
                            
                            <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                                <span style="color: var(--text-secondary);">Tax</span>
                                <span style="font-weight: 600;">
                                    <?php 
                                    $taxPercentage = getSetting('tax_percentage', 0);
                                    $tax = ($subtotal * $taxPercentage) / 100;
                                    echo formatPrice($tax); 
                                    ?>
                                </span>
                            </div>
                            
                            <hr>
                            
                            <div style="display: flex; justify-content: space-between; font-size: 1.25rem; font-weight: 700;">
                                <span>Total</span>
                                <span style="color: var(--primary-color);">
                                    <?php echo formatPrice($subtotal + $tax); ?>
                                </span>
                            </div>
                        </div>
                        
                        <a href="<?php echo SITE_URL; ?>/checkout.php" class="btn btn-primary btn-block btn-lg mb-2">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </a>
                        
                        <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline btn-block">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

