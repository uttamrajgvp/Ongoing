<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Cart.php';
require_once __DIR__ . '/classes/Coupon.php';
require_once __DIR__ . '/classes/Order.php';

// Require login
if (!isLoggedIn()) {
    setFlash('warning', 'Please login to checkout');
    redirect(SITE_URL . '/login.php');
}

$pageTitle = 'Checkout - ' . getSetting('site_name', 'DigitalPro');

$cartClass = new Cart();
$couponClass = new Coupon();
$orderClass = new Order();
$userId = getCurrentUserId();

// Handle single product purchase
$singleProduct = isset($_GET['product']) ? intval($_GET['product']) : null;

if ($singleProduct) {
    // Add product to cart if not already there
    $cartClass->addItem($userId, $singleProduct);
}

// Get cart items and totals
$cartData = $cartClass->getCartTotals($userId);
$items = $cartData['items'];
$subtotal = $cartData['subtotal'];

// Redirect if cart is empty
if (empty($items)) {
    setFlash('warning', 'Your cart is empty');
    redirect(SITE_URL . '/cart.php');
}

// Handle coupon application
$discount = 0;
$couponId = null;
$couponCode = '';

if (isset($_SESSION['applied_coupon'])) {
    $couponCode = $_SESSION['applied_coupon'];
    $couponResult = $couponClass->validateCoupon($couponCode, $subtotal);
    
    if ($couponResult['success']) {
        $discount = $couponResult['discount'];
        $couponId = $couponResult['coupon']['id'];
    } else {
        unset($_SESSION['applied_coupon']);
    }
}

// Calculate totals
$taxPercentage = getSetting('tax_percentage', 0);
$tax = (($subtotal - $discount) * $taxPercentage) / 100;
$total = $subtotal - $discount + $tax;

