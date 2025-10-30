<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Category.php';

$pageTitle = 'Products - Admin Panel';

$productClass = new Product();
$categoryClass = new Category();

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $result = $productClass->deleteProduct($id);
    
    if ($result['success']) {
        setFlash('success', $result['message']);
    } else {
        setFlash('danger', $result['message']);
    }
    
    redirect(SITE_URL . '/admin/products.php');
}

// Get products
$page = intval($_GET['page'] ?? 1);
$search = sanitize($_GET['search'] ?? '');
$category = intval($_GET['category'] ?? 0);

$filters = [
    'search' => $search ?: null,
    'category' => $category ?: null
];

$result = $productClass->getProducts($page, 20, $filters);
$products = $result['products'];
$totalPages = $result['pages'];

// Get categories for filter
$categories = $categoryClass->getAllCategories(false);

include __DIR__ . '/includes/admin_header.php';
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h1><i class="fas fa-box"></i> Products</h1>
    <a href="<?php echo SITE_URL; ?>/admin/product_edit.php" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Product
    </a>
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
                    placeholder="Search products..."
                    value="<?php echo htmlspecialchars($search); ?>"
                >
            </div>
            
            <div class="form-group" style="margin-bottom: 0;">
                <label for="category" class="form-label">Category</label>
                <select id="category" name="category" class="form-control form-select">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $category == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div style="display: flex; gap: 0.5rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline">
                    <i class="fas fa-redo"></i> Reset
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Products List -->
<div class="card">
    <div class="card-body" style="padding: 0;">
        <?php if (empty($products)): ?>
            <div class="empty-state">
                <i class="fas fa-box"></i>
                <h3>No products found</h3>
                <p>Start by adding your first product</p>
                <a href="<?php echo SITE_URL; ?>/admin/product_edit.php" class="btn btn-primary mt-3">
                    <i class="fas fa-plus"></i> Add Product
                </a>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Downloads</th>
                            <th>Views</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                        <tr>
                            <td>
                                <div style="display: flex; align-items: center; gap: 1rem;">
                                    <?php
                                    $db = Database::getInstance()->getConnection();
                                    $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                                    $stmt->execute([$product['id']]);
                                    $screenshot = $stmt->fetch();
                                    $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/60';
                                    ?>
                                    <img 
                                        src="<?php echo $imagePath; ?>" 
                                        alt="" 
                                        style="width: 60px; height: 40px; object-fit: cover; border-radius: 0.25rem;"
                                    >
                                    <div>
                                        <strong><?php echo htmlspecialchars($product['title']); ?></strong>
                                        <?php if ($product['featured']): ?>
                                            <span class="status-badge" style="background-color: rgba(236, 72, 153, 0.1); color: var(--secondary-color); margin-left: 0.5rem;">
                                                Featured
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td><?php echo htmlspecialchars($product['category_name'] ?? 'N/A'); ?></td>
                            <td>
                                <strong><?php echo formatPrice($product['discount_price'] ?? $product['price']); ?></strong>
                                <?php if ($product['discount_price']): ?>
                                    <div style="font-size: 0.75rem; color: var(--text-tertiary); text-decoration: line-through;">
                                        <?php echo formatPrice($product['price']); ?>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><span class="status-badge <?php echo $product['status']; ?>"><?php echo ucfirst($product['status']); ?></span></td>
                            <td><?php echo number_format($product['downloads']); ?></td>
                            <td><?php echo number_format($product['views']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($product['created_at'])); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>" class="btn btn-sm btn-outline btn-icon" title="View" target="_blank">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo SITE_URL; ?>/admin/product_edit.php?id=<?php echo $product['id']; ?>" class="btn btn-sm btn-primary btn-icon" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button 
                                        onclick="confirmDelete('Are you sure you want to delete this product?', '<?php echo SITE_URL; ?>/admin/products.php?delete=<?php echo $product['id']; ?>')" 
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
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div style="padding: 1.5rem; border-top: 1px solid var(--border-color);">
                <div class="flex justify-center" style="gap: 0.5rem;">
                    <?php
                    $queryParams = $_GET;
                    unset($queryParams['page']);
                    $queryString = http_build_query($queryParams);
                    $queryString = $queryString ? '&' . $queryString : '';
                    
                    if ($page > 1): ?>
                        <a href="?page=<?php echo $page - 1 . $queryString; ?>" class="btn btn-outline">
                            <i class="fas fa-chevron-left"></i> Previous
                        </a>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <a 
                            href="?page=<?php echo $i . $queryString; ?>" 
                            class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-outline'; ?>"
                        >
                            <?php echo $i; ?>
                        </a>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <a href="?page=<?php echo $page + 1 . $queryString; ?>" class="btn btn-outline">
                            Next <i class="fas fa-chevron-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

