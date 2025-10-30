<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/classes/Product.php';
require_once __DIR__ . '/classes/Category.php';

$pageTitle = 'Products - ' . getSetting('site_name', 'DigitalPro');

$productClass = new Product();
$categoryClass = new Category();

// Get filters from URL
$page = intval($_GET['page'] ?? 1);
$categoryId = intval($_GET['category'] ?? 0);
$search = sanitize($_GET['search'] ?? '');
$sort = sanitize($_GET['sort'] ?? '');
$minPrice = floatval($_GET['min_price'] ?? 0);
$maxPrice = floatval($_GET['max_price'] ?? 0);

// Build filters array
$filters = [
    'category' => $categoryId ?: null,
    'search' => $search ?: null,
    'sort' => $sort ?: null,
    'min_price' => $minPrice ?: null,
    'max_price' => $maxPrice ?: null
];

// Get products
$result = $productClass->getProducts($page, 12, $filters);
$products = $result['products'];
$totalPages = $result['pages'];

// Get categories for filter
$categories = $categoryClass->getAllCategories();

include __DIR__ . '/includes/header.php';
?>

<div class="container mt-4 mb-4">
    <h1 class="text-center mb-4">
        <?php 
        if ($categoryId) {
            $category = $categoryClass->getCategoryById($categoryId);
            echo htmlspecialchars($category['name'] ?? 'Products');
        } elseif ($search) {
            echo 'Search Results for "' . htmlspecialchars($search) . '"';
        } else {
            echo 'All Products';
        }
        ?>
    </h1>
    
    <!-- Filters -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="" class="flex" style="gap: 1rem; flex-wrap: wrap; align-items: end;">
                <!-- Search -->
                <div class="form-group" style="flex: 1; min-width: 200px; margin-bottom: 0;">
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
                
                <!-- Category Filter -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="category" class="form-label">Category</label>
                    <select id="category" name="category" class="form-control form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?php echo $cat['id']; ?>" <?php echo $categoryId == $cat['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($cat['name']); ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <!-- Sort -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="sort" class="form-label">Sort By</label>
                    <select id="sort" name="sort" class="form-control form-select">
                        <option value="">Latest</option>
                        <option value="price_low" <?php echo $sort == 'price_low' ? 'selected' : ''; ?>>Price: Low to High</option>
                        <option value="price_high" <?php echo $sort == 'price_high' ? 'selected' : ''; ?>>Price: High to Low</option>
                        <option value="popular" <?php echo $sort == 'popular' ? 'selected' : ''; ?>>Most Popular</option>
                        <option value="views" <?php echo $sort == 'views' ? 'selected' : ''; ?>>Most Viewed</option>
                    </select>
                </div>
                
                <!-- Price Range -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="min_price" class="form-label">Min Price</label>
                    <input 
                        type="number" 
                        id="min_price" 
                        name="min_price" 
                        class="form-control" 
                        placeholder="0"
                        value="<?php echo $minPrice ?: ''; ?>"
                        step="0.01"
                        min="0"
                    >
                </div>
                
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="max_price" class="form-label">Max Price</label>
                    <input 
                        type="number" 
                        id="max_price" 
                        name="max_price" 
                        class="form-control" 
                        placeholder="1000"
                        value="<?php echo $maxPrice ?: ''; ?>"
                        step="0.01"
                        min="0"
                    >
                </div>
                
                <!-- Buttons -->
                <div style="display: flex; gap: 0.5rem;">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filter
                    </button>
                    <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-outline">
                        <i class="fas fa-redo"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Products Count -->
    <div class="mb-3" style="color: var(--text-secondary);">
        Found <?php echo number_format($result['total']); ?> product(s)
    </div>
    
    <!-- Products Grid -->
    <?php if (empty($products)): ?>
        <div class="text-center" style="padding: 3rem; color: var(--text-secondary);">
            <i class="fas fa-search" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <h3>No products found</h3>
            <p>Try adjusting your filters or search terms</p>
            <a href="<?php echo SITE_URL; ?>/products.php" class="btn btn-primary">View All Products</a>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $product): ?>
            <div class="product-card" onclick="window.location.href='<?php echo SITE_URL; ?>/product.php?slug=<?php echo $product['slug']; ?>'">
                <div style="position: relative;">
                    <?php
                    // Get first screenshot or placeholder
                    $db = Database::getInstance()->getConnection();
                    $stmt = $db->prepare("SELECT image_path FROM product_screenshots WHERE product_id = ? ORDER BY display_order LIMIT 1");
                    $stmt->execute([$product['id']]);
                    $screenshot = $stmt->fetch();
                    $imagePath = $screenshot ? SITE_URL . '/uploads/screenshots/' . $screenshot['image_path'] : 'https://via.placeholder.com/400x200?text=' . urlencode($product['title']);
                    ?>
                    <img src="<?php echo $imagePath; ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">
                    
                    <?php if ($product['discount_price']): ?>
                    <div class="product-badge">
                        <?php 
                        $discount = (($product['price'] - $product['discount_price']) / $product['price']) * 100;
                        echo round($discount) . '% OFF';
                        ?>
                    </div>
                    <?php endif; ?>
                </div>
                
                <div class="product-info">
                    <?php if ($product['category_name']): ?>
                    <div class="product-category">
                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($product['category_name']); ?>
                    </div>
                    <?php endif; ?>
                    
                    <h3 class="product-title"><?php echo htmlspecialchars($product['title']); ?></h3>
                    
                    <?php if ($product['short_description']): ?>
                    <p class="product-description"><?php echo htmlspecialchars($product['short_description']); ?></p>
                    <?php endif; ?>
                    
                    <div class="product-price">
                        <span class="price-current">
                            <?php echo formatPrice($product['discount_price'] ?? $product['price']); ?>
                        </span>
                        <?php if ($product['discount_price']): ?>
                        <span class="price-old">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <?php endif; ?>
                    </div>
                    
                    <div style="display: flex; gap: 0.5rem; align-items: center; font-size: 0.875rem; color: var(--text-secondary);">
                        <span><i class="fas fa-download"></i> <?php echo number_format($product['downloads']); ?></span>
                        <span><i class="fas fa-eye"></i> <?php echo number_format($product['views']); ?></span>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex justify-center mt-4" style="gap: 0.5rem;">
            <?php
            // Build query string without page parameter
            $queryParams = $_GET;
            unset($queryParams['page']);
            $queryString = http_build_query($queryParams);
            $queryString = $queryString ? '&' . $queryString : '';
            
            // Previous button
            if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1 . $queryString; ?>" class="btn btn-outline">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            
            <!-- Page numbers -->
            <?php
            $startPage = max(1, $page - 2);
            $endPage = min($totalPages, $page + 2);
            
            for ($i = $startPage; $i <= $endPage; $i++): ?>
                <a 
                    href="?page=<?php echo $i . $queryString; ?>" 
                    class="btn <?php echo $i == $page ? 'btn-primary' : 'btn-outline'; ?>"
                >
                    <?php echo $i; ?>
                </a>
            <?php endfor; ?>
            
            <!-- Next button -->
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1 . $queryString; ?>" class="btn btn-outline">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

