<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? null;
    
    if (!$action) {
        echo json_encode(['success' => false, 'message' => 'Missing action.']);
        exit;
    }

    try {
        switch ($action) {
            case 'update_order_status':
                $id = $_POST['id'];
                $status = $_POST['status'];
                $stmt = $pdo->prepare("UPDATE orders SET status = ?, user_viewed = 0 WHERE id = ?");
                $stmt->execute([$status, $id]);
                echo json_encode(['success' => true, 'message' => 'Order status updated successfully.']);
                break;

            case 'delete_item':
                $id = $_POST['id'];
                $type = $_POST['type']; // 'menu_item', 'package', or 'order'
                
                if ($type === 'order') {
                    // First delete order items to maintain integrity
                    $stmt = $pdo->prepare("DELETE FROM order_items WHERE order_id = ?");
                    $stmt->execute([$id]);
                    
                    $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => 'Order deleted permanently.']);
                } else {
                    $table = ($type === 'menu_item') ? 'menu_items' : 'packages';
                    $stmt = $pdo->prepare("DELETE FROM $table WHERE id = ?");
                    $stmt->execute([$id]);
                    echo json_encode(['success' => true, 'message' => ucfirst(str_replace('_', ' ', $type)) . ' deleted successfully.']);
                }
                break;

            case 'update_user_role':
                $id = $_POST['id'];
                $role = $_POST['role'];
                $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
                $stmt->execute([$role, $id]);
                echo json_encode(['success' => true, 'message' => 'User role updated to ' . $role . '.']);
                break;

            default:
                echo json_encode(['success' => false, 'message' => 'Invalid action.']);
                break;
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request.']);
exit;
