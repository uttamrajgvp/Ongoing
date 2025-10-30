<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Support.php';

$pageTitle = 'Support Tickets - Admin Panel';
$supportClass = new Support();

// Get tickets
$page = intval($_GET['page'] ?? 1);
$status = sanitize($_GET['status'] ?? '');

$result = $supportClass->getAllTickets($page, 20, $status);
$tickets = $result['tickets'];
$totalPages = $result['pages'];
$total = $result['total'];

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-headset"></i> Support Tickets</h1>
    <div class="stats-mini">
        <span><strong><?php echo $total; ?></strong> Total Tickets</span>
    </div>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="" class="flex" style="gap: 1rem; align-items: end;">
            <div class="form-group" style="margin-bottom: 0;">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-control form-select">
                    <option value="">All Statuses</option>
                    <option value="open" <?php echo $status === 'open' ? 'selected' : ''; ?>>Open</option>
                    <option value="in_progress" <?php echo $status === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                    <option value="closed" <?php echo $status === 'closed' ? 'selected' : ''; ?>>Closed</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-filter"></i> Filter
            </button>
            <a href="<?php echo SITE_URL; ?>/admin/support.php" class="btn btn-outline">
                <i class="fas fa-redo"></i> Reset
            </a>
        </form>
    </div>
</div>

<!-- Tickets List -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($tickets)): ?>
            <div class="empty-state">
                <i class="fas fa-headset"></i>
                <h3>No support tickets</h3>
                <p>Customer support tickets will appear here</p>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Subject</th>
                        <th>User</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td><strong>#<?php echo $ticket['id']; ?></strong></td>
                        <td><?php echo htmlspecialchars($ticket['subject']); ?></td>
                        <td>
                            <?php echo htmlspecialchars($ticket['user_name'] ?? 'Unknown'); ?>
                            <br>
                            <small style="color: var(--text-secondary);"><?php echo htmlspecialchars($ticket['user_email'] ?? ''); ?></small>
                        </td>
                        <td>
                            <?php
                            $priorityBadge = [
                                'low' => 'badge-secondary',
                                'medium' => 'badge-warning',
                                'high' => 'badge-danger'
                            ][$ticket['priority']] ?? 'badge-secondary';
                            ?>
                            <span class="status-badge <?php echo $priorityBadge; ?>">
                                <?php echo ucfirst($ticket['priority']); ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $statusBadge = [
                                'open' => 'badge-primary',
                                'in_progress' => 'badge-warning',
                                'closed' => 'badge-secondary'
                            ][$ticket['status']] ?? 'badge-secondary';
                            ?>
                            <span class="status-badge <?php echo $statusBadge; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $ticket['status'])); ?>
                            </span>
                        </td>
                        <td><?php echo timeAgo($ticket['updated_at']); ?></td>
                        <td>
                            <div class="action-buttons">
                                <a href="<?php echo SITE_URL; ?>/admin/ticket_details.php?id=<?php echo $ticket['id']; ?>" class="btn btn-sm btn-primary btn-icon">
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
                <a href="?page=<?php echo $i; ?><?php echo $status ? '&status=' . $status : ''; ?>" 
                   class="pagination-link <?php echo $page === $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

