<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Fetch stats
$userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
$totalSales = $pdo->query("SELECT SUM(total_amount) FROM orders WHERE status = 'completed'")->fetchColumn() ?: 0;

// Fetch 5 latest orders
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id ORDER BY o.created_at DESC LIMIT 5");
$recentOrders = $stmt->fetchAll();

// Fetch counts for other items
$pkgCount = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$menuCount = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn();
$unavailableCount = $pdo->query("SELECT (SELECT COUNT(*) FROM menu_items WHERE is_available = 0) + (SELECT COUNT(*) FROM packages WHERE is_available = 0)")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Common Ground</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <span class="sidebar-logo">Common Ground</span>
            <ul>
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="orders.php">📦 Active Orders</a></li>
                <li><a href="sales.php">💰 Sales Report</a></li>
                <li><a href="manage_menu.php">☕ Menu Items</a></li>
                <li><a href="manage_packages.php">🎁 Packages</a></li>
                <li><a href="manage_users.php">👥 Users</a></li>
            </ul>
            <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid rgba(212, 175, 55, 0.1);">
                <a href="../logout.php" class="admin-sidebar-logout" style="color: #FF6B6B; text-decoration: none; display: flex; align-items: center; padding: 1rem 1.5rem; font-weight: 700; transition: 0.3s;">
                    <span>🚪 Logout</span>
                </a>
            </div>
        </aside>

        <main class="admin-content">
            <header class="admin-header">
                <h2>Dashboard Insights</h2>
                <div class="admin-user-info">
                    <div style="text-align: right;">
                        <span style="display: block; font-weight: 700; color: #D4AF37;">Administrator</span>
                        <span style="font-size: 0.85rem; color: rgba(253, 245, 230, 0.8);"><?php echo $_SESSION['username']; ?></span>
                    </div>
                </div>
            </header>

            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <span class="label">Total Revenue</span>
                    <span class="value" style="color: #2E7D32;"><?php echo formatPrice($totalSales); ?></span>
                </div>
                <div class="admin-stat-card">
                    <span class="label">Pending Orders</span>
                    <span class="value" style="color: #D4AF37;"><?php echo $pendingOrders; ?></span>
                </div>
                <div class="admin-stat-card">
                    <span class="label">Total Orders</span>
                    <span class="value"><?php echo $orderCount; ?></span>
                </div>
                <div class="admin-stat-card">
                    <span class="label">Active Customers</span>
                    <span class="value"><?php echo $userCount; ?></span>
                </div>
                <div class="admin-stat-card">
                    <span class="label">Unavailable Items</span>
                    <span class="value" style="color: #C82333;"><?php echo $unavailableCount; ?></span>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1.8fr 1fr; gap: 3rem;">
                <div class="admin-card">
                    <h3>Recent Activity <a href="orders.php" class="admin-btn admin-btn-outline" style="font-size: 0.7rem; padding: 0.5rem 1.2rem;">View All</a></h3>
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recentOrders)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; padding: 3rem; color: #888;">No recent orders found.</td>
                            </tr>
                            <?php else: ?>
                                <?php foreach ($recentOrders as $order): ?>
                                <tr>
                                    <td style="font-weight: 700; color: #3E2723;">#<?php echo $order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['username']); ?></td>
                                    <td style="font-weight: 800; color: #3E2723;"><?php echo formatPrice($order['total_amount']); ?></td>
                                    <td>
                                        <span class="badge badge-<?php echo $order['status']; ?>">
                                            <?php echo ucfirst($order['status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="admin-card">
                    <h3>Quick Management</h3>
                    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                        <div class="quick-action-card">
                            <p style="font-size: 0.8rem; color: #8D6E63; font-weight: 700; margin-bottom: 0.5rem; text-transform: uppercase;">Menu Items</p>
                            <p style="font-size: 1.8rem; font-weight: 800; color: #3E2723; margin-bottom: 0.5rem;"><?php echo $menuCount; ?></p>
                            <a href="manage_menu.php" style="font-size: 0.85rem; color: #D4AF37; text-decoration: none; font-weight: 700;">Manage Inventory →</a>
                        </div>
                        <div class="quick-action-card">
                            <p style="font-size: 0.8rem; color: #8D6E63; font-weight: 700; margin-bottom: 0.5rem; text-transform: uppercase;">Service Packages</p>
                            <p style="font-size: 1.8rem; font-weight: 800; color: #3E2723; margin-bottom: 0.5rem;"><?php echo $pkgCount; ?></p>
                            <a href="manage_packages.php" style="font-size: 0.85rem; color: #D4AF37; text-decoration: none; font-weight: 700;">Manage Packages →</a>
                        </div>
                        <a href="../index.php" target="_blank" class="admin-btn admin-btn-primary" style="text-align: center; margin-top: 1rem;">🌐 View Live Store</a>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
