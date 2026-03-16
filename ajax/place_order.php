<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isLoggedIn() || isAdmin() || empty($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid session or empty cart.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = $_POST['address'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $user_id = $_SESSION['user_id'];
    $total_amount = getCartTotal();

    if (empty($address) || empty($phone)) {
        echo json_encode(['success' => false, 'message' => 'Please provide address and phone number.']);
        exit;
    }

    try {
        $pdo->beginTransaction();

        // 1. Create order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, address, phone, status) VALUES (?, ?, ?, ?, 'pending')");
        $stmt->execute([$user_id, $total_amount, $address, $phone]);
        $order_id = $pdo->lastInsertId();

        // 2. Add order items
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, item_name, size, price, quantity) VALUES (?, ?, ?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt->execute([
                $order_id,
                $item['item_name'],
                $item['size'] ?? 'Standard',
                $item['price'],
                $item['quantity']
            ]);
        }

        // 3. Clear cart
        unset($_SESSION['cart']);

        $pdo->commit();

        echo json_encode([
            'success' => true, 
            'message' => 'Order placed successfully!',
            'redirect' => 'dashboard.php'
        ]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Failed to place order: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
exit;
