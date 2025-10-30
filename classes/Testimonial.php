<?php
/**
 * Testimonial Class
 */

class Testimonial {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all testimonials (admin)
     */
    public function getAllTestimonials($status = null) {
        $where = $status ? "WHERE t.status = ?" : "";
        
        $stmt = $this->db->prepare("
            SELECT t.*, u.name as user_name
            FROM testimonials t
            LEFT JOIN users u ON t.user_id = u.id
            $where
            ORDER BY t.created_at DESC
        ");
        
        if ($status) {
            $stmt->execute([$status]);
        } else {
            $stmt->execute();
        }
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get approved testimonials (public)
     */
    public function getApprovedTestimonials($limit = 10) {
        $stmt = $this->db->prepare("
            SELECT t.*, u.name as user_name
            FROM testimonials t
            LEFT JOIN users u ON t.user_id = u.id
            WHERE t.status = 'approved'
            ORDER BY t.created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get testimonial by ID
     */
    public function getTestimonialById($id) {
        $stmt = $this->db->prepare("SELECT * FROM testimonials WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Create testimonial
     */
    public function createTestimonial($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO testimonials (user_id, name, email, rating, message, avatar, status)
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                $data['user_id'] ?? null,
                $data['name'],
                $data['email'] ?? null,
                $data['rating'] ?? 5,
                $data['message'],
                $data['avatar'] ?? null,
                $data['status'] ?? 'pending'
            ]);
            
            logActivity('testimonial_created', 'testimonial', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'Testimonial submitted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to submit testimonial'];
        }
    }
    
    /**
     * Update testimonial status (admin)
     */
    public function updateStatus($id, $status) {
        try {
            $stmt = $this->db->prepare("UPDATE testimonials SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            
            logActivity('testimonial_' . $status, 'testimonial', $id);
            
            return ['success' => true, 'message' => 'Testimonial ' . $status . ' successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update testimonial'];
        }
    }
    
    /**
     * Delete testimonial (admin)
     */
    public function deleteTestimonial($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM testimonials WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('testimonial_deleted', 'testimonial', $id);
            
            return ['success' => true, 'message' => 'Testimonial deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete testimonial'];
        }
    }
}

