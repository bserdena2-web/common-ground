<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY role, username ASC");
$users = $stmt->fetchAll();

// Handle role update
if (isset($_GET['make_admin'])) {
    $id = (int)$_GET['make_admin'];
    $stmt = $pdo->prepare("UPDATE users SET role = 'admin' WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_msg'] = "User promoted to Admin!";
    redirect('manage_users.php');
}
if (isset($_GET['make_user'])) {
    $id = (int)$_GET['make_user'];
    $stmt = $pdo->prepare("UPDATE users SET role = 'user' WHERE id = ?");
    $stmt->execute([$id]);
    $_SESSION['success_msg'] = "Admin demoted to User!";
    redirect('manage_users.php');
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
    <title>Manage Users - Admin Panel</title>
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
                <li><a href="manage_menu.php">☕ Menu Items</a></li>
                <li><a href="manage_packages.php">🎁 Packages</a></li>
                <li><a href="manage_users.php" class="active">👥 Users</a></li>
            </ul>
            <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid rgba(212, 175, 55, 0.1);">
                <a href="../logout.php" class="admin-sidebar-logout" style="color: #FF6B6B; text-decoration: none; display: flex; align-items: center; padding: 1rem 1.5rem; font-weight: 700; transition: 0.3s;">
                    <span>🚪 Logout</span>
                </a>
            </div>
        </aside>

        <main class="admin-content">
            <header class="admin-header">
                <h2>User Management</h2>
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
                            <th style="padding-left: 2.5rem;">User Information</th>
                            <th>Email Address</th>
                            <th>Account Role</th>
                            <th style="padding-right: 2.5rem; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 4rem; color: #8D6E63;">No users found.</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td style="padding-left: 2.5rem;">
                                    <div style="display: flex; align-items: center; gap: 1.2rem;">
                                        <div style="width: 45px; height: 45px; background: #3E2723; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #D4AF37; box-shadow: 0 4px 10px rgba(62, 39, 35, 0.1);">
                                            <?php echo strtoupper(substr($u['username'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <span style="display: block; font-weight: 700; color: #3E2723; font-size: 1.1rem;"><?php echo htmlspecialchars($u['username']); ?></span>
                                            <span style="font-size: 0.8rem; color: #8D6E63;">ID: #<?php echo $u['id']; ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight: 500; color: #3E2723;"><?php echo htmlspecialchars($u['email']); ?></td>
                                <td>
                                    <span class="badge <?php echo $u['role'] === 'admin' ? 'badge-completed' : ''; ?>" style="<?php echo $u['role'] === 'user' ? 'background:#FDF5E6; color:#3E2723; border: 1px solid rgba(62, 39, 35, 0.1);' : ''; ?>">
                                        <?php echo strtoupper($u['role']); ?>
                                    </span>
                                </td>
                                <td style="padding-right: 2.5rem; text-align: right;">
                                    <?php if ($u['username'] !== $_SESSION['username']): ?>
                                        <button class="role-toggle-btn admin-btn admin-btn-outline" 
                                                data-id="<?php echo $u['id']; ?>" 
                                                data-role="<?php echo $u['role'] === 'user' ? 'admin' : 'user'; ?>"
                                                style="font-size: 0.7rem; padding: 0.5rem 1.2rem; <?php echo $u['role'] === 'admin' ? 'border-color: #D4AF37; color: #D4AF37;' : ''; ?>">
                                            <?php echo $u['role'] === 'user' ? 'Promote to Admin' : 'Demote to User'; ?>
                                        </button>
                                    <?php else: ?>
                                        <span style="color: #8D6E63; font-size: 0.85rem; font-weight: 700; font-style: italic;">(Active Session)</span>
                                    <?php endif; ?>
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
        const roleBtns = document.querySelectorAll('.role-toggle-btn');

        roleBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const id = this.getAttribute('data-id');
                const newRole = this.getAttribute('data-role');
                const row = this.closest('tr');
                const roleBadge = row.querySelector('.badge');

                const formData = new FormData();
                formData.append('action', 'update_user_role');
                formData.append('id', id);
                formData.append('role', newRole);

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
                        // Update button
                        const isNowAdmin = newRole === 'admin';
                        this.setAttribute('data-role', isNowAdmin ? 'user' : 'admin');
                        this.textContent = isNowAdmin ? 'Demote to User' : 'Promote to Admin';
                        this.style.borderColor = isNowAdmin ? '#D4AF37' : '#3E2723';
                        this.style.color = isNowAdmin ? '#D4AF37' : '#3E2723';

                        // Update badge
                        roleBadge.className = `badge ${isNowAdmin ? 'badge-completed' : ''}`;
                        roleBadge.style = isNowAdmin ? '' : 'background:#FDF5E6; color:#3E2723; border: 1px solid rgba(62, 39, 35, 0.1);';
                        roleBadge.textContent = newRole.toUpperCase();

                        showToast(data.message, 'success');
                    } else {
                        showToast(data.message, 'error');
                    }
                })
                .catch(error => {
                    this.style.opacity = '1';
                    this.style.pointerEvents = 'auto';
                    showToast('Failed to update user role.', 'error');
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