// Handle order creation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $paymentMethod = sanitize($_POST['payment_method'] ?? 'stripe');
    
    // Create order
    $result = $orderClass->createOrder($userId, $items, $couponId, $paymentMethod);
    
    if ($result['success']) {
        // Clear cart
        $cartClass->clearCart($userId);
        
        // Clear coupon
        unset($_SESSION['applied_coupon']);
        
        // Redirect to payment processing
        $_SESSION['pending_order_id'] = $result['order_id'];
        redirect(SITE_URL . '/payment.php?order=' . $result['order_id']);
    } else {
        setFlash('danger', $result['message']);
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="mb-4"><i class="fas fa-credit-card"></i> Checkout</h1>
    
    <div class="grid grid-cols-3" style="gap: 2rem;">
        <!-- Checkout Form -->
        <div style="grid-column: span 2;">
            <form method="POST" action="">
                <!-- Order Items -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="mb-3"><i class="fas fa-shopping-bag"></i> Order Items</h3>
                        
                        <?php foreach ($items as $item): ?>
                        <div style="display: flex; gap: 1rem; align-items: center; padding: 1rem 0; border-bottom: 1px solid var(--border-color);">
                            <?php
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                            $stmt->execute([$item['product_id']]);
                            $screenshot = $stmt->fetch();
                            $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/80';
                            ?>
                            <img 
                                src="<?php echo $imagePath; ?>" 
                                alt="<?php echo htmlspecialchars($item['title']); ?>"
                                style="width: 80px; height: 60px; object-fit: cover; border-radius: 0.5rem;"
                            >
                            
                            <div style="flex: 1;">
                                <h5><?php echo htmlspecialchars($item['title']); ?></h5>
                            </div>
                            
                            <div style="text-align: right;">
                                <span style="font-size: 1.25rem; font-weight: 700; color: var(--primary-color);">
                                    <?php echo formatPrice($item['final_price']); ?>
                                </span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- Coupon Code -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="mb-3"><i class="fas fa-tag"></i> Discount Code</h3>
                        
                        <?php if ($couponCode): ?>
                            <div class="alert alert-success">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span><i class="fas fa-check-circle"></i> Coupon applied: <strong><?php echo htmlspecialchars($couponCode); ?></strong></span>
                                    <a href="<?php echo SITE_URL; ?>/api/coupon.php?action=remove" class="btn btn-sm btn-danger">Remove</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div style="display: flex; gap: 0.5rem;">
                                <input 
                                    type="text" 
                                    id="coupon-code" 
                                    class="form-control" 
                                    placeholder="Enter coupon code"
                                >
                                <button type="button" onclick="applyCoupon()" class="btn btn-primary">
                                    Apply
                                </button>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Payment Method -->
                <div class="card mb-3">
                    <div class="card-body">
                        <h3 class="mb-3"><i class="fas fa-credit-card"></i> Payment Method</h3>
                        
                        <?php
                        $paymentGateway = getSetting('payment_gateway', 'stripe');
                        ?>
                        
                        <div class="form-group">
                            <?php if ($paymentGateway === 'stripe'): ?>
                                <label class="form-label" style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 0.5rem; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="stripe" checked style="margin-right: 1rem;">
                                    <i class="fab fa-stripe" style="font-size: 2rem; margin-right: 1rem;"></i>
                                    <span style="flex: 1;">Credit / Debit Card (Stripe)</span>
                                </label>
                            <?php elseif ($paymentGateway === 'razorpay'): ?>
                                <label class="form-label" style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 0.5rem; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="razorpay" checked style="margin-right: 1rem;">
                                    <i class="fas fa-credit-card" style="font-size: 2rem; margin-right: 1rem; color: var(--primary-color);"></i>
                                    <span style="flex: 1;">Razorpay</span>
                                </label>
                            <?php elseif ($paymentGateway === 'paypal'): ?>
                                <label class="form-label" style="display: flex; align-items: center; padding: 1rem; border: 2px solid var(--border-color); border-radius: 0.5rem; cursor: pointer;">
                                    <input type="radio" name="payment_method" value="paypal" checked style="margin-right: 1rem;">
                                    <i class="fab fa-paypal" style="font-size: 2rem; margin-right: 1rem; color: #0070ba;"></i>
                                    <span style="flex: 1;">PayPal</span>
                                </label>
                            <?php endif; ?>
                        </div>
                        
                        <div class="alert alert-info" style="margin-top: 1rem;">
                            <i class="fas fa-info-circle"></i> Your payment information is secure and encrypted
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="btn btn-success btn-lg btn-block">
                    <i class="fas fa-lock"></i> Place Order - <?php echo formatPrice($total); ?>
                </button>
            </form>
        </div>
        
        <!-- Order Summary -->
        <div>
            <div class="card" style="position: sticky; top: 100px;">
                <div class="card-body">
                    <h3 class="mb-3">Order Summary</h3>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; padding: 0.5rem 0;">
                            <span style="color: var(--text-secondary);">Subtotal</span>
                            <span style="font-weight: 600;"><?php echo formatPrice($subtotal); ?></span>
                        </div>
                        
                        <?php if ($discount > 0): ?>
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; padding: 0.5rem 0; color: var(--success-color);">
                            <span>Discount</span>
                            <span style="font-weight: 600;">-<?php echo formatPrice($discount); ?></span>
                        </div>
                        <?php endif; ?>
                        
                        <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; padding: 0.5rem 0;">
                            <span style="color: var(--text-secondary);">Tax (<?php echo $taxPercentage; ?>%)</span>
                            <span style="font-weight: 600;"><?php echo formatPrice($tax); ?></span>
                        </div>
                        
                        <hr>
                        
                        <div style="display: flex; justify-content: space-between; font-size: 1.5rem; font-weight: 700; padding: 0.5rem 0;">
                            <span>Total</span>
                            <span style="color: var(--primary-color);">
                                <?php echo formatPrice($total); ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="alert alert-info">
                        <ul style="margin: 0; padding-left: 1.5rem; font-size: 0.875rem;">
                            <li>Instant digital delivery</li>
                            <li>Secure payment processing</li>
                            <li>Lifetime access</li>
                            <li>Money-back guarantee</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

