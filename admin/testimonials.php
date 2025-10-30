<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Testimonial.php';

$pageTitle = 'Testimonials - Admin Panel';
$testimonialClass = new Testimonial();

// Handle status update (approve/reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = sanitize($_GET['action']);
    
    if (in_array($action, ['approved', 'rejected', 'pending'])) {
        $result = $testimonialClass->updateStatus($id, $action);
        
        if ($result['success']) {
            setFlash('success', $result['message']);
        } else {
            setFlash('danger', $result['message']);
        }
    }
    
    redirect(SITE_URL . '/admin/testimonials.php');
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $testimonialClass->deleteTestimonial($id);
    
    if ($result['success']) {
        setFlash('success', $result['message']);
    } else {
        setFlash('danger', $result['message']);
    }
    
    redirect(SITE_URL . '/admin/testimonials.php');
}

// Get testimonials (filter by status)
$statusFilter = sanitize($_GET['status'] ?? '');
$testimonials = $testimonialClass->getAllTestimonials($statusFilter ?: null);

// Count by status
$pending = count(array_filter($testimonials, fn($t) => $t['status'] === 'pending'));
$approved = count(array_filter($testimonials, fn($t) => $t['status'] === 'approved'));
$rejected = count(array_filter($testimonials, fn($t) => $t['status'] === 'rejected'));

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-star"></i> Testimonials</h1>
    <div class="stats-mini" style="display: flex; gap: 1rem;">
        <span><strong><?php echo $pending; ?></strong> Pending</span>
        <span><strong><?php echo $approved; ?></strong> Approved</span>
        <span><strong><?php echo $rejected; ?></strong> Rejected</span>
    </div>
</div>

<!-- Status Filter -->
<div class="card mb-4">
    <div class="card-body">
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <a href="<?php echo SITE_URL; ?>/admin/testimonials.php" class="btn <?php echo !$statusFilter ? 'btn-primary' : 'btn-outline'; ?>">
                All (<?php echo count($testimonials); ?>)
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/testimonials.php?status=pending" class="btn <?php echo $statusFilter === 'pending' ? 'btn-primary' : 'btn-outline'; ?>">
                Pending (<?php echo $pending; ?>)
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/testimonials.php?status=approved" class="btn <?php echo $statusFilter === 'approved' ? 'btn-primary' : 'btn-outline'; ?>">
                Approved (<?php echo $approved; ?>)
            </a>
            <a href="<?php echo SITE_URL; ?>/admin/testimonials.php?status=rejected" class="btn <?php echo $statusFilter === 'rejected' ? 'btn-primary' : 'btn-outline'; ?>">
                Rejected (<?php echo $rejected; ?>)
            </a>
        </div>
    </div>
</div>

<!-- Testimonials List -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($testimonials)): ?>
            <div class="empty-state">
                <i class="fas fa-star"></i>
                <h3>No testimonials found</h3>
                <p>Customer testimonials will appear here</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Rating</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($testimonials as $testimonial): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <?php
                                $avatarUrl = $testimonial['avatar'] 
                                    ? SITE_URL . '/uploads/avatars/' . $testimonial['avatar']
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($testimonial['name']) . '&background=ec4899&color=fff';
                                ?>
                                <img 
                                    src="<?php echo $avatarUrl; ?>" 
                                    alt="<?php echo htmlspecialchars($testimonial['name']); ?>" 
                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;"
                                >
                                <div>
                                    <strong><?php echo htmlspecialchars($testimonial['name']); ?></strong>
                                    <?php if ($testimonial['email']): ?>
                                    <br><small style="color: var(--text-secondary);"><?php echo htmlspecialchars($testimonial['email']); ?></small>
                                    <?php endif; ?>
                                    <?php if ($testimonial['user_name']): ?>
                                    <br><small style="color: var(--text-tertiary);"><i class="fas fa-user"></i> <?php echo htmlspecialchars($testimonial['user_name']); ?></small>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="color: #fbbf24;">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <i class="fas fa-star<?php echo $i < $testimonial['rating'] ? '' : '-o'; ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <small style="color: var(--text-secondary);"><?php echo $testimonial['rating']; ?>/5</small>
                        </td>
                        <td>
                            <div style="max-width: 400px;">
                                <?php echo nl2br(htmlspecialchars(substr($testimonial['message'], 0, 150))); ?>
                                <?php if (strlen($testimonial['message']) > 150): ?>...<?php endif; ?>
                            </div>
                        </td>
                        <td><?php echo date('M d, Y', strtotime($testimonial['created_at'])); ?></td>
                        <td>
                            <?php
                            $statusBadge = [
                                'pending' => 'badge-warning',
                                'approved' => 'badge-success',
                                'rejected' => 'badge-danger'
                            ][$testimonial['status']] ?? 'badge-secondary';
                            ?>
                            <span class="badge <?php echo $statusBadge; ?>">
                                <?php echo ucfirst($testimonial['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if ($testimonial['status'] !== 'approved'): ?>
                                <a 
                                    href="<?php echo SITE_URL; ?>/admin/testimonials.php?action=approved&id=<?php echo $testimonial['id']; ?>" 
                                    class="btn btn-sm btn-success btn-icon" 
                                    title="Approve"
                                    onclick="return confirm('Approve this testimonial?')"
                                >
                                    <i class="fas fa-check"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if ($testimonial['status'] !== 'rejected'): ?>
                                <a 
                                    href="<?php echo SITE_URL; ?>/admin/testimonials.php?action=rejected&id=<?php echo $testimonial['id']; ?>" 
                                    class="btn btn-sm btn-warning btn-icon" 
                                    title="Reject"
                                    onclick="return confirm('Reject this testimonial?')"
                                >
                                    <i class="fas fa-times"></i>
                                </a>
                                <?php endif; ?>
                                
                                <?php if ($testimonial['status'] === 'approved' || $testimonial['status'] === 'rejected'): ?>
                                <a 
                                    href="<?php echo SITE_URL; ?>/admin/testimonials.php?action=pending&id=<?php echo $testimonial['id']; ?>" 
                                    class="btn btn-sm btn-outline btn-icon" 
                                    title="Move to Pending"
                                >
                                    <i class="fas fa-undo"></i>
                                </a>
                                <?php endif; ?>
                                
                                <button 
                                    onclick="confirmDelete('Delete this testimonial?', '<?php echo SITE_URL; ?>/admin/testimonials.php?delete=<?php echo $testimonial['id']; ?>')" 
                                    class="btn btn-sm btn-danger btn-icon"
                                    title="Delete"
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

<script>
function confirmDelete(message, url) {
    if (confirm(message)) {
        window.location.href = url;
    }
}
</script>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

