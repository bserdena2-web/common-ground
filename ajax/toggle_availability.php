<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

if (!isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $type = $_POST['type'] ?? null; // 'menu_item' or 'package'
    $status = $_POST['status'] ?? null;

    if (!$id || !$type || $status === null) {
        echo json_encode(['success' => false, 'message' => 'Missing required fields.']);
        exit;
    }

    $table = ($type === 'menu_item') ? 'menu_items' : 'packages';
    
    try {
        $stmt = $pdo->prepare("UPDATE $table SET is_available = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        
        echo json_encode([
            'success' => true, 
            'message' => 'Availability updated successfully.',
            'new_status' => (int)$status
        ]);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
exit;
