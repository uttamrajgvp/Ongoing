<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Order.php';

$pageTitle = 'Orders - Admin Panel';
$orderClass = new Order();

// Get orders with pagination
$page = intval($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');
$search = sanitize($_GET['search'] ?? '');

$filters = [];
if ($status) $filters['status'] = $status;
if ($search) $filters['search'] = $search;

$result = $orderClass->getAllOrders($page, 20, $filters);
$orders = $result['orders'];
$totalPages = $result['pages'];
$total = $result['total'];

// Add item count for each order
foreach ($orders as &$order) {
    $stmt = Database::getInstance()->getConnection()->prepare("SELECT COUNT(*) FROM order_items WHERE order_id = ?");
    $stmt->execute([$order['id']]);
    $order['item_count'] = $stmt->fetchColumn();
}

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-shopping-cart"></i> Orders</h1>
    <div class="stats-mini">
        <span><strong><?php echo $total; ?></strong> Total Orders</span>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="flex" style="gap: 1rem; flex-wrap: wrap; align-items: end;">
            <div class="form-group" style="flex: 1; min-width: 250px; margin-bottom: 0;">
                <label for="search" class="form-label">Search</label>
                <input 
                    type="text" 
                    id="search" 
                    name="search" 
                    class="form-control" 
                    placeholder="Search by order number, email..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control form-select">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo $status === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="completed" <?php echo $status === 'completed' ? 'selected' : ''; ?>>Completed</option>
                    <option value="failed" <?php echo $status === 'failed' ? 'selected' : ''; ?>>Failed</option>
                    <option value="refunded" <?php echo $status === 'refunded' ? 'selected' : ''; ?>>Refunded</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/orders.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Orders List -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($orders)): ?>
            <div class="empty-state">
                <i class="fas fa-shopping-cart"></i>
                <h3>No orders found</h3>
                <p>Orders will appear here when customers make purchases</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Amount</th>
                        <th>Payment</th>
                        <th>Order Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                        </td>
                        <td>
                            <?php echo htmlspecialchars($order['user_name'] ?? 'Unknown'); ?>
                            <br>
                            <small style="color: var(--text-secondary);"><?php echo htmlspecialchars($order['user_email'] ?? ''); ?></small>
                        </td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                <strong><?php echo formatPrice($order['total']); ?></strong>
                                <small style="color: var(--text-secondary);">
                                    Subtotal: <?php echo formatPrice($order['subtotal']); ?>
                                </small>
                                <?php if ($order['discount'] > 0): ?>
                                <small style="color: var(--success-color);">
                                    Discount: -<?php echo formatPrice($order['discount']); ?>
                                </small>
                                <?php endif; ?>
                                <?php if ($order['tax'] > 0): ?>
                                <small style="color: var(--text-secondary);">
                                    Tax: <?php echo formatPrice($order['tax']); ?>
                                </small>
                                <?php endif; ?>
                                <small style="color: var(--text-tertiary);">
                                    <?php echo $order['item_count'] ?? 0; ?> item(s)
                                </small>
                            </div>
                        </td>
                        <td>
                            <?php
                            $paymentBadge = [
                                'pending' => 'badge-warning',
                                'completed' => 'badge-success',
                                'failed' => 'badge-danger',
                                'refunded' => 'badge-secondary'
                            ][$order['payment_status']] ?? 'badge-secondary';
                            ?>
                            <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                <span class="status-badge <?php echo $paymentBadge; ?>">
                                    <?php echo ucfirst($order['payment_status']); ?>
                                </span>
                                <?php if ($order['payment_gateway']): ?>
                                <small style="color: var(--text-secondary);">
                                    via <?php echo ucfirst($order['payment_gateway']); ?>
                                </small>
                                <?php endif; ?>
                                <?php if ($order['transaction_id']): ?>
                                <small style="color: var(--text-tertiary); font-family: monospace; font-size: 0.7rem;">
                                    <?php echo substr($order['transaction_id'], 0, 16); ?>...
                                </small>
                                <?php endif; ?>
                                <?php if ($order['payment_method']): ?>
                                <small style="color: var(--text-tertiary);">
                                    <?php echo ucfirst($order['payment_method']); ?>
                                </small>
                                <?php endif; ?>
                            </div>
                        </td>
                        <td>
                            <?php
                            $orderStatusBadge = [
                                'processing' => 'badge-primary',
                                'completed' => 'badge-success',
                                'cancelled' => 'badge-danger'
                            ][$order['order_status']] ?? 'badge-secondary';
                            ?>
                            <span class="status-badge <?php echo $orderStatusBadge; ?>">
                                <?php echo ucfirst($order['order_status']); ?>
                            </span>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo SITE_URL; ?>/admin/order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary btn-icon" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    
    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
    <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
        <div class="pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?><?php echo $status ? '&status=' . $status : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                   class="pagination-link <?php echo $page === $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

