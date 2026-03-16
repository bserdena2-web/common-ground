<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$item = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE id = ?");
    $stmt->execute([$id]);
    $item = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $hot_8oz = !empty($_POST['hot_8oz']) ? $_POST['hot_8oz'] : null;
    $hot_12oz = !empty($_POST['hot_12oz']) ? $_POST['hot_12oz'] : null;
    $iced_12oz = !empty($_POST['iced_12oz']) ? $_POST['iced_12oz'] : null;
    $iced_16oz = !empty($_POST['iced_16oz']) ? $_POST['iced_16oz'] : null;

    if ($id) {
        $stmt = $pdo->prepare("UPDATE menu_items SET name = ?, category = ?, hot_8oz = ?, hot_12oz = ?, iced_12oz = ?, iced_16oz = ? WHERE id = ?");
        $stmt->execute([$name, $category, $hot_8oz, $hot_12oz, $iced_12oz, $iced_16oz, $id]);
        $_SESSION['success_msg'] = "Menu item updated!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO menu_items (name, category, hot_8oz, hot_12oz, iced_12oz, iced_16oz) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category, $hot_8oz, $hot_12oz, $iced_12oz, $iced_16oz]);
        $_SESSION['success_msg'] = "New menu item added!";
    }
    redirect('manage_menu.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Edit' : 'Add'; ?> Menu Item - Admin Panel</title>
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
                <h2><?php echo $id ? 'Edit Item' : 'Add New Item'; ?></h2>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <a href="manage_menu.php" class="admin-btn admin-btn-outline" style="border-color: #FDF5E6; color: #FDF5E6;">← Back</a>
                    <div class="admin-user-info">
                        <div style="text-align: right;">
                            <span style="display: block; font-weight: 700; color: #D4AF37;">Administrator</span>
                            <span style="font-size: 0.85rem; color: rgba(253, 245, 230, 0.8);"><?php echo $_SESSION['username']; ?></span>
                        </div>
                    </div>
                </div>
            </header>

            <div class="admin-card" style="max-width: 800px; margin: 0 auto;">
                <form method="POST">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div class="form-group">
                            <label>Item Name</label>
                            <input type="text" name="name" value="<?php echo $item ? htmlspecialchars($item['name']) : ''; ?>" required placeholder="e.g. Spanish Latte">
                        </div>
                        <div class="form-group">
                            <label>Category</label>
                            <select name="category" required>
                                <option value="coffee" <?php if ($item && $item['category'] === 'coffee') echo 'selected'; ?>>Coffee Based</option>
                                <option value="non_coffee" <?php if ($item && $item['category'] === 'non_coffee') echo 'selected'; ?>>Non-Coffee Based</option>
                                <option value="fruit_soda" <?php if ($item && $item['category'] === 'fruit_soda') echo 'selected'; ?>>Fruit Soda</option>
                            </select>
                        </div>
                    </div>

                    <h3 style="margin: 2rem 0 1rem; font-size: 1.1rem; color: #8D6E63; border-bottom: 1px solid #FDF5E6; padding-bottom: 0.5rem;">Pricing Details (Optional)</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem;">
                        <div class="form-group">
                            <label>Hot (8oz) Price</label>
                            <input type="number" step="0.01" name="hot_8oz" value="<?php echo $item ? $item['hot_8oz'] : ''; ?>" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Hot (12oz) Price</label>
                            <input type="number" step="0.01" name="hot_12oz" value="<?php echo $item ? $item['hot_12oz'] : ''; ?>" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Iced (12oz) Price</label>
                            <input type="number" step="0.01" name="iced_12oz" value="<?php echo $item ? $item['iced_12oz'] : ''; ?>" placeholder="0.00">
                        </div>
                        <div class="form-group">
                            <label>Iced (16oz) Price</label>
                            <input type="number" step="0.01" name="iced_16oz" value="<?php echo $item ? $item['iced_16oz'] : ''; ?>" placeholder="0.00">
                        </div>
                    </div>

                    <div style="margin-top: 3rem; text-align: right;">
                        <button type="submit" class="admin-btn admin-btn-primary" style="padding: 1rem 3rem;">
                            <?php echo $id ? 'Update Item' : 'Create Item'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>