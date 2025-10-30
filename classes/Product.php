<?php
/**
 * Product Class
 */

class Product {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all products with filters
     */
    public function getProducts($page = 1, $limit = 12, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = ["p.status = 'active'"];
        $params = [];
        
        // Category filter
        if (!empty($filters['category'])) {
            $where[] = "p.category_id = ?";
            $params[] = $filters['category'];
        }
        
        // Price range filter
        if (!empty($filters['min_price'])) {
            $where[] = "p.price >= ?";
            $params[] = $filters['min_price'];
        }
        
        if (!empty($filters['max_price'])) {
            $where[] = "p.price <= ?";
            $params[] = $filters['max_price'];
        }
        
        // Search filter
        if (!empty($filters['search'])) {
            $where[] = "(p.title LIKE ? OR p.description LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = implode(' AND ', $where);
        
        // Order by
        $orderBy = "p.created_at DESC";
        if (!empty($filters['sort'])) {
            switch ($filters['sort']) {
                case 'price_low':
                    $orderBy = "p.price ASC";
                    break;
                case 'price_high':
                    $orderBy = "p.price DESC";
                    break;
                case 'popular':
                    $orderBy = "p.downloads DESC";
                    break;
                case 'views':
                    $orderBy = "p.views DESC";
                    break;
            }
        }
        
        // Get total count
        $countParams = array_slice($params, 0, count($params)); // Copy params for count query
        $stmt = $this->db->prepare("
            SELECT COUNT(*) 
            FROM products p 
            LEFT JOIN categories c ON p.category_id = c.id 
            WHERE $whereClause
        ");
        $stmt->execute($countParams);
        $total = $stmt->fetchColumn();
        
        // Get products
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE $whereClause
            ORDER BY $orderBy
            LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $products = $stmt->fetchAll();
        
        return [
            'products' => $products,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ];
    }
    
    /**
     * Get featured products
     */
    public function getFeaturedProducts($limit = 8) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active' AND p.featured = 1
            ORDER BY p.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get product by ID
     */
    public function getProductById($id) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.id = ?
        ");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if ($product) {
            // Get screenshots
            $stmt = $this->db->prepare("
                SELECT * FROM product_screenshots
                WHERE product_id = ?
                ORDER BY display_order
            ");
            $stmt->execute([$id]);
            $product['screenshots'] = $stmt->fetchAll();
        }
        
        return $product;
    }
    
    /**
     * Get product by slug
     */
    public function getProductBySlug($slug) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name, c.slug as category_slug
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.slug = ? AND p.status = 'active'
        ");
        $stmt->execute([$slug]);
        $product = $stmt->fetch();
        
        if ($product) {
            // Increment views
            $this->incrementViews($product['id']);
            
            // Get screenshots
            $stmt = $this->db->prepare("
                SELECT * FROM product_screenshots
                WHERE product_id = ?
                ORDER BY display_order
            ");
            $stmt->execute([$product['id']]);
            $product['screenshots'] = $stmt->fetchAll();
        }
        
        return $product;
    }
    
    /**
     * Get related products
     */
    public function getRelatedProducts($productId, $categoryId, $limit = 4) {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name as category_name
            FROM products p
            LEFT JOIN categories c ON p.category_id = c.id
            WHERE p.status = 'active' AND p.category_id = ? AND p.id != ?
            ORDER BY RAND()
            LIMIT ?
        ");
        $stmt->execute([$categoryId, $productId, $limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Increment product views
     */
    private function incrementViews($productId) {
        $stmt = $this->db->prepare("UPDATE products SET views = views + 1 WHERE id = ?");
        $stmt->execute([$productId]);
    }
    
    /**
     * Create product (admin)
     */
    public function createProduct($data) {
        try {
            $slug = generateSlug($data['title']);
            
            // Check if slug exists
            $counter = 1;
            $originalSlug = $slug;
            while ($this->slugExists($slug)) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
            
            $stmt = $this->db->prepare("
                INSERT INTO products (
                    title, slug, description, short_description, category_id,
                    price, discount_price, file_path, file_size, demo_url,
                    status, featured
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['title'],
                $slug,
                $data['description'] ?? '',
                $data['short_description'] ?? '',
                $data['category_id'] ?? null,
                $data['price'],
                $data['discount_price'] ?? null,
                $data['file_path'] ?? null,
                $data['file_size'] ?? null,
                $data['demo_url'] ?? null,
                $data['status'] ?? 'active',
                $data['featured'] ?? 0
            ]);
            
            $productId = $this->db->lastInsertId();
            
            logActivity('product_created', 'product', $productId);
            
            return ['success' => true, 'message' => 'Product created successfully', 'id' => $productId];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create product: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update product (admin)
     */
    public function updateProduct($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE products SET
                    title = ?, description = ?, short_description = ?,
                    category_id = ?, price = ?, discount_price = ?,
                    demo_url = ?, status = ?, featured = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['title'],
                $data['description'] ?? '',
                $data['short_description'] ?? '',
                $data['category_id'] ?? null,
                $data['price'],
                $data['discount_price'] ?? null,
                $data['demo_url'] ?? null,
                $data['status'] ?? 'active',
                $data['featured'] ?? 0,
                $id
            ]);
            
            logActivity('product_updated', 'product', $id);
            
            return ['success' => true, 'message' => 'Product updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update product'];
        }
    }
    
    /**
     * Delete product (admin)
     */
    public function deleteProduct($id) {
        try {
            $product = $this->getProductById($id);
            
            // Delete product file
            if ($product['file_path'] && file_exists(PRODUCTS_DIR . '/' . $product['file_path'])) {
                unlink(PRODUCTS_DIR . '/' . $product['file_path']);
            }
            
            // Delete screenshots
            foreach ($product['screenshots'] as $screenshot) {
                if (file_exists(SCREENSHOTS_DIR . '/' . $screenshot['image_path'])) {
                    unlink(SCREENSHOTS_DIR . '/' . $screenshot['image_path']);
                }
            }
            
            $stmt = $this->db->prepare("DELETE FROM products WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('product_deleted', 'product', $id);
            
            return ['success' => true, 'message' => 'Product deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete product'];
        }
    }
    
    /**
     * Add product screenshot
     */
    public function addScreenshot($productId, $imagePath, $order = 0) {
        $stmt = $this->db->prepare("
            INSERT INTO product_screenshots (product_id, image_path, display_order)
            VALUES (?, ?, ?)
        ");
        return $stmt->execute([$productId, $imagePath, $order]);
    }
    
    /**
     * Check if slug exists
     */
    private function slugExists($slug, $excludeId = null) {
        $sql = "SELECT id FROM products WHERE slug = ?";
        $params = [$slug];
        
        if ($excludeId) {
            $sql .= " AND id != ?";
            $params[] = $excludeId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch() !== false;
    }
}

