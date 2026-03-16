<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$success_order = '';
if (isset($_SESSION['success_order'])) {
    $success_order = $_SESSION['success_order'];
    unset($_SESSION['success_order']);
}

$user_id = $_SESSION['user_id'];
$is_admin = isAdmin();

if (!$is_admin) {
    // Fetch unread status updates for notifications
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND user_viewed = 0");
    $stmt->execute([$user_id]);
    $unread_count = $stmt->fetchColumn();

    // Fetch user orders
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $orders = $stmt->fetchAll();

    // Mark notifications as viewed
    if ($unread_count > 0) {
        $stmt = $pdo->prepare("UPDATE orders SET user_viewed = 1 WHERE user_id = ? AND user_viewed = 0");
        $stmt->execute([$user_id]);
    }
} else {
    // Admin stats
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'");
    $pending_orders = $stmt->fetchColumn();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Common Ground</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Common Ground</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if ($is_admin): ?>
                    <li><a href="admin/dashboard.php">Admin Panel</a></li>
                <?php else: ?>
                    <li><a href="cart.php">Cart (<?php echo getCartCount(); ?>)</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 3rem; margin-bottom: 1rem;">Welcome Back, <?php echo $_SESSION['username']; ?>!</h1>
        
        <?php if ($success_order): ?>
            <div class="alert alert-success"><?php echo $success_order; ?></div>
        <?php endif; ?>

        <?php if (!$is_admin && isset($unread_count) && $unread_count > 0): ?>
            <div class="alert alert-info" style="background-color: var(--gold); color: var(--primary-brown); border: none; padding: 1.5rem; border-radius: 15px; margin-bottom: 2rem; box-shadow: var(--soft-shadow);">
                <strong style="font-size: 1.2rem;">✨ Good news!</strong><br>
                You have <?php echo $unread_count; ?> order status update(s)! Check the details below.
            </div>
        <?php endif; ?>

        <?php if ($is_admin): ?>
            <div class="dashboard-card" style="text-align: center; border-top: 5px solid var(--gold);">
                <p style="font-size: 1.2rem; margin-bottom: 2rem;">You are logged in as an administrator. Ready to manage the cafe?</p>
                <div class="admin-quick-links" style="display: flex; gap: 1.5rem; justify-content: center;">
                    <a href="admin/dashboard.php" class="btn">Admin Control Center</a>
                    <a href="admin/orders.php" class="btn" style="background-color: var(--accent-brown); border-color: var(--accent-brown);">Manage Orders (<?php echo $pending_orders; ?> Pending)</a>
                </div>
            </div>
        <?php else: ?>
            <div class="dashboard-card" style="border-top: 5px solid var(--gold);">
                <h3 style="font-size: 1.8rem; margin-bottom: 2rem;">Your Recent Orders</h3>
                <?php if (empty($orders)): ?>
                    <div style="text-align: center; padding: 3rem;">
                        <p style="font-size: 1.1rem; opacity: 0.7;">You haven't placed any orders yet.</p>
                        <br>
                        <a href="index.php" class="btn">Explore Our Menu</a>
                    </div>
                <?php else: ?>
                    <div style="overflow-x: auto;">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td style="font-weight: 700;">#<?php echo $order['id']; ?></td>
                                    <td style="opacity: 0.8;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                    <td style="font-weight: 700; color: var(--primary-brown);"><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo $order['status']; ?>" style="letter-spacing: 0.5px;">
                                            <?php 
                                                if ($order['status'] === 'processing') echo 'Approved / For Delivery';
                                                else echo ucfirst($order['status']); 
                                            ?>
                                        </span>
                                    </td>
                                    <td><a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn-sm" style="background: var(--accent-brown); color: white; padding: 5px 15px; border-radius: 20px; text-decoration: none; font-size: 0.8rem; font-weight: 600;">View Details</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
