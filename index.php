<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

// Fetch data ONLY if logged in
$packages = [];
$menu_data = [];
$categories = [
    'coffee_based' => 'Coffee Based',
    'non_coffee' => 'Non-Coffee Based',
    'fruit_soda' => 'Fruit Soda (16 oz)',
    'add_ons' => 'Add-ons'
];

if (isLoggedIn() && !isAdmin()) {
    // Fetch packages
    $stmt = $pdo->query("SELECT * FROM packages ORDER BY price ASC");
    $packages = $stmt->fetchAll();

    // Fetch menu items by category
    foreach ($categories as $key => $label) {
        $stmt = $pdo->prepare("SELECT * FROM menu_items WHERE category = ? ORDER BY name ASC");
        $stmt->execute([$key]);
        $menu_data[$key] = $stmt->fetchAll();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Common Ground - Where Every Cup Connects</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Common Ground</a>
            <ul>
                <?php if (isLoggedIn()): ?>
                    <?php if (isAdmin()): ?>
                        <li><a href="admin/dashboard.php">Admin Panel</a></li>
                    <?php else: ?>
                        <li><a href="cart.php">Cart (<span id="cart-count"><?php echo getCartCount(); ?></span>)</a></li>
                        <li><a href="dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content" style="max-width: 800px; margin: 0 auto; animation: fadeInUp 1.2s ease-out;">
            <h1 style="font-size: 5rem; margin-bottom: 1.5rem; text-shadow: 2px 2px 15px rgba(0,0,0,0.4);">Common Ground</h1>
            <p style="font-size: 1.8rem; font-family: 'Playfair Display', serif; font-style: italic; opacity: 0.9;">Where Every Cup Connects.</p>
            <br><br>
            <?php if (!isLoggedIn()): ?>
                <a href="login.php" class="btn" style="background: var(--gold); border-color: var(--gold); color: var(--primary-brown); font-weight: 700; padding: 1.2rem 3rem;">Start Your Coffee Journey</a>
            <?php endif; ?>
        </div>
    </section>

    <div class="container">
        <?php if (isset($_SESSION['success_msg'])): ?>
            <div class="alert alert-success">
                <?php 
                    echo $_SESSION['success_msg']; 
                    unset($_SESSION['success_msg']);
                ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (isLoggedIn() && !isAdmin()): ?>
        <!-- Event Packages Section -->
        <div class="container" id="packages">
            <h2 class="section-title">Exclusive Event Packages</h2>
            <div class="packages-grid">
                <?php foreach ($packages as $pkg): ?>
                <div class="package-card <?php echo !$pkg['is_available'] ? 'unavailable' : ''; ?>">
                    <div class="card-icon" style="font-size: 3rem; margin-bottom: 1rem;">☕</div>
                    <h3><?php echo $pkg['name']; ?></h3>
                    <?php if (!$pkg['is_available']): ?>
                        <span class="badge badge-cancelled" style="margin-bottom: 1rem;">Temporarily Unavailable</span>
                    <?php endif; ?>
                    <span class="package-price"><?php echo formatPrice($pkg['price']); ?></span>
                    <ul class="package-details">
                        <li><strong><?php echo $pkg['cups']; ?></strong> Premium Cups</li>
                        <li><strong><?php echo $pkg['coffee_based']; ?></strong> Coffee-Based Selections</li>
                        <li><strong><?php echo $pkg['non_coffee']; ?></strong> Non-Coffee Options</li>
                        <li><strong><?php echo $pkg['fruit_soda']; ?></strong> Refreshing Fruit Sodas</li>
                        <li>3 Hours of Professional Service</li>
                    </ul>
                    <?php if ($pkg['is_available']): ?>
                        <form method="POST">
                            <input type="hidden" name="item_id" value="<?php echo $pkg['id']; ?>">
                            <input type="hidden" name="item_type" value="package">
                            <input type="hidden" name="item_name" value="<?php echo $pkg['name']; ?>">
                            <input type="hidden" name="price" value="<?php echo $pkg['price']; ?>">
                            <button type="submit" name="add_to_cart" class="btn" style="width:100%">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <button class="btn" style="width:100%; background: #ccc; border-color: #ccc; cursor: not-allowed;" disabled>Sold Out</button>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Menu Section -->
        <section class="menu-section" id="menu">
            <div class="container">
                <h2 class="section-title">Crafted Beverages</h2>
                <div class="menu-grid">
                    <?php foreach ($categories as $key => $label): ?>
                    <div class="menu-category">
                        <h3><?php echo $label; ?></h3>
                        <div class="menu-items-list">
                            <?php foreach ($menu_data[$key] as $item): ?>
                            <div class="menu-item <?php echo !$item['is_available'] ? 'unavailable' : ''; ?>" style="<?php echo !$item['is_available'] ? 'opacity: 0.5;' : ''; ?>">
                                <div class="item-info">
                                    <span class="item-name"><?php echo $item['name']; ?></span>
                                    <?php if (!$item['is_available']): ?>
                                        <span class="badge badge-cancelled" style="font-size: 0.6rem; padding: 0.2rem 0.5rem; margin-left: 10px;">Sold Out</span>
                                    <?php endif; ?>
                                </div>
                                <div class="item-actions">
                                    <?php if ($item['is_available']): ?>
                                        <form method="POST" class="add-to-cart-form">
                                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                            <input type="hidden" name="item_type" value="menu_item">
                                            <input type="hidden" name="item_name" value="<?php echo $item['name']; ?>">
                                            
                                            <?php if ($key === 'fruit_soda'): ?>
                                                <input type="hidden" name="size" value="Iced 16oz">
                                                <input type="hidden" name="price" value="<?php echo $item['iced_16oz']; ?>">
                                                <span class="price-label" style="color: var(--gold); font-weight: 700; margin-right: 10px;"><?php echo formatPrice($item['iced_16oz']); ?></span>
                                            <?php elseif ($key === 'add_ons'): ?>
                                                <input type="hidden" name="price" value="<?php echo $item['hot_8oz']; ?>">
                                                <span class="price-label" style="color: var(--gold); font-weight: 700; margin-right: 10px;"><?php echo formatPrice($item['hot_8oz']); ?></span>
                                            <?php else: ?>
                                                <select name="size_price" required onchange="this.form.price.value = this.options[this.selectedIndex].getAttribute('data-price'); this.form.size.value = this.options[this.selectedIndex].getAttribute('data-size');">
                                                    <option value="" disabled selected>Size</option>
                                                    <?php if ($item['hot_8oz']): ?>
                                                        <option value="<?php echo $item['hot_8oz']; ?>" data-price="<?php echo $item['hot_8oz']; ?>" data-size="8oz">8oz - <?php echo formatPrice($item['hot_8oz']); ?></option>
                                                    <?php endif; ?>
                                                    <?php if ($item['hot_12oz']): ?>
                                                        <option value="<?php echo $item['hot_12oz']; ?>" data-price="<?php echo $item['hot_12oz']; ?>" data-size="12oz">12oz - <?php echo formatPrice($item['hot_12oz']); ?></option>
                                                    <?php endif; ?>
                                                    <?php if ($item['iced_12oz']): ?>
                                                        <option value="<?php echo $item['iced_12oz']; ?>" data-price="<?php echo $item['iced_12oz']; ?>" data-size="Iced 12oz">Iced 12oz - <?php echo formatPrice($item['iced_12oz']); ?></option>
                                                    <?php endif; ?>
                                                    <?php if ($item['iced_16oz']): ?>
                                                        <option value="<?php echo $item['iced_16oz']; ?>" data-price="<?php echo $item['iced_16oz']; ?>" data-size="Iced 16oz">Iced 16oz - <?php echo formatPrice($item['iced_16oz']); ?></option>
                                                    <?php endif; ?>
                                                </select>
                                                <input type="hidden" name="price" value="">
                                                <input type="hidden" name="size" value="">
                                            <?php endif; ?>
                                            <button type="submit" name="add_to_cart" class="btn-sm" style="padding: 5px 15px; border-radius: 20px; border: none; background: var(--gold); color: var(--primary-brown); font-weight: 700; cursor: pointer; transition: var(--transition);">Add</button>
                                        </form>
                                    <?php else: ?>
                                        <span style="color: #888; font-size: 0.8rem; font-style: italic;">Not Available</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <footer class="footer">
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Common Ground. All Rights Reserved.</p>
            <p>Lucena City, Quezon | 0917 927 0547</p>
        </div>
    </footer>

    <!-- Toast Notification Container -->
    <div id="toast-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartForms = document.querySelectorAll('form');
        
        cartForms.forEach(form => {
            if (form.querySelector('button[name="add_to_cart"]')) {
                form.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    const formData = new FormData(this);
                    formData.append('add_to_cart', '1'); // Keep compatibility if needed

                    fetch('ajax/add_to_cart.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update cart count
                            document.getElementById('cart-count').textContent = data.cart_count;
                            
                            // Show toast
                            showToast(data.message, 'success');
                        } else {
                            showToast(data.message, 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showToast('Something went wrong. Please try again.', 'error');
                    });
                });
            }
        });

        function showToast(message, type) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            
            toast.style.padding = '1rem 2rem';
            toast.style.marginBottom = '10px';
            toast.style.borderRadius = '12px';
            toast.style.color = 'white';
            toast.style.fontWeight = '600';
            toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.2)';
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
