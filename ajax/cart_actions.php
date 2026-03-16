<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn() || isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    $cart_key = $_POST['cart_key'] ?? null;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    try {
        switch ($action) {
            case 'update_quantity':
                $quantity = (int)$_POST['quantity'];
                if ($quantity > 0 && isset($_SESSION['cart'][$cart_key])) {
                    $_SESSION['cart'][$cart_key]['quantity'] = $quantity;
                    $subtotal = $_SESSION['cart'][$cart_key]['price'] * $quantity;
                    echo json_encode([
                        'success' => true,
                        'subtotal' => formatPrice($subtotal),
                        'grand_total' => formatPrice(getCartTotal()),
                        'cart_count' => getCartCount()
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Invalid quantity.']);
                }
                break;

            case 'remove_item':
                if (isset($_SESSION['cart'][$cart_key])) {
                    unset($_SESSION['cart'][$cart_key]);
                    echo json_encode([
                        'success' => true,
                        'message' => 'Item removed.',
                        'grand_total' => formatPrice(getCartTotal()),
                        'cart_count' => getCartCount(),
                        'cart_empty' => empty($_SESSION['cart'])
                    ]);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Item not found.']);
                }
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action.']);
                break;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
exit;
