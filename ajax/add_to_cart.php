<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn() || isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Please login as user first.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = $_POST['item_id'] ?? null;
    $item_type = $_POST['item_type'] ?? null;
    $item_name = $_POST['item_name'] ?? null;
    $price = $_POST['price'] ?? 0;
    $size = $_POST['size'] ?? null;
    $quantity = 1;

    if (!$item_id || !$item_type || !$item_name || !$price) {
        echo json_encode(['success' => false, 'message' => 'Missing item details.']);
        exit;
    }

    $cart_item_key = $item_type . '_' . $item_id . ($size ? '_' . $size : '');

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$cart_item_key])) {
        $_SESSION['cart'][$cart_item_key]['quantity'] += $quantity;
    } else {
        $_SESSION['cart'][$cart_item_key] = [
            'item_id' => $item_id,
            'item_type' => $item_type,
            'item_name' => $item_name,
            'price' => $price,
            'size' => $size,
            'quantity' => $quantity
        ];
    }

    echo json_encode([
        'success' => true, 
        'message' => 'Added to cart!', 
        'cart_count' => getCartCount()
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
exit;
