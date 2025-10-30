<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Coupon.php';

$pageTitle = 'Coupons - Admin Panel';
$couponClass = new Coupon();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $couponClass->deleteCoupon($id);
    
    if ($result['success']) {
        setFlash('success', $result['message']);
    } else {
        setFlash('danger', $result['message']);
    }
    
    redirect(SITE_URL . '/admin/coupons.php');
}

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token');
    } else {
        $data = [
            'code' => strtoupper(sanitize($_POST['code'] ?? '')),
            'discount_type' => sanitize($_POST['discount_type'] ?? 'percentage'),
            'discount_value' => floatval($_POST['discount_value'] ?? 0),
            'min_purchase' => !empty($_POST['min_purchase']) ? floatval($_POST['min_purchase']) : null,
            'max_discount' => !empty($_POST['max_discount']) ? floatval($_POST['max_discount']) : null,
            'usage_limit' => !empty($_POST['usage_limit']) ? intval($_POST['usage_limit']) : null,
            'expires_at' => !empty($_POST['expires_at']) ? $_POST['expires_at'] : null,
            'status' => sanitize($_POST['status'] ?? 'active')
        ];
        
        if (empty($data['code']) || $data['discount_value'] <= 0) {
            setFlash('danger', 'Coupon code and discount value are required');
        } else {
            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $result = $couponClass->updateCoupon(intval($_POST['id']), $data);
            } else {
                $result = $couponClass->createCoupon($data);
            }
            
            if ($result['success']) {
                setFlash('success', $result['message']);
                redirect(SITE_URL . '/admin/coupons.php');
            } else {
                setFlash('danger', $result['message']);
            }
        }
    }
}

// Get coupon for editing
$editCoupon = null;
if (isset($_GET['edit'])) {
    $editCoupon = $couponClass->getCouponById(intval($_GET['edit']));
}

// Get all coupons
$coupons = $couponClass->getAllCoupons(false);

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-ticket-alt"></i> Coupons</h1>
</div>

