<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isAdmin()) {
    redirect('../login.php');
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pkg = null;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([$id]);
    $pkg = $stmt->fetch();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $cups = $_POST['cups'];
    $coffee_based = $_POST['coffee_based'];
    $non_coffee = $_POST['non_coffee'];
    $fruit_soda = $_POST['fruit_soda'];

    if ($id) {
        $stmt = $pdo->prepare("UPDATE packages SET name = ?, price = ?, cups = ?, coffee_based = ?, non_coffee = ?, fruit_soda = ? WHERE id = ?");
        $stmt->execute([$name, $price, $cups, $coffee_based, $non_coffee, $fruit_soda, $id]);
        $_SESSION['success_msg'] = "Package updated!";
    } else {
        $stmt = $pdo->prepare("INSERT INTO packages (name, price, cups, coffee_based, non_coffee, fruit_soda) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $cups, $coffee_based, $non_coffee, $fruit_soda]);
        $_SESSION['success_msg'] = "New package added!";
    }
    redirect('manage_packages.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $id ? 'Edit' : 'Add'; ?> Package - Admin Panel</title>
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
                <li><a href="manage_packages.php" class="active">🎁 Packages</a></li>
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
                <h2><?php echo $id ? 'Edit Package' : 'Add New Package'; ?></h2>
                <div style="display: flex; align-items: center; gap: 1.5rem;">
                    <a href="manage_packages.php" class="admin-btn admin-btn-outline" style="border-color: #FDF5E6; color: #FDF5E6;">← Back</a>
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
                            <label>Package Name</label>
                            <input type="text" name="name" value="<?php echo $pkg ? htmlspecialchars($pkg['name']) : ''; ?>" required placeholder="e.g. Bronze Package">
                        </div>
                        <div class="form-group">
                            <label>Package Price (₱)</label>
                            <input type="number" step="0.01" name="price" value="<?php echo $pkg ? $pkg['price'] : ''; ?>" required placeholder="0.00">
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 1.5rem;">
                        <div class="form-group">
                            <label>Number of Cups</label>
                            <input type="number" name="cups" value="<?php echo $pkg ? $pkg['cups'] : ''; ?>" required placeholder="e.g. 50">
                        </div>
                    </div>

                    <h3 style="margin: 2rem 0 1rem; font-size: 1.1rem; color: #8D6E63; border-bottom: 1px solid #FDF5E6; padding-bottom: 0.5rem;">Service Inclusions</h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1.5rem;">
                        <div class="form-group">
                            <label>☕ Coffee Based (e.g. 3 kinds)</label>
                            <input type="text" name="coffee_based" value="<?php echo $pkg ? htmlspecialchars($pkg['coffee_based']) : ''; ?>" required placeholder="e.g. 3 kinds">
                        </div>
                        <div class="form-group">
                            <label>🥛 Non-Coffee (e.g. 2 kinds)</label>
                            <input type="text" name="non_coffee" value="<?php echo $pkg ? htmlspecialchars($pkg['non_coffee']) : ''; ?>" required placeholder="e.g. 2 kinds">
                        </div>
                        <div class="form-group">
                            <label>🥤 Fruit Soda (e.g. 2 kinds)</label>
                            <input type="text" name="fruit_soda" value="<?php echo $pkg ? htmlspecialchars($pkg['fruit_soda']) : ''; ?>" required placeholder="e.g. 2 kinds">
                        </div>
                    </div>

                    <div style="margin-top: 3rem; text-align: right;">
                        <button type="submit" class="admin-btn admin-btn-primary" style="padding: 1rem 3rem;">
                            <?php echo $id ? 'Update Package' : 'Create Package'; ?>
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>