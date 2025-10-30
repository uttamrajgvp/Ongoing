<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Category.php';

$pageTitle = 'Categories - Admin Panel';
$categoryClass = new Category();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $categoryClass->deleteCategory($id);
    
    if ($result['success']) {
        setFlash('success', $result['message']);
    } else {
        setFlash('danger', $result['message']);
    }
    
    redirect(SITE_URL . '/admin/categories.php');
}

// Handle create/update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token');
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $icon = sanitize($_POST['icon'] ?? '');
        $status = sanitize($_POST['status'] ?? 'active');
        
        if (empty($name)) {
            setFlash('danger', 'Category name is required');
        } else {
            if (isset($_POST['id']) && $_POST['id'] > 0) {
                $result = $categoryClass->updateCategory(intval($_POST['id']), $name, $description, $icon, $status);
            } else {
                $result = $categoryClass->createCategory($name, $description, $icon);
            }
            
            if ($result['success']) {
                setFlash('success', $result['message']);
                redirect(SITE_URL . '/admin/categories.php');
            } else {
                setFlash('danger', $result['message']);
            }
        }
    }
}

// Get category for editing
$editCategory = null;
if (isset($_GET['edit'])) {
    $editCategory = $categoryClass->getCategoryById(intval($_GET['edit']));
}

// Get all categories
$categories = $categoryClass->getAllCategories(false);

include __DIR__ . '/includes/admin_header.php';
?>

<h1><i class="fas fa-tags"></i> Categories</h1>

<div class="grid grid-cols-3" style="gap: 2rem; margin-top: 2rem;">
    <!-- Category Form -->
    <div style="grid-column: span 1;">
        <div class="card">
            <div class="card-header">
                <h3 style="margin: 0;">
                    <i class="fas fa-<?php echo $editCategory ? 'edit' : 'plus'; ?>"></i>
                    <?php echo $editCategory ? 'Edit Category' : 'Add New Category'; ?>
                </h3>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                    <?php if ($editCategory): ?>
                    <input type="hidden" name="id" value="<?php echo $editCategory['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name" class="form-label required">Category Name</label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            class="form-control" 
                            required
                            value="<?php echo htmlspecialchars($editCategory['name'] ?? ''); ?>"
                            placeholder="e.g., WordPress Themes"
                        >
                    </div>
                    
                    <div class="form-group">
                        <label for="description" class="form-label">Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-control" 
                            rows="3"
                            placeholder="Optional description"
                        ><?php echo htmlspecialchars($editCategory['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="icon" class="form-label">Icon Class</label>
                        <input 
                            type="text" 
                            id="icon" 
                            name="icon" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars($editCategory['icon'] ?? ''); ?>"
                            placeholder="e.g., fas fa-wordpress"
                        >
                        <small style="color: var(--text-secondary);">Font Awesome icon class</small>
                    </div>
                    
                    <?php if ($editCategory): ?>
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-control form-select">
                            <option value="active" <?php echo ($editCategory['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($editCategory['status'] ?? '') === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                    <?php endif; ?>
                    
                    <div style="display: flex; gap: 0.5rem;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="fas fa-save"></i> <?php echo $editCategory ? 'Update' : 'Create'; ?>
                        </button>
                        <?php if ($editCategory): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/categories.php" class="btn btn-outline">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Categories List -->
    <div style="grid-column: span 2;">
        <div class="card">
            <div class="card-body" style="padding: 0;">
                <?php if (empty($categories)): ?>
                    <div class="empty-state">
                        <i class="fas fa-tags"></i>
                        <h3>No categories yet</h3>
                        <p>Create your first category to organize products</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Icon</th>
                                <th>Status</th>
                                <th>Products</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($category['name']); ?></strong>
                                    <?php if ($category['description']): ?>
                                    <br><small style="color: var(--text-secondary);"><?php echo htmlspecialchars($category['description']); ?></small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($category['icon']): ?>
                                    <i class="<?php echo htmlspecialchars($category['icon']); ?>" style="font-size: 1.5rem; color: var(--primary-color);"></i>
                                    <?php else: ?>
                                    <span style="color: var(--text-tertiary);">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($category['status'] === 'active'): ?>
                                    <span class="badge badge-success">Active</span>
                                    <?php else: ?>
                                    <span class="badge badge-secondary">Inactive</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php
                                    $db = Database::getInstance()->getConnection();
                                    $stmt = $db->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                                    $stmt->execute([$category['id']]);
                                    $count = $stmt->fetchColumn();
                                    echo $count;
                                    ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?php echo SITE_URL; ?>/admin/categories.php?edit=<?php echo $category['id']; ?>" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button 
                                            onclick="confirmDelete('Are you sure you want to delete this category?', '<?php echo SITE_URL; ?>/admin/categories.php?delete=<?php echo $category['id']; ?>')" 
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

