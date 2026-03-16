<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$order_id = $_GET['id'] ?? null;
if (!$order_id) {
    redirect('dashboard.php');
}

// Fetch order info
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND (user_id = ? OR ? = 'admin')");
$stmt->execute([$order_id, $_SESSION['user_id'], $_SESSION['role']]);
$order = $stmt->fetch();

if (!$order) {
    redirect('dashboard.php');
}

// Fetch order items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$order_id]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #<?php echo $order_id; ?> - Common Ground</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Common Ground</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <?php if (!isAdmin()): ?>
                        <li><a href="cart.php">Cart (<?php echo getCartCount(); ?>)</a></li>
                    <?php endif; ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Order Details #<?php echo $order_id; ?></h2>
        
        <div class="dashboard-card" style="margin-bottom: 2rem;">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                <div>
                    <h3 style="color: var(--primary-brown); margin-bottom: 1.5rem;">Order Information</h3>
                    <p style="margin-bottom: 0.8rem;"><strong>Status:</strong> <span class="status-badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span></p>
                    <p style="margin-bottom: 0.8rem;"><strong>Date:</strong> <?php echo date('M d, Y h:i A', strtotime($order['created_at'])); ?></p>
                    <p style="margin-bottom: 0.8rem;"><strong>Total Amount:</strong> <span style="font-weight: 700; color: var(--primary-brown);"><?php echo formatPrice($order['total_amount']); ?></span></p>
                </div>
                <div>
                    <h3 style="color: var(--primary-brown); margin-bottom: 1.5rem;">Delivery Details</h3>
                    <p style="margin-bottom: 0.8rem;"><strong>Address:</strong><br><?php echo nl2br($order['address']); ?></p>
                    <p style="margin-bottom: 0.8rem;"><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                </div>
            </div>
        </div>

        <div class="dashboard-card" style="padding: 0; overflow: hidden;">
            <h3 style="color: var(--primary-brown); padding: 2.5rem 2.5rem 1rem;">Order Items</h3>
            <table class="cart-table" style="margin-bottom: 0;">
                <thead>
                    <tr>
                        <th style="padding-left: 2.5rem;">Item Description</th>
                        <th>Size</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th style="padding-right: 2.5rem; text-align: right;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                    <tr>
                        <td style="padding-left: 2.5rem; font-weight: 600;"><?php echo $item['item_name']; ?></td>
                        <td style="opacity: 0.8;"><?php echo $item['size'] ?? 'Standard'; ?></td>
                        <td style="font-weight: 600;"><?php echo formatPrice($item['price']); ?></td>
                        <td style="font-weight: 600;"><?php echo $item['quantity']; ?></td>
                        <td style="padding-right: 2.5rem; text-align: right; font-weight: 700; color: var(--primary-brown);"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <br>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </div>
</body>
</html>