<div class="grid grid-cols-3" style="gap: 2rem;">
    <!-- Coupon Form -->
    <div style="grid-column: span 1;">
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">
                    <i class="fas fa-<?php echo $editCoupon ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editCoupon ? 'Edit Coupon' : 'Create Coupon'; ?>
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <?php if ($editCoupon): ?>
                    <input type="hidden" name="id" value="<?php echo $editCoupon['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="code" class="form-label required">Coupon Code</label>
                        <input 
                            type="text" 
                            id="code" 
                            name="code" 
                            class="form-control" 
                            required
                            value="<?php echo htmlspecialchars($editCoupon['code'] ?? ''); ?>"
                            placeholder="e.g., SAVE20"
                            style="text-transform: uppercase;"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="discount_type" class="form-label">Discount Type</label>
                        <select id="discount_type" name="discount_type" class="form-control form-select">
                            <option value="percentage" <?php echo ($editCoupon['discount_type'] ?? 'percentage') === 'percentage' ? 'selected' : ''; ?>>Percentage (%)</option>
                            <option value="flat" <?php echo ($editCoupon['discount_type'] ?? '') === 'flat' ? 'selected' : ''; ?>>Flat Amount ($)</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="discount_value" class="form-label required">Discount Value</label>
                        <input 
                            type="number" 
                            id="discount_value" 
                            name="discount_value" 
                            class="form-control" 
                            step="0.01"
                            min="0"
                            required
                            value="<?php echo $editCoupon['discount_value'] ?? ''; ?>"
                            placeholder="20"
                        >
                        <small style="color: var(--text-secondary);">Enter 20 for 20% or $20 off</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="min_purchase" class="form-label">Min Purchase ($)</label>
                        <input 
                            type="number" 
                            id="min_purchase" 
                            name="min_purchase" 
                            class="form-control" 
                            step="0.01"
                            min="0"
                            value="<?php echo $editCoupon['min_purchase'] ?? ''; ?>"
                            placeholder="Optional"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="max_discount" class="form-label">Max Discount Amount ($)</label>
                        <input 
                            type="number" 
                            id="max_discount" 
                            name="max_discount" 
                            class="form-control" 
                            step="0.01"
                            min="0"
                            value="<?php echo $editCoupon['max_discount'] ?? ''; ?>"
                            placeholder="Optional - for percentage coupons"
                        >
                        <small style="color: var(--text-secondary);">Maximum discount amount (useful for percentage coupons)</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="usage_limit" class="form-label">Usage Limit</label>
                        <input 
                            type="number" 
                            id="usage_limit" 
                            name="usage_limit" 
                            class="form-control" 
                            min="0"
                            value="<?php echo $editCoupon['usage_limit'] ?? ''; ?>"
                            placeholder="Unlimited"
                        >
                        <small style="color: var(--text-secondary);">Total number of times this coupon can be used</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="expires_at" class="form-label">Expiry Date</label>
                        <input 
                            type="datetime-local" 
                            id="expires_at" 
                            name="expires_at" 
                            class="form-control"
                            value="<?php echo ($editCoupon && $editCoupon['expires_at']) ? date('Y-m-d\TH:i', strtotime($editCoupon['expires_at'])) : ''; ?>"
                        >
                    </div>
                    
                    <?php if ($editCoupon): ?>
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-control form-select">
                            <option value="active" <?php echo ($editCoupon['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($editCoupon['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="fas fa-save"></i> <?php echo $editCoupon ? 'Update' : 'Create'; ?>
                        </button>
                        <?php if ($editCoupon): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/coupons.php" class="btn btn-outline">
                            <i class="fas fa-times"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Coupons List -->
    <div style="grid-column: span 2;">
        <div class="card">
            <div class="card-body" style="padding: 0;">
                <?php if (empty($coupons)): ?>
                    <div class="empty-state">
                        <i class="fas fa-ticket-alt"></i>
                        <h3>No coupons yet</h3>
                        <p>Create discount coupons for your customers</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Code</th>
                                <th>Discount</th>
                                <th>Used</th>
                                <th>Expires</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($coupons as $coupon): ?>
                            <tr>
                                <td>
                                    <strong style="font-family: monospace; font-size: 1.1rem;"><?php echo htmlspecialchars($coupon['code']); ?></strong>
                                </td>
                                <td>
                                    <?php 
                                    echo $coupon['discount_type'] === 'percentage' 
                                        ? $coupon['discount_value'] . '%' 
                                        : formatPrice($coupon['discount_value']);
                                    ?>
                                    <?php if ($coupon['max_discount']): ?>
                                    <br><small style="color: var(--text-secondary);">Max: <?php echo formatPrice($coupon['max_discount']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo $coupon['used_count']; ?>
                                    <?php if ($coupon['usage_limit']): ?>
                                    / <?php echo $coupon['usage_limit']; ?>
                                    <?php else: ?>
                                    / ∞
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($coupon['expires_at']): ?>
                                        <?php echo date('M d, Y', strtotime($coupon['expires_at'])); ?>
                                    <?php else: ?>
                                        <span style="color: var(--text-tertiary);">Never</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($coupon['status'] === 'active'): ?>
                                    <span class="status-badge badge-success">Active</span>
                                    <?php else: ?>
                                    <span class="status-badge badge-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo SITE_URL; ?>/admin/coupons.php?edit=<?php echo $coupon['id']; ?>" class="btn btn-sm btn-primary btn-icon">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button 
                                            onclick="confirmDelete('Delete coupon <?php echo htmlspecialchars($coupon['code']); ?>?', '<?php echo SITE_URL; ?>/admin/coupons.php?delete=<?php echo $coupon['id']; ?>')" 
                                            class="btn btn-sm btn-danger btn-icon"
                                        >
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
function confirmDelete(message, url) {
    if (confirm(message)) {
        window.location.href = url;
    }
}
</script>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

