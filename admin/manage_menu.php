<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Fetch all menu items
$stmt = $pdo->query("SELECT * FROM menu_items ORDER BY category, name ASC");
$menuItems = $stmt->fetchAll();

// Handle deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_msg'] = "Menu item deleted!";
    redirect('manage_menu.php');
}

// Handle availability toggle
if (isset($_GET['toggle_availability'])) {
    $id = (int)$_GET['toggle_availability'];
    $status = (int)$_GET['status'];
    $stmt = $pdo->prepare("UPDATE menu_items SET is_available = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    $_SESSION['success_msg'] = "Availability updated!";
    redirect('manage_menu.php');
}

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
    <title>Manage Menu - Admin Panel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">
    <div class="admin-wrapper">
        <aside class="admin-sidebar">
            <span class="sidebar-logo">Common Ground</span>
            <ul>
                <li><a href="dashboard.php">📊 Dashboard</a></li>
                <li><a href="orders.php">📦 Active Orders</a></li>
                <li><a href="sales.php">💰 Sales Report</a></li>
                <li><a href="manage_menu.php" class="active">☕ Menu Items</a></li>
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
                <h2>Menu Management</h2>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <a href="edit_menu.php" class="admin-btn admin-btn-primary">+ Add New Item</a>
                    <div class="admin-user-info">
                        <div style="text-align: right;">
                            <span style="display: block; font-weight: 700; color: #D4AF37;">Administrator</span>
                            <span style="font-size: 0.85rem; color: rgba(253, 245, 230, 0.8);"><?php echo $_SESSION['username']; ?></span>
                        </div>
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
                            <th style="padding-left: 2.5rem;">Category</th>
                            <th>Item Name</th>
                            <th>Availability</th>
                            <th>Pricing Details</th>
                            <th style="padding-right: 2.5rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($menuItems)): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 4rem; color: #8D6E63;">No menu items found.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($menuItems as $item): ?>
                            <tr>
                                <td style="padding-left: 2.5rem;">
                                    <span class="badge" style="background: #FDF5E6; color: #3E2723; border: 1px solid rgba(62, 39, 35, 0.1);"><?php echo strtoupper(str_replace('_', ' ', $item['category'])); ?></span>
                                </td>
                                <td style="font-weight: 700; color: #3E2723; font-size: 1.1rem;"><?php echo htmlspecialchars($item['name']); ?></td>
                                <td>
                                    <button class="availability-toggle badge <?php echo $item['is_available'] ? 'badge-completed' : 'badge-cancelled'; ?>" 
                                            data-id="<?php echo $item['id']; ?>" 
                                            data-type="menu_item" 
                                            data-status="<?php echo $item['is_available'] ? 1 : 0; ?>"
                                            style="border: none; cursor: pointer; font-family: inherit; transition: all 0.3s ease;">
                                        <?php echo $item['is_available'] ? '● Available' : '○ Sold Out'; ?>
                                    </button>
                                </td>
                                <td>
                                    <div style="font-size: 0.9rem; color: #8D6E63; font-weight: 500; line-height: 1.6;">
                                        <?php 
                                        $prices = [];
                                        if ($item['hot_8oz']) $prices[] = "8oz: <span style='color:#3E2723; font-weight:700;'>".formatPrice($item['hot_8oz'])."</span>";
                                        if ($item['hot_12oz']) $prices[] = "12oz: <span style='color:#3E2723; font-weight:700;'>".formatPrice($item['hot_12oz'])."</span>";
                                        if ($item['iced_12oz']) $prices[] = "Iced 12oz: <span style='color:#3E2723; font-weight:700;'>".formatPrice($item['iced_12oz'])."</span>";
                                        if ($item['iced_16oz']) $prices[] = "Iced 16oz: <span style='color:#3E2723; font-weight:700;'>".formatPrice($item['iced_16oz'])."</span>";
                                        echo implode(" | ", $prices);
                                        ?>
                                    </div>
                                </td>
                                <td style="padding-right: 2.5rem; text-align: right;">
                                    <div style="display: flex; gap: 0.8rem; justify-content: flex-end;">
                                        <a href="edit_menu.php?id=<?php echo $item['id']; ?>" class="admin-btn admin-btn-outline" style="font-size: 0.7rem; padding: 0.5rem 1.2rem;">Edit</a>
                                        <button class="delete-btn admin-btn admin-btn-danger" 
                                                data-id="<?php echo $item['id']; ?>" 
                                                data-type="menu_item" 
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
        // Availability Toggle AJAX
        const toggleBtns = document.querySelectorAll('.availability-toggle');
        toggleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const type = this.getAttribute('data-type');
                const currentStatus = parseInt(this.getAttribute('data-status'));
                const newStatus = currentStatus === 1 ? 0 : 1;

                const formData = new FormData();
                formData.append('id', id);
                formData.append('type', type);
                formData.append('status', newStatus);

                this.style.opacity = '0.5';
                this.style.pointerEvents = 'none';

                fetch('../ajax/toggle_availability.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                    if (data.success) {
                        this.setAttribute('data-status', newStatus);
                        this.className = `availability-toggle badge ${newStatus === 1 ? 'badge-completed' : 'badge-cancelled'}`;
                        this.textContent = newStatus === 1 ? '● Available' : '○ Sold Out';
                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(error => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                    showToast('Failed to update availability.', 'error');
                });
            });
        });

        // Delete AJAX
        const deleteBtns = document.querySelectorAll('.delete-btn');
        deleteBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                if (!confirm('Are you sure you want to delete this item?')) return;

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
                        setTimeout(() => row.remove(), 500);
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
                    showToast('Failed to delete item.', 'error');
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
