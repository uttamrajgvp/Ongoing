<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../classes/Cart.php';

header('Content-Type: application/json');

// Require login
if (!isLoggedIn()) {
    jsonResponse(['success' => false, 'message' => 'Please login'], 401);
}

$cartClass = new Cart();
$userId = getCurrentUserId();

// Handle GET requests
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    if ($action === 'count') {
        $count = getCartCount();
        jsonResponse(['success' => true, 'count' => $count]);
    } elseif ($action === 'items') {
        $items = $cartClass->getCartItems($userId);
        jsonResponse(['success' => true, 'items' => $items]);
    } else {
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';
    
    if ($action === 'add') {
        $productId = intval($data['product_id'] ?? 0);
        if (!$productId) {
            jsonResponse(['success' => false, 'message' => 'Invalid product ID'], 400);
        }
        
        $result = $cartClass->addItem($userId, $productId);
        jsonResponse($result);
        
    } elseif ($action === 'remove') {
        $productId = intval($data['product_id'] ?? 0);
        if (!$productId) {
            jsonResponse(['success' => false, 'message' => 'Invalid product ID'], 400);
        }
        
        $result = $cartClass->removeItem($userId, $productId);
        jsonResponse($result);
        
    } else {
        jsonResponse(['success' => false, 'message' => 'Invalid action'], 400);
    }
}

jsonResponse(['success' => false, 'message' => 'Invalid request method'], 405);

