<?php
/**
 * Coupon Class
 */

class Coupon {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Get all coupons (admin)
     */
    public function getAllCoupons($activeOnly = false) {
        $where = $activeOnly ? "WHERE status = 'active'" : "";
        
        $stmt = $this->db->prepare("
            SELECT * FROM coupons
            $where
            ORDER BY created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }
    
    /**
     * Get coupon by ID
     */
    public function getCouponById($id) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    
    /**
     * Get coupon by code
     */
    public function getCouponByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM coupons WHERE code = ?");
        $stmt->execute([strtoupper($code)]);
        return $stmt->fetch();
    }
    
    /**
     * Create coupon (admin)
     */
    public function createCoupon($data) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO coupons (
                    code, discount_type, discount_value, min_purchase,
                    max_discount, usage_limit, expires_at, status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            
            $stmt->execute([
                strtoupper($data['code']),
                $data['discount_type'],
                $data['discount_value'],
                $data['min_purchase'] ?? 0,
                $data['max_discount'] ?? null,
                $data['usage_limit'] ?? null,
                $data['expires_at'] ?? null,
                $data['status'] ?? 'active'
            ]);
            
            logActivity('coupon_created', 'coupon', $this->db->lastInsertId());
            
            return ['success' => true, 'message' => 'Coupon created successfully'];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                return ['success' => false, 'message' => 'Coupon code already exists'];
            }
            return ['success' => false, 'message' => 'Failed to create coupon'];
        }
    }
    
    /**
     * Update coupon (admin)
     */
    public function updateCoupon($id, $data) {
        try {
            $stmt = $this->db->prepare("
                UPDATE coupons SET
                    discount_type = ?,
                    discount_value = ?,
                    min_purchase = ?,
                    max_discount = ?,
                    usage_limit = ?,
                    expires_at = ?,
                    status = ?
                WHERE id = ?
            ");
            
            $stmt->execute([
                $data['discount_type'],
                $data['discount_value'],
                $data['min_purchase'] ?? 0,
                $data['max_discount'] ?? null,
                $data['usage_limit'] ?? null,
                $data['expires_at'] ?? null,
                $data['status'] ?? 'active',
                $id
            ]);
            
            logActivity('coupon_updated', 'coupon', $id);
            
            return ['success' => true, 'message' => 'Coupon updated successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update coupon'];
        }
    }
    
    /**
     * Delete coupon (admin)
     */
    public function deleteCoupon($id) {
        try {
            $stmt = $this->db->prepare("DELETE FROM coupons WHERE id = ?");
            $stmt->execute([$id]);
            
            logActivity('coupon_deleted', 'coupon', $id);
            
            return ['success' => true, 'message' => 'Coupon deleted successfully'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to delete coupon'];
        }
    }
    
    /**
     * Validate coupon
     */
    public function validateCoupon($code, $subtotal) {
        $coupon = $this->getCouponByCode($code);
        
        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code'];
        }
        
        if ($coupon['status'] !== 'active') {
            return ['success' => false, 'message' => 'Coupon is not active'];
        }
        
        if ($coupon['expires_at'] && strtotime($coupon['expires_at']) < time()) {
            return ['success' => false, 'message' => 'Coupon has expired'];
        }
        
        if ($coupon['usage_limit'] && $coupon['used_count'] >= $coupon['usage_limit']) {
            return ['success' => false, 'message' => 'Coupon usage limit reached'];
        }
        
        if ($subtotal < $coupon['min_purchase']) {
            return ['success' => false, 'message' => 'Minimum purchase amount not met'];
        }
        
        $discount = calculateDiscount($subtotal, $coupon['discount_value'], $coupon['discount_type']);
        
        if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
            $discount = $coupon['max_discount'];
        }
        
        return [
            'success' => true,
            'coupon' => $coupon,
            'discount' => $discount
        ];
    }
}

