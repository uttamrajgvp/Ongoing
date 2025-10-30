<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Product.php';
require_once __DIR__ . '/../classes/Category.php';

$productClass = new Product();
$categoryClass = new Category();

// Check if editing existing product
$productId = intval($_GET['id'] ?? 0);
$isEdit = $productId > 0;

if ($isEdit) {
    $product = $productClass->getProductById($productId);
    if (!$product) {
        setFlash('danger', 'Product not found');
        redirect(SITE_URL . '/admin/products.php');
    }
    $pageTitle = 'Edit Product - Admin Panel';
} else {
    $product = null;
    $pageTitle = 'Add New Product - Admin Panel';
}

// Get categories
$categories = $categoryClass->getAllCategories(false);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCSRFToken($_POST['csrf_token'] ?? '')) {
        setFlash('danger', 'Invalid security token');
    } else {
        $data = [
            'title' => sanitize($_POST['title'] ?? ''),
            'description' => $_POST['description'] ?? '',
            'short_description' => sanitize($_POST['short_description'] ?? ''),
            'category_id' => intval($_POST['category_id'] ?? 0) ?: null,
            'price' => floatval($_POST['price'] ?? 0),
            'discount_price' => !empty($_POST['discount_price']) ? floatval($_POST['discount_price']) : null,
            'demo_url' => sanitize($_POST['demo_url'] ?? ''),
            'status' => sanitize($_POST['status'] ?? 'active'),
            'featured' => isset($_POST['featured']) ? 1 : 0
        ];
        
        // Validate required fields
        if (empty($data['title'])) {
            setFlash('danger', 'Product title is required');
        } elseif ($data['price'] <= 0) {
            setFlash('danger', 'Valid price is required');
        } else {
            // Handle file upload for new products
            if (!$isEdit && isset($_FILES['product_file']) && $_FILES['product_file']['error'] === UPLOAD_ERR_OK) {
                $result = uploadFile($_FILES['product_file'], PRODUCTS_DIR);
                if ($result['success']) {
                    $data['file_path'] = $result['filename'];
                    $data['file_size'] = $_FILES['product_file']['size'];
                } else {
                    setFlash('danger', 'Failed to upload product file: ' . $result['message']);
                    $data = null;
                }
            }
            
            if ($data) {
                if ($isEdit) {
                    $result = $productClass->updateProduct($productId, $data);
                } else {
                    $result = $productClass->createProduct($data);
                    $productId = $result['id'] ?? 0;
                }
                
                if ($result['success']) {
                    // Handle screenshot uploads
                    if (isset($_FILES['screenshots']) && is_array($_FILES['screenshots']['name'])) {
                        $screenshotCount = count($_FILES['screenshots']['name']);
                        for ($i = 0; $i < $screenshotCount; $i++) {
                            if ($_FILES['screenshots']['error'][$i] === UPLOAD_ERR_OK) {
                                $screenshot = [
                                    'name' => $_FILES['screenshots']['name'][$i],
                                    'type' => $_FILES['screenshots']['type'][$i],
                                    'tmp_name' => $_FILES['screenshots']['tmp_name'][$i],
                                    'error' => $_FILES['screenshots']['error'][$i],
                                    'size' => $_FILES['screenshots']['size'][$i]
                                ];
                                
                                $uploadResult = uploadFile($screenshot, SCREENSHOTS_DIR, ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);
                                if ($uploadResult['success']) {
                                    $productClass->addScreenshot($productId, $uploadResult['filename'], $i);
                                }
                            }
                        }
                    }
                    
                    setFlash('success', $result['message']);
                    redirect(SITE_URL . '/admin/products.php');
                } else {
                    setFlash('danger', $result['message']);
                }
            }
        }
    }
}

include __DIR__ . '/includes/admin_header.php';
?>

