<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || isAdmin()) {
    redirect('index.php');
}

// Handle cart updates
if (isset($_POST['update_cart'])) {
    foreach ($_POST['quantity'] as $key => $qty) {
        if ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        } else {
            $_SESSION['cart'][$key]['quantity'] = $qty;
        }
    }
    $_SESSION['success_msg'] = "Cart updated!";
}

if (isset($_GET['remove'])) {
    $key = $_GET['remove'];
    unset($_SESSION['cart'][$key]);
    $_SESSION['success_msg'] = "Item removed!";
    redirect('cart.php');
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
    <title>Your Cart - Common Ground</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Common Ground</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="cart.php">Cart (<span id="cart-count"><?php echo getCartCount(); ?></span>)</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title" style="font-size: 3.5rem; margin-bottom: 2rem;">Your Coffee Selection</h2>
        
        <div id="cart-container">
            <?php if (empty($_SESSION['cart'])): ?>
                <div style="text-align:center; padding: 5rem 2rem; background: white; border-radius: 20px; box-shadow: var(--soft-shadow); color: var(--text-color);">
                    <div style="font-size: 5rem; margin-bottom: 1.5rem;">☕</div>
                    <h3 style="font-size: 1.8rem; margin-bottom: 1rem;">Your cart is empty.</h3>
                    <p style="opacity: 0.7; margin-bottom: 2rem;">It seems you haven't selected any coffee yet. Our menu is waiting!</p>
                    <a href="index.php" class="btn">Browse Our Menu</a>
                </div>
            <?php else: ?>
                <div class="dashboard-card" style="padding: 0; overflow: hidden; border-radius: 20px;">
                    <table class="cart-table" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th style="border-top-left-radius: 20px;">Item Description</th>
                                <th>Size</th>
                                <th>Unit Price</th>
                                <th>Quantity</th>
                                <th>Subtotal</th>
                                <th style="border-top-right-radius: 20px; text-align: center;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['cart'] as $key => $item): ?>
                            <tr data-key="<?php echo $key; ?>">
                                <td style="font-weight: 600; padding: 2rem 1.5rem;"><?php echo $item['item_name']; ?></td>
                                <td style="opacity: 0.8;"><?php echo $item['size'] ?? 'Standard'; ?></td>
                                <td style="font-weight: 600;"><?php echo formatPrice($item['price']); ?></td>
                                <td>
                                    <input type="number" class="quantity-input" value="<?php echo $item['quantity']; ?>" min="1" style="width: 70px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 8px; text-align: center; color: var(--text-color); background: white;">
                                </td>
                                <td class="item-subtotal" style="font-weight: 700; color: var(--primary-brown);"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                                <td style="text-align: center;">
                                    <button type="button" class="remove-item-btn" style="background: none; border: none; color: #e74c3c; cursor: pointer; font-weight: 600; font-size: 0.9rem; transition: var(--transition);">Remove Item</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="display: flex; justify-content: flex-end; align-items: flex-start; margin-top: 3rem;">
                    <div class="cart-summary" style="padding: 2.5rem; border-radius: 20px; box-shadow: var(--hover-shadow); width: 100%; max-width: 450px; border-top: 5px solid var(--gold); background: white;">
                        <h3 style="font-size: 1.8rem; margin-bottom: 2rem;">Order Total</h3>
                        <div class="summary-row" style="margin-bottom: 1rem; opacity: 0.8; display: flex; justify-content: space-between;">
                            <span>Total Items:</span>
                            <span id="summary-count"><?php echo getCartCount(); ?></span>
                        </div>
                        <div class="summary-row total" style="border-top: 1px solid #eee; padding-top: 1.5rem; margin-top: 1.5rem; color: var(--primary-brown); font-size: 2rem; display: flex; justify-content: space-between;">
                            <span>Grand Total</span>
                            <span id="grand-total"><?php echo formatPrice(getCartTotal()); ?></span>
                        </div>
                        <br><br>
                        <a href="checkout.php" class="btn" style="width: 100%; text-align: center; background: var(--gold); border-color: var(--gold); color: var(--primary-brown); font-weight: 700; padding: 1.2rem;">Complete Purchase</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const cartContainer = document.getElementById('cart-container');

        cartContainer.addEventListener('change', function(e) {
            if (e.target.classList.contains('quantity-input')) {
                const input = e.target;
                const row = input.closest('tr');
                const key = row.getAttribute('data-key');
                const quantity = input.value;

                updateQuantity(key, quantity, row);
            }
        });

        cartContainer.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item-btn')) {
                const btn = e.target;
                const row = btn.closest('tr');
                const key = row.getAttribute('data-key');

                removeItem(key, row);
            }
        });

        function updateQuantity(key, quantity, row) {
            const formData = new FormData();
            formData.append('action', 'update_quantity');
            formData.append('cart_key', key);
            formData.append('quantity', quantity);

            fetch('ajax/cart_actions.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    row.querySelector('.item-subtotal').textContent = data.subtotal;
                    document.getElementById('grand-total').textContent = data.grand_total;
                    document.getElementById('cart-count').textContent = data.cart_count;
                    document.getElementById('summary-count').textContent = data.cart_count;
                    showToast('Quantity updated!', 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => showToast('Failed to update quantity.', 'error'));
        }

        function removeItem(key, row) {
            if (!confirm('Are you sure you want to remove this item?')) return;

            const formData = new FormData();
            formData.append('action', 'remove_item');
            formData.append('cart_key', key);

            fetch('ajax/cart_actions.php', {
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
                        document.getElementById('grand-total').textContent = data.grand_total;
                        document.getElementById('cart-count').textContent = data.cart_count;
                        document.getElementById('summary-count').textContent = data.cart_count;

                        if (data.cart_empty) {
                            location.reload(); // Simplest way to show the "empty cart" state
                        }
                    }, 500);
                    
                    showToast(data.message, 'success');
                } else {
                    showToast(data.message, 'error');
                }
            })
            .catch(error => showToast('Failed to remove item.', 'error'));
        }

        function showToast(message, type) {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            toast.style.padding = '1rem 2rem';
            toast.style.marginBottom = '10px';
            toast.style.borderRadius = '12px';
            toast.style.color = 'white';
            toast.style.fontWeight = '600';
            toast.style.boxShadow = '0 10px 30px rgba(0,0,0,0.1)';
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
    </div>
</body>
</html>
