<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Coupon.php';
require_once __DIR__ . '/../classes/Cart.php';

// Require login
if (!isLoggedIn()) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        jsonResponse(['success' => false, 'message' => 'Please login'], 401);
    } else {
        redirect(SITE_URL . '/login.php');
    }
}

$couponClass = new Coupon();
$cartClass = new Cart();
$userId = getCurrentUserId();

// Handle coupon removal via GET
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action']) && $_GET['action'] === 'remove') {
    unset($_SESSION['applied_coupon']);
    setFlash('success', 'Coupon removed');
    redirect(SITE_URL . '/checkout.php');
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    
    if ($action === 'apply') {
        $code = sanitize($data['code'] ?? '');
        
        if (empty($code)) {
            jsonResponse(['success' => false, 'message' => 'Please enter a coupon code'], 400);
        }
        
        // Get cart subtotal
        $cartData = $cartClass->getCartTotals($userId);
        $subtotal = $cartData['subtotal'];
        
        if ($subtotal <= 0) {
            jsonResponse(['success' => false, 'message' => 'Your cart is empty'], 400);
        }
        
        // Validate coupon
        $result = $couponClass->validateCoupon($code, $subtotal);
        
        if ($result['success']) {
            $_SESSION['applied_coupon'] = $code;
            jsonResponse([
                'success' => true,
                'message' => 'Coupon applied successfully',
                'discount' => $result['discount']
            ]);
        } else {
            jsonResponse($result, 400);
        }
        
    } else {
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
}

jsonResponse(['success' => false, 'message' => 'Invalid request'], 400);

