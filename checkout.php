<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn() || isAdmin()) {
    redirect('index.php');
}

if (empty($_SESSION['cart'])) {
    redirect('cart.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Common Ground</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <nav>
            <a href="index.php" class="logo">Common Ground</a>
            <ul>
                <li><a href="index.php">Home</a></li>
                <?php if (isLoggedIn()): ?>
                    <li><a href="cart.php">Cart (<?php echo getCartCount(); ?>)</a></li>
                    <li><a href="dashboard.php">Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h2 class="section-title">Checkout</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1.2fr; gap: 3rem;">
            <div class="dashboard-card">
                <h3 style="color: var(--primary-brown); margin-bottom: 2rem;">Delivery Information</h3>
                <form id="checkout-form">
                    <div class="form-group" style="margin-top: 1.5rem;">
                        <label style="color: var(--primary-brown); font-weight: 700;">Delivery Address</label>
                        <textarea name="address" required style="width: 100%; height: 120px; padding: 1rem; border: 1px solid #ddd; border-radius: 12px; font-family: inherit; font-size: 1rem;"></textarea>
                    </div>
                    <div class="form-group">
                        <label style="color: var(--primary-brown); font-weight: 700;">Phone Number</label>
                        <input type="text" name="phone" required placeholder="09XX XXX XXXX" style="width: 100%; padding: 1rem; border: 1px solid #ddd; border-radius: 12px; font-size: 1rem;">
                    </div>
                    <br>
                    <button type="submit" id="place-order-btn" class="btn" style="width: 100%; padding: 1.2rem; background: var(--gold); border-color: var(--gold); color: var(--primary-brown); font-weight: 700;">Place Order (<?php echo formatPrice(getCartTotal()); ?>)</button>
                </form>
            </div>

            <div class="dashboard-card" style="padding: 0; overflow: hidden;">
                <h3 style="color: var(--primary-brown); padding: 2.5rem 2.5rem 1rem;">Order Summary</h3>
                <table class="cart-table" style="margin-bottom: 0;">
                    <thead>
                        <tr>
                            <th style="padding-left: 2.5rem;">Item</th>
                            <th>Qty</th>
                            <th style="padding-right: 2.5rem; text-align: right;">Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $item): ?>
                        <tr>
                            <td style="padding-left: 2.5rem; font-weight: 600;">
                                <?php echo $item['item_name']; ?>
                                <?php if ($item['size']): ?><br><small style="opacity: 0.7;"><?php echo $item['size']; ?></small><?php endif; ?>
                            </td>
                            <td style="font-weight: 600;"><?php echo $item['quantity']; ?></td>
                            <td style="padding-right: 2.5rem; text-align: right; font-weight: 700; color: var(--primary-brown);"><?php echo formatPrice($item['price'] * $item['quantity']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2" style="padding: 2.5rem; font-weight: 800; font-size: 1.5rem; color: var(--text-color);">Grand Total</td>
                            <td style="padding: 2.5rem; text-align: right; font-weight: 800; font-size: 1.5rem; color: var(--primary-brown);">
                                <?php echo formatPrice(getCartTotal()); ?>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" style="position: fixed; bottom: 30px; right: 30px; z-index: 9999;"></div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const checkoutForm = document.getElementById('checkout-form');
        const placeOrderBtn = document.getElementById('place-order-btn');

        if (checkoutForm) {
            checkoutForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                
                // Disable button and show loading
                placeOrderBtn.disabled = true;
                placeOrderBtn.style.opacity = '0.7';
                placeOrderBtn.textContent = 'Processing Order...';

                fetch('ajax/place_order.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, 'success');
                        // Redirect to dashboard after a short delay
                        setTimeout(() => {
                            window.location.href = data.redirect;
                        }, 2000);
                    } else {
                        showToast(data.message, 'error');
                        placeOrderBtn.disabled = false;
                        placeOrderBtn.style.opacity = '1';
                        placeOrderBtn.textContent = 'Place Order (<?php echo formatPrice(getCartTotal()); ?>)';
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Something went wrong. Please try again.', 'error');
                    placeOrderBtn.disabled = false;
                    placeOrderBtn.style.opacity = '1';
                    placeOrderBtn.textContent = 'Place Order (<?php echo formatPrice(getCartTotal()); ?>)';
                });
            });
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
</body>
</html>
