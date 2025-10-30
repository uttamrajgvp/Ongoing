<?php
/**
 * FAQ Class
 */

class FAQ {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all FAQs
     */
    public function getAllFAQs($activeOnly = true) {
        $where = $activeOnly ? "WHERE status = 'active'" : "";
        
        $stmt = $this->db->prepare("
            SELECT * FROM faqs
            $where
            ORDER BY display_order ASC, created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get FAQ by ID
     */
    public function getFAQById($id) {
        $stmt = $this->db->prepare("SELECT * FROM faqs WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get FAQs by category
     */
    public function getFAQsByCategory($category) {
        $stmt = $this->db->prepare("
            SELECT * FROM faqs 
            WHERE category = ? AND status = 'active'
            ORDER BY display_order ASC
        ");
        $stmt->execute([$category]);
        return $stmt->fetchAll();
    }
    
    /**
     * Create FAQ (admin)
     */
    public function createFAQ($question, $answer, $category = 'general', $displayOrder = 0) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO faqs (question, answer, category, display_order)
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$question, $answer, $category, $displayOrder]);
            
            logActivity('faq_created', 'faq', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'FAQ created successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to create FAQ'];
        }
    }
    
    /**
     * Update FAQ (admin)
     */
    public function updateFAQ($id, $question, $answer, $category = 'general', $displayOrder = 0) {
        try {
            $stmt = $this->db->prepare("
                UPDATE faqs SET
                    question = ?,
                    answer = ?,
                    category = ?,
                    display_order = ?
                WHERE id = ?
            ");
            $stmt->execute([$question, $answer, $category, $displayOrder, $id]);
            
            logActivity('faq_updated', 'faq', $id);
            
            return ['success' => true, 'message' => 'FAQ updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update FAQ'];
        }
    }
    
    /**
     * Delete FAQ (admin)
     */
    public function deleteFAQ($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM faqs WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('faq_deleted', 'faq', $id);
            
            return ['success' => true, 'message' => 'FAQ deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete FAQ'];
        }
    }
}

