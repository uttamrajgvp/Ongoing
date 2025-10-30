<?php
/**
 * Category Class
 */

class Category {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all categories
     */
    public function getAllCategories($activeOnly = true) {
        $where = $activeOnly ? "WHERE status = 'active'" : "";
        
        $stmt = $this->db->prepare("
            SELECT * FROM categories
            $where
            ORDER BY name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get category by ID
     */
    public function getCategoryById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get category by slug
     */
    public function getCategoryBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        return $stmt->fetch();
    }
    
    /**
     * Create category (admin)
     */
    public function createCategory($name, $description = '', $icon = '') {
        try {
            $slug = generateSlug($name);
            
            $stmt = $this->db->prepare("
                INSERT INTO categories (name, slug, description, icon)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$name, $slug, $description, $icon]);
            
            logActivity('category_created', 'category', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'Category created successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create category'];
        }
    }
    
    /**
     * Update category (admin)
     */
    public function updateCategory($id, $name, $description = '', $icon = '', $status = 'active') {
        try {
            $stmt = $this->db->prepare("
                UPDATE categories SET name = ?, description = ?, icon = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$name, $description, $icon, $status, $id]);
            
            logActivity('category_updated', 'category', $id);
            
            return ['success' => true, 'message' => 'Category updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update category'];
        }
    }
    
    /**
     * Delete category (admin)
     */
    public function deleteCategory($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('category_deleted', 'category', $id);
            
            return ['success' => true, 'message' => 'Category deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete category'];
        }
    }
}

