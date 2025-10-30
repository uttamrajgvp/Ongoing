<?php
/**
 * Order Class
 */

class Order {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance()->getConnection();
    }
    
    /**
     * Create order
     */
    public function createOrder($userId, $items, $couponId = null, $paymentMethod = 'stripe') {
        try {
            $this->db->beginTransaction();
            
            // Calculate totals
            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += $item['final_price'] * $item['quantity'];
            }
            
            $discount = 0;
            if ($couponId) {
                $stmt = $this->db->prepare("SELECT * FROM coupons WHERE id = ?");
                $stmt->execute([$couponId]);
                $coupon = $stmt->fetch();
                
                if ($coupon) {
                    $discount = calculateDiscount($subtotal, $coupon['discount_value'], $coupon['discount_type']);
                    if ($coupon['max_discount'] && $discount > $coupon['max_discount']) {
                        $discount = $coupon['max_discount'];
                    }
                }
            }
            
            $taxPercentage = getSetting('tax_percentage', 0);
            $tax = (($subtotal - $discount) * $taxPercentage) / 100;
            $total = $subtotal - $discount + $tax;
            
            // Generate order number
            $orderNumber = generateOrderNumber();
            
            // Create order
            $stmt = $this->db->prepare("
                INSERT INTO orders (
                    order_number, user_id, subtotal, discount, tax, total,
                    coupon_id, payment_method, payment_status, order_status
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'processing')
            ");
            
            $stmt->execute([
                $orderNumber,
                $userId,
                $subtotal,
                $discount,
                $tax,
                $total,
                $couponId,
                $paymentMethod
            ]);
            
            $orderId = $this->db->lastInsertId();
            
            // Create order items
            foreach ($items as $item) {
                $downloadToken = generateToken();
                $downloadExpiry = null;
                
                $expiryDays = getSetting('download_expiry_days', 0);
                if ($expiryDays > 0) {
                    $downloadExpiry = date('Y-m-d H:i:s', strtotime("+$expiryDays days"));
                }
                
                $stmt = $this->db->prepare("
                    INSERT INTO order_items (
                        order_id, product_id, product_title, price,
                        quantity, download_token, download_expires_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                
                $stmt->execute([
                    $orderId,
                    $item['product_id'],
                    $item['title'],
                    $item['final_price'],
                    $item['quantity'],
                    $downloadToken,
                    $downloadExpiry
                ]);
            }
            
            // Update coupon usage
            if ($couponId) {
                $stmt = $this->db->prepare("UPDATE coupons SET used_count = used_count + 1 WHERE id = ?");
                $stmt->execute([$couponId]);
            }
            
            $this->db->commit();
            
            logActivity('order_created', 'order', $orderId);
            
            return [
                'success' => true,
                'order_id' => $orderId,
                'order_number' => $orderNumber,
                'total' => $total
            ];
            
        } catch (PDOException $e) {
            $this->db->rollBack();
            return ['success' => false, 'message' => 'Failed to create order: ' . $e->getMessage()];
        }
    }
    
    /**
     * Update order payment status
     */
    public function updatePaymentStatus($orderId, $status, $transactionId = null, $gateway = null) {
        try {
            $stmt = $this->db->prepare("
                UPDATE orders SET
                    payment_status = ?,
                    transaction_id = ?,
                    payment_gateway = ?,
                    order_status = CASE WHEN ? = 'completed' THEN 'completed' ELSE order_status END
                WHERE id = ?
            ");
            
            $stmt->execute([$status, $transactionId, $gateway, $status, $orderId]);
            
            // Increment product downloads if payment completed
            if ($status === 'completed') {
                $stmt = $this->db->prepare("
                    UPDATE products p
                    JOIN order_items oi ON p.id = oi.product_id
                    SET p.downloads = p.downloads + 1
                    WHERE oi.order_id = ?
                ");
                $stmt->execute([$orderId]);
                
                // Send order confirmation email
                $this->sendOrderConfirmation($orderId);
            }
            
            logActivity('order_payment_updated', 'order', $orderId);
            
            return ['success' => true, 'message' => 'Payment status updated'];
        } catch (PDOException $e) {
            return ['success' => false, 'message' => 'Failed to update payment status'];
        }
    }
    
    /**
     * Get order by ID
     */
    public function getOrderById($orderId, $userId = null) {
        $sql = "
            SELECT o.*, u.name as user_name, u.email as user_email
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE o.id = ?
        ";
        
        $params = [$orderId];
        
        if ($userId) {
            $sql .= " AND o.user_id = ?";
            $params[] = $userId;
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $order = $stmt->fetch();
        
        if ($order) {
            // Get order items
            $stmt = $this->db->prepare("
                SELECT oi.*, p.file_path
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            $stmt->execute([$orderId]);
            $order['items'] = $stmt->fetchAll();
        }
        
        return $order;
    }
    
    /**
     * Get user orders
     */
    public function getUserOrders($userId, $page = 1, $limit = 10) {
        $offset = ($page - 1) * $limit;
        
        // Get total count
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ?");
        $stmt->execute([$userId]);
        $total = $stmt->fetchColumn();
        
        // Get orders
        $stmt = $this->db->prepare("
            SELECT * FROM orders
            WHERE user_id = ?
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$userId, $limit, $offset]);
        $orders = $stmt->fetchAll();
        
        // Get items for each order with product file path
        foreach ($orders as &$order) {
            $stmt = $this->db->prepare("
                SELECT oi.*, p.file_path
                FROM order_items oi
                LEFT JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = ?
            ");
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();
        }
        
        return [
            'orders' => $orders,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ];
    }
    
    /**
     * Get all orders (admin)
     */
    public function getAllOrders($page = 1, $limit = 20, $filters = []) {
        $offset = ($page - 1) * $limit;
        $where = [];
        $params = [];
        
        if (!empty($filters['status'])) {
            $where[] = "payment_status = ?";
            $params[] = $filters['status'];
        }
        
        if (!empty($filters['search'])) {
            $where[] = "(order_number LIKE ? OR transaction_id LIKE ?)";
            $searchTerm = "%{$filters['search']}%";
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $whereClause = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        
        // Get total count
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM orders $whereClause");
        $stmt->execute($params);
        $total = $stmt->fetchColumn();
        
        // Get orders
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $this->db->prepare("
            SELECT o.*, u.name as user_name, u.email as user_email
            FROM orders o
            JOIN users u ON o.user_id = u.id
            $whereClause
            ORDER BY o.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
        
        return [
            'orders' => $orders,
            'total' => $total,
            'pages' => ceil($total / $limit)
        ];
    }
    
    /**
     * Download product
     */
    public function downloadProduct($token) {
        $stmt = $this->db->prepare("
            SELECT oi.*, p.file_path, p.title, o.payment_status
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            JOIN orders o ON oi.order_id = o.id
            WHERE oi.download_token = ?
            AND o.payment_status = 'completed'
            AND (oi.download_expires_at IS NULL OR oi.download_expires_at > NOW())
        ");
        $stmt->execute([$token]);
        $item = $stmt->fetch();
        
        if (!$item) {
            return ['success' => false, 'message' => 'Invalid or expired download link'];
        }
        
        $downloadLimit = getSetting('default_download_limit', 10);
        if ($item['download_count'] >= $downloadLimit) {
            return ['success' => false, 'message' => 'Download limit exceeded'];
        }
        
        // Increment download count
        $stmt = $this->db->prepare("UPDATE order_items SET download_count = download_count + 1 WHERE id = ?");
        $stmt->execute([$item['id']]);
        
        logActivity('product_downloaded', 'order_item', $item['id']);
        
        return [
            'success' => true,
            'file_path' => PRODUCTS_DIR . '/' . $item['file_path'],
            'filename' => $item['title']
        ];
    }
    
    /**
     * Send order confirmation email
     */
    private function sendOrderConfirmation($orderId) {
        $order = $this->getOrderById($orderId);
        
        if (!$order) return;
        
        $subject = "Order Confirmation - {$order['order_number']}";
        $body = "
            <h2>Order Confirmation</h2>
            <p>Hi {$order['user_name']},</p>
            <p>Thank you for your purchase! Your order has been confirmed.</p>
            <p><strong>Order Number:</strong> {$order['order_number']}</p>
            <p><strong>Total:</strong> " . formatPrice($order['total']) . "</p>
            <h3>Order Items:</h3>
            <ul>
        ";
        
        foreach ($order['items'] as $item) {
            $body .= "<li>{$item['product_title']} - " . formatPrice($item['price']) . "</li>";
        }
        
        $body .= "
            </ul>
            <p>You can download your products from your account dashboard.</p>
            <p><a href='" . SITE_URL . "/orders.php'>View Orders</a></p>
        ";
        
        sendEmail($order['user_email'], $subject, $body);
    }
    
    /**
     * Get sales analytics (admin)
     */
    public function getSalesAnalytics($period = 'month') {
        $dateFormat = $period === 'day' ? '%Y-%m-%d' : '%Y-%m';
        
        $stmt = $this->db->prepare("
            SELECT
                DATE_FORMAT(created_at, ?) as period,
                COUNT(*) as order_count,
                SUM(total) as revenue
            FROM orders
            WHERE payment_status = 'completed'
            GROUP BY period
            ORDER BY period DESC
            LIMIT 12
        ");
        $stmt->execute([$dateFormat]);
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get top selling products (admin)
     */
    public function getTopSellingProducts($limit = 10) {
        $stmt = $this->db->prepare("
            SELECT p.id, p.title, p.price, COUNT(oi.id) as sales_count, SUM(oi.price) as total_revenue
            FROM products p
            JOIN order_items oi ON p.id = oi.product_id
            JOIN orders o ON oi.order_id = o.id
            WHERE o.payment_status = 'completed'
            GROUP BY p.id
            ORDER BY sales_count DESC
            LIMIT ?
        ");
        $stmt->execute([$limit]);
        
        return $stmt->fetchAll();
    }
}

