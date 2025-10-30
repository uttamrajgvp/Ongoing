<?php
/**
 * Cart Class
 */

class Cart {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Add item to cart
     */
    public function addItem($userId, $productId) {
        // Check if product exists and is active
        $stmt = $this->db->prepare("SELECT * FROM products WHERE id = ? AND status = 'active'");
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found'];
        }
        
        // Check if already in cart
        $stmt = $this->db->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$userId, $productId]);
        
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'Product already in cart'];
        }
        
        // Add to cart
        try {
            $stmt = $this->db->prepare("
                INSERT INTO cart (user_id, product_id, quantity)
                VALUES (?, ?, 1)
            ");
            $stmt->execute([$userId, $productId]);
            
            logActivity('cart_item_added', 'product', $productId);
            
            return ['success' => true, 'message' => 'Product added to cart'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to add to cart'];
        }
    }
    
    /**
     * Remove item from cart
     */
    public function removeItem($userId, $productId) {
        try {
            $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
            $stmt->execute([$userId, $productId]);
            
            logActivity('cart_item_removed', 'product', $productId);
            
            return ['success' => true, 'message' => 'Item removed from cart'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to remove item'];
        }
    }
    
    /**
     * Get cart items
     */
    public function getCartItems($userId) {
        $stmt = $this->db->prepare("
            SELECT c.*, p.title, p.slug, p.price, p.discount_price,
                   COALESCE(p.discount_price, p.price) as final_price
            FROM cart c
            JOIN products p ON c.product_id = p.id
            WHERE c.user_id = ? AND p.status = 'active'
            ORDER BY c.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    
    /**
     * Get cart totals
     */
    public function getCartTotals($userId) {
        $items = $this->getCartItems($userId);
        
        $subtotal = 0;
        foreach ($items as $item) {
            $subtotal += $item['final_price'] * $item['quantity'];
        }
        
        return [
            'subtotal' => $subtotal,
            'items' => $items,
            'count' => count($items)
        ];
    }
    
    /**
     * Clear cart
     */
    public function clearCart($userId) {
        $stmt = $this->db->prepare("DELETE FROM cart WHERE user_id = ?");
        return $stmt->execute([$userId]);
    }
    
    /**
     * Apply coupon
     */
    public function applyCoupon($code, $subtotal) {
        $stmt = $this->db->prepare("
            SELECT * FROM coupons
            WHERE code = ? AND status = 'active'
            AND (expires_at IS NULL OR expires_at > NOW())
            AND (usage_limit IS NULL OR used_count < usage_limit)
            AND ? >= min_purchase
        ");
        $stmt->execute([$code, $subtotal]);
        $coupon = $stmt->fetch();
        
        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid or expired coupon'];
        }
        
        $discount = calculateDiscount($subtotal, $coupon['discount_value'], $coupon['discount_type']);
        
        // Apply max discount limit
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

