<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Order.php';

// Require login
if (!isLoggedIn()) {
    setFlash('warning', 'Please login to continue');
    redirect(SITE_URL . '/login.php');
}

$orderId = intval($_GET['order'] ?? 0);

if (!$orderId) {
    redirect(SITE_URL . '/cart.php');
}

$orderClass = new Order();
$userId = getCurrentUserId();

// Get order details
$order = $orderClass->getOrderById($orderId, $userId);

if (!$order || $order['payment_status'] !== 'pending') {
    redirect(SITE_URL . '/orders.php');
}

$pageTitle = 'Payment - Order #' . $order['order_number'];

// Handle payment callback (for demo purposes, auto-complete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $transactionId = 'DEMO-' . strtoupper(uniqid());
    
    // Update payment status
    $result = $orderClass->updatePaymentStatus(
        $orderId,
        'completed',
        $transactionId,
        $order['payment_gateway'] ?? 'demo'
    );
    
    if ($result['success']) {
        setFlash('success', 'Payment successful! You can now download your products.');
        redirect(SITE_URL . '/orders.php');
    } else {
        setFlash('danger', 'Payment processing failed. Please try again.');
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-body" style="padding: 2rem;">
            <div class="text-center mb-4">
                <i class="fas fa-credit-card" style="font-size: 4rem; color: var(--primary-color); margin-bottom: 1rem;"></i>
                <h2>Payment Processing</h2>
                <p style="color: var(--text-secondary);">Order #<?php echo htmlspecialchars($order['order_number']); ?></p>
            </div>
            
            <div class="card mb-3" style="background-color: var(--bg-secondary);">
                <div class="card-body">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Subtotal:</span>
                        <strong><?php echo formatPrice($order['subtotal']); ?></strong>
                    </div>
                    
                    <?php if ($order['discount'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem; color: var(--success-color);">
                        <span>Discount:</span>
                        <strong>-<?php echo formatPrice($order['discount']); ?></strong>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.5rem;">
                        <span>Tax:</span>
                        <strong><?php echo formatPrice($order['tax']); ?></strong>
                    </div>
                    
                    <hr>
                    
                    <div style="display: flex; justify-content: space-between; font-size: 1.5rem;">
                        <span>Total:</span>
                        <strong style="color: var(--primary-color);"><?php echo formatPrice($order['total']); ?></strong>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mb-3">
                <i class="fas fa-info-circle"></i> 
                <strong>Demo Mode:</strong> This is a demonstration payment gateway. In production, this would integrate with Stripe, Razorpay, or PayPal.
            </div>
            
            <form method="POST" action="">
                <button type="submit" class="btn btn-success btn-lg btn-block">
                    <i class="fas fa-check-circle"></i> Complete Payment (Demo)
                </button>
            </form>
            
            <div class="text-center mt-3">
                <a href="<?php echo SITE_URL; ?>/cart.php" style="color: var(--text-secondary);">
                    <i class="fas fa-arrow-left"></i> Back to Cart
                </a>
            </div>
            
            <div class="mt-4 text-center" style="font-size: 0.875rem; color: var(--text-secondary);">
                <i class="fas fa-lock"></i> Your payment is secure and encrypted
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

