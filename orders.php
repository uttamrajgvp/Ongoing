<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Order.php';

// Require login
if (!isLoggedIn()) {
    setFlash('warning', 'Please login to view your orders');
    redirect(SITE_URL . '/login.php');
}

$pageTitle = 'My Orders - ' . getSetting('site_name', 'DigitalPro');

$orderClass = new Order();
$userId = getCurrentUserId();

$page = intval($_GET['page'] ?? 1);
$result = $orderClass->getUserOrders($userId, $page, 10);
$orders = $result['orders'];
$totalPages = $result['pages'];

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="mb-4"><i class="fas fa-shopping-bag"></i> My Orders</h1>
    
    <?php if (empty($orders)): ?>
        <div class="card">
            <div class="card-body text-center" style="padding: 3rem;">
                <i class="fas fa-shopping-bag" style="font-size: 5rem; color: var(--text-tertiary); opacity: 0.5; margin-bottom: 1rem;"></i>
                <h3>No orders yet</h3>
                <p style="color: var(--text-secondary); margin-bottom: 2rem;">Start shopping and your orders will appear here</p>
                <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart"></i> Browse Products
                </a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
        <div class="card mb-3">
            <div class="card-body">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem; flex-wrap: wrap; gap: 1rem;">
                    <div>
                        <h3 style="margin-bottom: 0.5rem;">
                            Order #<?php echo htmlspecialchars($order['order_number']); ?>
                        </h3>
                        <p style="color: var(--text-secondary); margin: 0;">
                            <i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                        </p>
                    </div>
                    
                    <div style="text-align: right;">
                        <div style="font-size: 1.5rem; font-weight: 700; color: var(--primary-color); margin-bottom: 0.5rem;">
                            <?php echo formatPrice($order['total']); ?>
                        </div>
                        
                        <?php
                        $statusColors = [
                            'pending' => 'warning',
                            'completed' => 'success',
                            'failed' => 'danger',
                            'refunded' => 'info'
                        ];
                        $statusColor = $statusColors[$order['payment_status']] ?? 'secondary';
                        ?>
                        <span class="badge" style="background-color: var(--<?php echo $statusColor; ?>-color); color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-size: 0.875rem;">
                            <?php echo ucfirst($order['payment_status']); ?>
                        </span>
                    </div>
                </div>
                
                <hr>
                
                <!-- Order Items -->
                <div class="mb-3">
                    <h4 class="mb-2">Items:</h4>
                    <?php foreach ($order['items'] as $item): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                        <div style="flex: 1;">
                            <strong><?php echo htmlspecialchars($item['product_title']); ?></strong>
                            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                <i class="fas fa-download"></i> Downloaded: <?php echo $item['download_count']; ?> times
                                <?php if ($item['download_expires_at']): ?>
                                    <span style="margin-left: 1rem;">
                                        <i class="fas fa-clock"></i> Expires: <?php echo date('M d, Y', strtotime($item['download_expires_at'])); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div style="text-align: right;">
                            <div style="font-weight: 600; margin-bottom: 0.5rem;">
                                <?php echo formatPrice($item['price']); ?>
                            </div>
                            
                            <?php if ($order['payment_status'] === 'completed'): ?>
                                <?php
                                $downloadLimit = getSetting('default_download_limit', 10);
                                $canDownload = $item['download_count'] < $downloadLimit;
                                
                                if ($item['download_expires_at']) {
                                    $canDownload = $canDownload && strtotime($item['download_expires_at']) > time();
                                }
                                ?>
                                
                                <?php if ($canDownload && !empty($item['file_path'])): ?>
                                    <a href="<?php echo SITE_URL; ?>/download.php?token=<?php echo $item['download_token']; ?>" class="btn btn-primary btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                <?php elseif (!$canDownload): ?>
                                    <span style="color: var(--danger-color); font-size: 0.875rem;">
                                        <i class="fas fa-exclamation-circle"></i> Download limit reached
                                    </span>
                                <?php elseif (empty($item['file_path'])): ?>
                                    <span style="color: var(--text-tertiary); font-size: 0.875rem;">
                                        <i class="fas fa-times-circle"></i> File not available
                                    </span>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Order Summary -->
                <div style="background-color: var(--bg-secondary); padding: 1rem; border-radius: 0.5rem;">
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                        <span style="color: var(--text-secondary);">Subtotal:</span>
                        <span><?php echo formatPrice($order['subtotal']); ?></span>
                    </div>
                    
                    <?php if ($order['discount'] > 0): ?>
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem; color: var(--success-color);">
                        <span>Discount:</span>
                        <span>-<?php echo formatPrice($order['discount']); ?></span>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; justify-content: space-between; margin-bottom: 0.25rem;">
                        <span style="color: var(--text-secondary);">Tax:</span>
                        <span><?php echo formatPrice($order['tax']); ?></span>
                    </div>
                    
                    <?php if ($order['transaction_id']): ?>
                    <div style="display: flex; justify-content: space-between; margin-top: 0.5rem; padding-top: 0.5rem; border-top: 1px solid var(--border-color); font-size: 0.875rem; color: var(--text-secondary);">
                        <span>Transaction ID:</span>
                        <span><?php echo htmlspecialchars($order['transaction_id']); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex justify-center mt-4" style="gap: 0.5rem;">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>" class="btn btn-outline">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a 
                    href="?page=<?php echo $i; ?>" 
                    class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-outline'; ?>"
                >
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>" class="btn btn-outline">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

