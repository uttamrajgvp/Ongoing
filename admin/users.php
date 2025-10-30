<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/User.php';

$pageTitle = 'Users - Admin Panel';
$userClass = new User();

// Handle block/unblock
if (isset($_GET['toggle_status'])) {
    $userId = intval($_GET['toggle_status']);
    $user = $userClass->getUserById($userId);
    
    if ($user) {
        $newStatus = $user['status'] === 'active' ? 'blocked' : 'active';
        $result = $userClass->updateUserStatus($userId, $newStatus);
        
        if ($result) {
            setFlash('success', 'User status updated successfully');
        } else {
            setFlash('danger', 'Failed to update user status');
        }
    }
    
    redirect(SITE_URL . '/admin/users.php');
}

// Get users
$page = intval($_GET['page'] ?? 1);
$search = sanitize($_GET['search'] ?? '');
$role = sanitize($_GET['role'] ?? '');

$result = $userClass->getAllUsers($page, 20, $search);
$users = $result['users'];
$totalPages = $result['pages'];
$total = $result['total'];

// Filter by role if specified
if ($role) {
    $users = array_filter($users, function($user) use ($role) {
        return $user['role'] === $role;
    });
    $total = count($users);
    $totalPages = ceil($total / 20);
}

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-users"></i> Users</h1>
    <div class="stats-mini">
        <span><strong><?php echo $total; ?></strong> Total Users</span>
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
                    placeholder="Search by name or email..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="role" class="form-label">Role</label>
                <select id="role" name="role" class="form-control form-select">
                    <option value="">All Roles</option>
                    <option value="customer" <?php echo $role === 'customer' ? 'selected' : ''; ?>>Customer</option>
                    <option value="admin" <?php echo $role === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    <option value="editor" <?php echo $role === 'editor' ? 'selected' : ''; ?>>Editor</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/users.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Users List -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($users)): ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No users found</h3>
            </div>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Orders</th>
                        <th>Joined</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <?php
                                $avatarUrl = $user['profile_image'] 
                                    ? SITE_URL . '/uploads/avatars/' . $user['profile_image']
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($user['name']) . '&background=6366f1&color=fff';
                                ?>
                                <img 
                                    src="<?php echo $avatarUrl; ?>" 
                                    alt="<?php echo htmlspecialchars($user['name']); ?>" 
                                    style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid var(--border-color);"
                                >
                                <div>
                                    <strong><?php echo htmlspecialchars($user['name']); ?></strong>
                                    <br>
                                    <small style="color: var(--text-tertiary);">ID: <?php echo $user['id']; ?></small>
                                </div>
                            </div>
                        </td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <?php
                            $roleBadge = [
                                'super_admin' => 'badge-danger',
                                'admin' => 'badge-primary',
                                'editor' => 'badge-warning',
                                'user' => 'badge-secondary'
                            ][$user['role']] ?? 'badge-secondary';
                            ?>
                            <span class="status-badge <?php echo $roleBadge; ?>">
                                <?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $db = Database::getInstance()->getConnection();
                            $stmt = $db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
                            $stmt->execute([$user['id']]);
                            $orderCount = $stmt->fetchColumn();
                            echo $orderCount;
                            ?>
                            <?php if ($orderCount > 0): ?>
                            <br><a href="<?php echo SITE_URL; ?>/admin/orders.php?user=<?php echo $user['id']; ?>" style="font-size: 0.75rem; color: var(--primary-color);">
                                View orders
                            </a>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                            <?php if ($user['updated_at'] && $user['updated_at'] != $user['created_at']): ?>
                            <br><small style="color: var(--text-secondary);">Updated: <?php echo timeAgo($user['updated_at']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($user['status'] === 'active'): ?>
                            <span class="status-badge badge-success">Active</span>
                            <?php else: ?>
                            <span class="status-badge badge-danger">Blocked</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <?php if ($user['role'] !== 'super_admin' && $user['id'] != getCurrentUserId()): ?>
                                <button 
                                    onclick="confirmAction('<?php echo $user['status'] === 'active' ? 'Block' : 'Unblock'; ?> user <?php echo htmlspecialchars($user['name']); ?>?', function() { window.location.href='<?php echo SITE_URL; ?>/admin/users.php?toggle_status=<?php echo $user['id']; ?>'; })" 
                                    class="btn btn-sm <?php echo $user['status'] === 'active' ? 'btn-danger' : 'btn-success'; ?> btn-icon"
                                    title="<?php echo $user['status'] === 'active' ? 'Block User' : 'Unblock User'; ?>"
                                >
                                    <i class="fas fa-<?php echo $user['status'] === 'active' ? 'ban' : 'check'; ?>"></i>
                                </button>
                                <?php else: ?>
                                <span style="color: var(--text-tertiary); font-size: 0.75rem;">Protected</span>
                                <?php endif; ?>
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
                <a href="?page=<?php echo $i; ?><?php echo $role ? '&role=' . $role : ''; ?><?php echo $search ? '&search=' . urlencode($search) : ''; ?>" 
                   class="pagination-link <?php echo $page === $i ? 'active' : ''; ?>">
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

