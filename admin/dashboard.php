<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Order.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/User.php';

$pageTitle = 'Dashboard - Admin Panel';

$orderClass = new Order();
$productClass = new Product();
$userClass = new User();

// Get statistics
$db = Database::getInstance()->getConnection();

// Total revenue
$stmt = $db->query("SELECT SUM(total) as revenue FROM orders WHERE payment_status = 'completed'");
$totalRevenue = $stmt->fetch()['revenue'] ?? 0;

// Total orders
$stmt = $db->query("SELECT COUNT(*) as count FROM orders");
$totalOrders = $stmt->fetch()['count'];

// Total products
$stmt = $db->query("SELECT COUNT(*) as count FROM products");
$totalProducts = $stmt->fetch()['count'];

// Total users
$stmt = $db->query("SELECT COUNT(*) as count FROM users WHERE role = 'user'");
$totalUsers = $stmt->fetch()['count'];

// Pending orders
$stmt = $db->query("SELECT COUNT(*) as count FROM orders WHERE payment_status = 'pending'");
$pendingOrders = $stmt->fetch()['count'];

// Recent orders
$result = $orderClass->getAllOrders(1, 5);
$recentOrders = $result['orders'];

// Top selling products
$topProducts = $orderClass->getTopSellingProducts(5);

// Sales analytics
$salesData = $orderClass->getSalesAnalytics('month');

include __DIR__ . '/includes/admin_header.php';
?>

<h1 class="mb-4"><i class="fas fa-tachometer-alt"></i> Dashboard</h1>

<!-- Stats Cards -->
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-card-icon primary">
            <i class="fas fa-dollar-sign"></i>
        </div>
        <div class="stat-card-info">
            <div class="stat-card-label">Total Revenue</div>
            <div class="stat-card-value"><?php echo formatPrice($totalRevenue); ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon success">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="stat-card-info">
            <div class="stat-card-label">Total Orders</div>
            <div class="stat-card-value"><?php echo number_format($totalOrders); ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon warning">
            <i class="fas fa-box"></i>
        </div>
        <div class="stat-card-info">
            <div class="stat-card-label">Total Products</div>
            <div class="stat-card-value"><?php echo number_format($totalProducts); ?></div>
        </div>
    </div>
    
    <div class="stat-card">
        <div class="stat-card-icon danger">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-card-info">
            <div class="stat-card-label">Total Users</div>
            <div class="stat-card-value"><?php echo number_format($totalUsers); ?></div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="card mb-4">
    <div class="card-body">
        <h3 class="mb-3"><i class="fas fa-bolt"></i> Quick Actions</h3>
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <a href="<?php echo SITE_URL; ?>/admin/products.php?action=add" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/coupons.php?action=add" class="btn btn-secondary">
                <i class="fas fa-ticket-alt"></i> Create Coupon
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-success">
                <i class="fas fa-shopping-cart"></i> View Orders
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/settings.php" class="btn btn-outline">
                <i class="fas fa-cog"></i> Settings
            </a>
        </div>
    </div>
</div>

<div class="grid grid-cols-2" style="gap: 2rem;">
    <!-- Recent Orders -->
    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3><i class="fas fa-shopping-bag"></i> Recent Orders</h3>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            
            <?php if (empty($recentOrders)): ?>
                <div class="empty-state">
                    <i class="fas fa-shopping-cart"></i>
                    <p>No orders yet</p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['user_name']); ?></td>
                                <td><strong><?php echo formatPrice($order['total']); ?></strong></td>
                                <td><span class="status-badge <?php echo $order['payment_status']; ?>"><?php echo ucfirst($order['payment_status']); ?></span></td>
                                <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Top Products -->
    <div class="card">
        <div class="card-body">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h3><i class="fas fa-star"></i> Top Selling Products</h3>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-sm btn-outline">View All</a>
            </div>
            
            <?php if (empty($topProducts)): ?>
                <div class="empty-state">
                    <i class="fas fa-box"></i>
                    <p>No sales data yet</p>
                </div>
            <?php else: ?>
                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <?php foreach ($topProducts as $product): ?>
                    <div style="display: flex; justify-content: space-between; align-items: center; padding: 1rem; background-color: var(--bg-secondary); border-radius: 0.5rem;">
                        <div>
                            <strong><?php echo htmlspecialchars($product['title']); ?></strong>
                            <div style="font-size: 0.875rem; color: var(--text-secondary); margin-top: 0.25rem;">
                                <?php echo number_format($product['sales_count']); ?> sales
                            </div>
                        </div>
                        <div style="text-align: right;">
                            <div style="font-weight: 700; color: var(--primary-color);">
                                <?php echo formatPrice($product['total_revenue']); ?>
                            </div>
                            <div style="font-size: 0.875rem; color: var(--text-secondary);">
                                Revenue
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Sales Chart -->
<?php if (!empty($salesData)): ?>
<div class="card mt-4">
    <div class="card-body">
        <h3 class="mb-3"><i class="fas fa-chart-line"></i> Sales Overview (Last 12 Months)</h3>
        
        <div style="overflow-x: auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Period</th>
                        <th>Orders</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach (array_reverse($salesData) as $data): ?>
                    <tr>
                        <td><strong><?php echo date('F Y', strtotime($data['period'] . '-01')); ?></strong></td>
                        <td><?php echo number_format($data['order_count']); ?> orders</td>
                        <td><strong style="color: var(--primary-color);"><?php echo formatPrice($data['revenue']); ?></strong></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php endif; ?>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

