<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Fetch only completed orders for Sales
$stmt = $pdo->query("SELECT o.*, u.username FROM orders o JOIN users u ON o.user_id = u.id WHERE o.status = 'completed' ORDER BY o.created_at DESC");
$sales = $stmt->fetchAll();

// Calculate total sales
$total_revenue = 0;
foreach ($sales as $sale) {
    $total_revenue += $sale['total_amount'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales Report - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <span class="sidebar-logo">Common Ground</span>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="orders.php">📦 Active Orders</a></li>
                <li><a href="sales.php" class="active">💰 Sales Report</a></li>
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
                <h2>Sales Report</h2>
                <div class="admin-user-info">
                    <div style="text-align: right;">
                        <span style="display: block; font-weight: 700; color: #D4AF37;">Administrator</span>
                        <span style="font-size: 0.85rem; color: rgba(253, 245, 230, 0.8);"><?php echo $_SESSION['username']; ?></span>
                    </div>
                </div>
            </header>

            <div class="admin-stats-grid">
                <div class="admin-stat-card">
                    <span class="label">Total Lifetime Sales</span>
                    <span class="value" style="color: #2E7D32;"><?php echo formatPrice($total_revenue); ?></span>
                </div>
                <div class="admin-stat-card">
                    <span class="label">Total Completed Orders</span>
                    <span class="value"><?php echo count($sales); ?></span>
                </div>
            </div>

            <div class="admin-card" style="padding: 0; overflow: hidden; border: none; box-shadow: 0 10px 40px rgba(0,0,0,0.04);">
                <h3 style="padding: 2.5rem 2.5rem 1rem;">Transaction History</h3>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="padding-left: 2.5rem;">Order ID</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Completion Date</th>
                            <th style="padding-right: 2.5rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sales)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 4rem; color: #8D6E63;">No completed sales found yet.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($sales as $sale): ?>
                            <tr>
                                <td style="padding-left: 2.5rem; font-weight: 700; color: #3E2723;">#<?php echo $sale['id']; ?></td>
                                <td style="font-weight: 500;"><?php echo htmlspecialchars($sale['username']); ?></td>
                                <td style="font-weight: 800; color: #2E7D32;"><?php echo formatPrice($sale['total_amount']); ?></td>
                                <td style="color: #8D6E63; font-size: 0.9rem; font-weight: 500;"><?php echo date('M d, Y h:i A', strtotime($sale['created_at'])); ?></td>
                                <td style="padding-right: 2.5rem; text-align: right;">
                                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                                        <a href="../order_details.php?id=<?php echo $sale['id']; ?>" class="admin-btn admin-btn-outline" style="font-size: 0.7rem; padding: 0.5rem 1.2rem;">View</a>
                                        <button class="delete-btn admin-btn admin-btn-danger" 
                                                data-id="<?php echo $sale['id']; ?>" 
                                                data-type="order" 
                                                style="font-size: 0.7rem; padding: 0.5rem 1.2rem; border-radius: 50px;">Delete</button>
                                    </div>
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
        const deleteBtns = document.querySelectorAll('.delete-btn');

        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                if (!confirm('Are you sure you want to permanently delete this order record? This cannot be undone.')) return;

                const id = this.getAttribute('data-id');
                const type = this.getAttribute('data-type');
                const row = this.closest('tr');

                const formData = new FormData();
                formData.append('action', 'delete_item');
                formData.append('id', id);
                formData.append('type', type);

                this.style.opacity = '0.5';
                this.style.pointerEvents = 'none';

                fetch('../ajax/admin_actions.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        row.style.opacity = '0';
                        row.style.transform = 'translateX(20px)';
                        row.style.transition = 'all 0.5s ease-out';
                        setTimeout(() => {
                            row.remove();
                            // Optional: Refresh page to update stats cards
                            if (document.querySelectorAll('tbody tr').length === 0) {
                                location.reload();
                            }
                        }, 500);
                        showToast(data.message, 'success');
                    } else {
                        this.style.opacity = '1';
                        this.style.pointerEvents = 'auto';
                        showToast(data.message, 'error');
                    }
                })
                .catch(error => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                    showToast('Failed to delete order.', 'error');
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
            toast.style.background = type === 'success' ? '#27ae60' : '#e74c3c';
            toast.innerHTML = (type === 'success' ? '<span>✅</span> ' : '<span>❌</span> ') + message;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transition = 'opacity 0.5s ease-in';
                setTimeout(() => toast.remove(), 500);
            }, 3000);
        }
    });
    </script>
</body>
</html>