<div style="margin-bottom: 2rem;">
    <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<div class="card">
    <div class="card-header">
        <h2 style="margin: 0;">
            <i class="fas fa-<?php echo $isEdit ? 'edit' : 'plus'; ?>"></i>
            <?php echo $isEdit ? 'Edit Product' : 'Add New Product'; ?>
        </h2>
    </div>
    
    <div class="card-body">
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
            
            <div class="grid grid-cols-2" style="gap: 2rem;">
                <!-- Left Column -->
                <div>
                    <!-- Title -->
                    <div class="form-group">
                        <label for="title" class="form-label required">Product Title</label>
                        <input 
                            type="text" 
                            id="title" 
                            name="title" 
                            class="form-control" 
                            required
                            value="<?php echo htmlspecialchars($product['title'] ?? ''); ?>"
                            placeholder="Enter product title"
                        >
                    </div>
                    
                    <!-- Short Description -->
                    <div class="form-group">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea 
                            id="short_description" 
                            name="short_description" 
                            class="form-control" 
                            rows="3"
                            placeholder="Brief description for product cards"
                        ><?php echo htmlspecialchars($product['short_description'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Description -->
                    <div class="form-group">
                        <label for="description" class="form-label">Full Description</label>
                        <textarea 
                            id="description" 
                            name="description" 
                            class="form-control" 
                            rows="8"
                            placeholder="Detailed product description"
                        ><?php echo htmlspecialchars($product['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <!-- Category -->
                    <div class="form-group">
                        <label for="category_id" class="form-label">Category</label>
                        <select id="category_id" name="category_id" class="form-control form-select">
                            <option value="">No Category</option>
                            <?php foreach ($categories as $category): ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo ($product['category_id'] ?? 0) == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($category['name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <!-- Demo URL -->
                    <div class="form-group">
                        <label for="demo_url" class="form-label">Demo URL</label>
                        <input 
                            type="url" 
                            id="demo_url" 
                            name="demo_url" 
                            class="form-control" 
                            value="<?php echo htmlspecialchars($product['demo_url'] ?? ''); ?>"
                            placeholder="https://example.com/demo"
                        >
                    </div>
                </div>
                
                <!-- Right Column -->
                <div>
                    <!-- Price -->
                    <div class="grid grid-cols-2" style="gap: 1rem;">
                        <div class="form-group">
                            <label for="price" class="form-label required">Regular Price ($)</label>
                            <input 
                                type="number" 
                                id="price" 
                                name="price" 
                                class="form-control" 
                                step="0.01"
                                min="0"
                                required
                                value="<?php echo $product['price'] ?? ''; ?>"
                                placeholder="0.00"
                            >
                        </div>
                        
                        <div class="form-group">
                            <label for="discount_price" class="form-label">Sale Price ($)</label>
                            <input 
                                type="number" 
                                id="discount_price" 
                                name="discount_price" 
                                class="form-control" 
                                step="0.01"
                                min="0"
                                value="<?php echo $product['discount_price'] ?? ''; ?>"
                                placeholder="0.00"
                            >
                        </div>
                    </div>
                    
                    <!-- Status -->
                    <div class="form-group">
                        <label for="status" class="form-label">Status</label>
                        <select id="status" name="status" class="form-control form-select">
                            <option value="active" <?php echo ($product['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                            <option value="draft" <?php echo ($product['status'] ?? '') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                            <option value="archived" <?php echo ($product['status'] ?? '') === 'archived' ? 'selected' : ''; ?>>Archived</option>
                        </select>
                    </div>
                    
                    <!-- Featured -->
                    <div class="form-group">
                        <div class="form-check">
                            <input 
                                type="checkbox" 
                                id="featured" 
                                name="featured" 
                                class="form-check-input"
                                <?php echo ($product['featured'] ?? 0) ? 'checked' : ''; ?>
                            >
                            <label for="featured" class="form-check-label">
                                <strong>Featured Product</strong>
                                <br>
                                <small style="color: var(--text-secondary);">Display this product on the homepage</small>
                            </label>
                        </div>
                    </div>
                    
                    <?php if (!$isEdit): ?>
                    <!-- Product File -->
                    <div class="form-group">
                        <label for="product_file" class="form-label required">Product File</label>
                        <input 
                            type="file" 
                            id="product_file" 
                            name="product_file" 
                            class="form-control"
                            <?php echo !$isEdit ? 'required' : ''; ?>
                        >
                        <small style="color: var(--text-secondary);">Upload the digital product file (ZIP, PDF, etc.)</small>
                    </div>
                    <?php else: ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Current file:</strong> <?php echo htmlspecialchars($product['file_path'] ?? 'No file'); ?>
                        <br>
                        <small>File uploads can only be set during product creation</small>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Screenshots -->
                    <div class="form-group">
                        <label for="screenshots" class="form-label">Product Screenshots</label>
                        <input 
                            type="file" 
                            id="screenshots" 
                            name="screenshots[]" 
                            class="form-control"
                            multiple
                            accept="image/*"
                        >
                        <small style="color: var(--text-secondary);">Upload multiple images (JPG, PNG, GIF)</small>
                    </div>
                    
                    <?php if ($isEdit && !empty($product['screenshots'])): ?>
                    <div class="form-group">
                        <label class="form-label">Current Screenshots</label>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(100px, 1fr)); gap: 0.5rem;">
                            <?php foreach ($product['screenshots'] as $screenshot): ?>
                            <div style="position: relative;">
                                <img 
                                    src="<?php echo SITE_URL; ?>/uploads/screenshots/<?php echo $screenshot['image_path']; ?>" 
                                    alt="Screenshot"
                                    style="width: 100%; height: 100px; object-fit: cover; border-radius: 0.5rem; border: 2px solid var(--border-color);"
                                >
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Submit Buttons -->
            <div style="display: flex; gap: 1rem; justify-content: flex-end; margin-top: 2rem; padding-top: 2rem; border-top: 1px solid var(--border-color);">
                <a href="<?php echo SITE_URL; ?>/admin/products.php" class="btn btn-outline">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> <?php echo $isEdit ? 'Update Product' : 'Create Product'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include __DIR__ . '/includes/admin_footer.php'; ?>

