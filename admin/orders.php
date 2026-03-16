<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Update order status
if (isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ?, user_viewed = 0 WHERE id = ?");
    $stmt->execute([$status, $order_id]);
    $_SESSION['success_msg'] = "Order #$order_id status updated!";
}

// Fetch active orders (not completed)
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status != 'completed' ORDER BY o.created_at DESC");
$orders = $stmt->fetchAll();

$success_msg = '';
if (isset($_SESSION['success_msg'])) {
    $success_msg = $_SESSION['success_msg'];
    unset($_SESSION['success_msg']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Orders - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <span class="sidebar-logo">Common Ground</span>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="orders.php" class="active">📦 Active Orders</a></li>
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
                <h2>Manage Orders</h2>
                <div class="admin-user-info">
                    <div style="text-align: right;">
                        <span style="display: block; font-weight: 700; color: #D4AF37;">Administrator</span>
                        <span style="font-size: 0.85rem; color: rgba(253, 245, 230, 0.8);"><?php echo $_SESSION['username']; ?></span>
                    </div>
                </div>
            </header>
            
            <?php if ($success_msg): ?>
                <div class="alert alert-success" style="border-radius: 12px; margin-bottom: 2rem;"><?php echo $success_msg; ?></div>
            <?php endif; ?>

            <div class="admin-card" style="padding: 0; overflow: hidden; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.04);">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="padding-left: 2.5rem;">Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th style="padding-right: 2.5rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($orders)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 4rem; color: #8D6E63;">No orders placed yet.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td style="padding-left: 2.5rem; font-weight: 700; color: #3E2723;">#<?php echo $order['id']; ?></td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($order['username']); ?></td>
                                <td style="font-weight: 800; color: #3E2723;"><?php echo formatPrice($order['total_amount']); ?></td>
                                <td style="color: #8D6E63; font-size: 0.9rem; font-weight: 500;"><?php echo date('M d, Y', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <select name="status" class="order-status-select badge badge-<?php echo $order['status']; ?>" 
                                            data-id="<?php echo $order['id']; ?>"
                                            style="border:none; cursor:pointer; font-family: inherit; font-weight: 700; appearance: none; -webkit-appearance: none; padding-right: 2rem; background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%233E2723%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-5%200-9.3%201.8-12.9%205.4A17.6%2017.6%200%200%200%200%2082.2c0%205%201.8%209.3%205.4%2012.9l128%20127.9c3.6%203.6%207.8%205.4%2012.8%205.4s9.2-1.8%2012.8-5.4L287%2095c3.5-3.5%205.4-7.8%205.4-12.8%200-5-1.9-9.2-5.5-12.8z%22%2F%3E%3C%2Fsvg%3E'); background-repeat: no-repeat; background-position: right 0.8rem top 50%; background-size: 0.65rem auto;">
                                        <option value="pending" <?php if ($order['status'] === 'pending') echo 'selected'; ?>>⏳ Pending</option>
                                        <option value="processing" <?php if ($order['status'] === 'processing') echo 'selected'; ?>>✅ Approved / For Delivery</option>
                                        <option value="completed" <?php if ($order['status'] === 'completed') echo 'selected'; ?>>📦 Complete & Move to Sales</option>
                                        <option value="cancelled" <?php if ($order['status'] === 'cancelled') echo 'selected'; ?>>❌ Cancelled</option>
                                    </select>
                                </td>
                                <td style="padding-right: 2.5rem; text-align: right;">
                                    <a href="../order_details.php?id=<?php echo $order['id']; ?>" class="admin-btn admin-btn-outline" style="font-size: 0.7rem; padding: 0.5rem 1.2rem;">Details</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const statusSelects = document.querySelectorAll('.order-status-select');

        statusSelects.forEach(select => {
            select.addEventListener('change', function() {
                const id = this.getAttribute('data-id');
                const newStatus = this.value;

                const formData = new FormData();
                formData.append('action', 'update_order_status');
                formData.append('id', id);
                formData.append('status', newStatus);

                // Add loading effect
                this.style.opacity = '0.5';
                this.style.pointerEvents = 'none';

                fetch('../ajax/admin_actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';

                    if (data.success) {
                        // Update badge color
                        this.className = `order-status-select badge badge-${newStatus}`;
                        
                        // If completed, remove row from active orders
                        if (newStatus === 'completed') {
                            const row = this.closest('tr');
                            row.style.opacity = '0';
                            row.style.transform = 'translateX(20px)';
                            row.style.transition = 'all 0.5s ease-out';
                            setTimeout(() => row.remove(), 500);
                        }
                        
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(error => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                    console.error('Error:', error);
                    showToast('Failed to update order status.', 'error');
                });
            });
        });

        function showToast(message, type) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            toast.style.padding = '1rem 2rem';
            toast.style.marginBottom = '10px';
            toast.style.borderRadius = '12px';
            toast.style.color = 'white';
            toast.style.fontWeight = '600';
            toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
            toast.style.animation = 'fadeInUp 0.5s ease-out';
            toast.style.display = 'flex';
            toast.style.alignItems = 'center';
            toast.style.gap = '10px';
            
            if (type === 'success') {
                toast.style.background = '#27ae60';
                toast.innerHTML = '<span>✅</span> ' + message;
            } else {
                toast.style.background = '#e74c3c';
                toast.innerHTML = '<span>❌</span> ' + message;
            }
            
            container.appendChild(toast);
            
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(20px)';
                toast.style.transition = 'all 0.5s ease-in';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    });
    </script>
</body>
</html>
