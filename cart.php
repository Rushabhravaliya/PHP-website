<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=cart.php");
    exit();
}

// Handle cart updates/removals
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action'])) {
    $item_id = $_POST['item_id'] ?? '';
    
    if ($_POST['action'] === 'remove') {
        foreach ($_SESSION['cart'] as $k => $item) {
            if ($item['id'] == $item_id) {
                unset($_SESSION['cart'][$k]);
                break;
            }
        }
    } elseif ($_POST['action'] === 'update_qty') {
        $qty = intval($_POST['quantity']);
        if ($qty > 0) {
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $item_id) {
                    $item['quantity'] = $qty;
                    break;
                }
            }
        }
    }
    
    // Reindex array
    $_SESSION['cart'] = array_values($_SESSION['cart'] ?? []);
    header("Location: cart.php");
    exit();
}

$cart_items = $_SESSION['cart'] ?? [];
$subtotal = 0;
foreach ($cart_items as $item) {
    if (isset($item['price'], $item['quantity'])) {
        $subtotal += floatval($item['price']) * intval($item['quantity']);
    }
}
$tax = $subtotal * 0.05;
$total = $subtotal + $tax;

$extra_css = "
<style>
/* Cart Specific styles */
.cart-header {
    text-align: center;
    padding: 4rem 0 2rem;
    border-bottom: 1px solid var(--glass-border);
    margin-bottom: 4rem;
}

.cart-title {
    font-size: 3rem;
    font-family: 'Outfit', sans-serif;
    font-weight: 800;
    margin-bottom: 1rem;
    letter-spacing: -1px;
}

.cart-subtitle {
    color: var(--color-text-muted);
    font-size: 1.1rem;
}

.cart-layout {
    display: grid;
    grid-template-columns: 1fr 400px;
    gap: 4rem;
    padding-bottom: 6rem;
}

/* Line Items */
.cart-items {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

.cart-item {
    display: grid;
    grid-template-columns: 120px 1fr auto;
    gap: 2rem;
    padding-bottom: 2rem;
    border-bottom: 1px dashed rgba(255, 255, 255, 0.1);
    align-items: center;
}

.cart-item-image {
    width: 120px;
    height: 120px;
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
}

.cart-item-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle, var(--color-primary-glow) 0%, transparent 60%);
    opacity: 0.2;
}

.cart-item-details {
    display: flex;
    flex-direction: column;
}

.item-brand {
    font-size: 0.8rem;
    color: var(--color-primary);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 1px;
    margin-bottom: 0.25rem;
}

.item-name {
    font-size: 1.25rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.item-specs {
    color: var(--color-text-muted);
    font-size: 0.9rem;
    margin-bottom: 1rem;
}

.item-actions {
    display: flex;
    align-items: center;
    gap: 1.5rem;
}

.qty-controls {
    display: flex;
    align-items: center;
    background: rgba(0,0,0,0.3);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-md);
    padding: 0.25rem;
}

.qty-btn {
    background: transparent;
    border: none;
    color: var(--color-text);
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border-radius: 4px;
    transition: var(--transition);
}

.qty-btn:hover {
    background: rgba(255,255,255,0.1);
    color: var(--color-primary);
}

.qty-input {
    width: 40px;
    text-align: center;
    background: transparent;
    border: none;
    color: var(--color-text);
    font-weight: 600;
    font-size: 1rem;
    outline: none;
}

.remove-btn {
    background: transparent;
    border: none;
    color: var(--color-text-muted);
    font-size: 0.9rem;
    cursor: pointer;
    transition: var(--transition);
    display: flex;
    align-items: center;
    gap: 0.25rem;
}

.remove-btn:hover {
    color: #ef4444; /* red */
}

.item-price-total {
    font-size: 1.5rem;
    font-weight: 800;
    text-align: right;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.original-price {
    font-size: 1rem;
    color: var(--color-text-muted);
    text-decoration: line-through;
    font-weight: 400;
}

/* Order Summary */
.order-summary {
    background: var(--glass-bg);
    backdrop-filter: blur(12px);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 2.5rem;
    height: fit-content;
    position: sticky;
    top: 100px;
}

.summary-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--glass-border);
}

.summary-row {
    display: flex;
    justify-content: space-between;
    margin-bottom: 1rem;
    color: var(--color-text-muted);
    font-size: 1.1rem;
}

.summary-row.total {
    color: var(--color-text);
    font-size: 1.5rem;
    font-weight: 800;
    margin-top: 1.5rem;
    padding-top: 1.5rem;
    border-top: 1px solid var(--glass-border);
}

.total-amount {
    color: var(--color-primary);
    text-shadow: 0 0 15px rgba(6, 182, 212, 0.4);
}

.promo-code {
    margin: 2rem 0;
    display: flex;
    gap: 0.5rem;
}

.promo-input {
    flex: 1;
    background: rgba(0,0,0,0.3);
    border: 1px solid var(--glass-border);
    padding: 0.75rem 1rem;
    border-radius: var(--radius-md);
    color: var(--color-text);
    outline: none;
    font-family: inherit;
    transition: var(--transition);
}

.promo-input:focus {
    border-color: var(--color-primary);
    box-shadow: 0 0 10px rgba(6, 182, 212, 0.2);
}

/* 3D Checkout Button */
.checkout-btn {
    width: 100%;
    background: var(--color-primary);
    color: #000;
    border: none;
    padding: 1.25rem;
    font-size: 1.1rem;
    font-weight: 800;
    border-radius: var(--radius-md);
    cursor: pointer;
    position: relative;
    transform-style: preserve-3d;
    transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 
        0 8px 0 #048298, /* Darker cyan for 3D effect */
        0 15px 25px rgba(6, 182, 212, 0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-top: 1rem;
}

.checkout-btn:active {
    transform: translateY(8px);
    box-shadow: 
        0 0 0 #048298, 
        0 5px 10px rgba(6, 182, 212, 0.4);
}

.checkout-btn:hover {
    background: #08cbe8; /* Lighter cyan */
    box-shadow: 
        0 8px 0 #048298, 
        0 20px 40px rgba(6, 182, 212, 0.6);
}

.secure-checkout {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    color: var(--color-text-muted);
    font-size: 0.85rem;
    margin-top: 1.5rem;
}

@media (max-width: 992px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }
    .order-summary {
        position: static;
    }
}

@media (max-width: 576px) {
    .cart-item {
        grid-template-columns: 80px 1fr;
        grid-template-rows: auto auto;
    }
    .item-price-total {
        grid-column: 1 / -1;
        text-align: left;
        flex-direction: row;
        align-items: center;
        gap: 1rem;
        margin-top: 1rem;
    }
    .cart-item-image {
        width: 80px;
        height: 80px;
    }
}
</style>
";

include 'header.php'; 
?>

<main class="container">
    <div class="cart-header">
        <h1 class="cart-title">Your Cart</h1>
        <p class="cart-subtitle">Review your gear before checking out.</p>
    </div>

    <div class="cart-layout">
        <?php if (empty($cart_items)): ?>
            <div class="cart-empty" style="text-align: center; padding: 4rem; grid-column: 1/-1;">
                <h2>Your cart is empty.</h2>
                <a href="products.php" style="color: var(--color-primary); margin-top: 1rem; display: inline-block;">Continue Shopping</a>
            </div>
        <?php else: ?>
            <!-- Cart Items -->
            <div class="cart-items">
                <?php foreach ($cart_items as $item): ?>
                    <div class="cart-item">
                        <div class="cart-item-image" style="background-image: url('<?= htmlspecialchars($item['image'] ?? 'images/placeholder.png') ?>');"></div>
                        <div class="cart-item-details">
                            <span class="item-brand"><?= htmlspecialchars($item['category'] ?? 'Uncategorized') ?></span>
                            <h3 class="item-name"><?= htmlspecialchars($item['name'] ?? 'Product') ?></h3>
                            <div class="item-actions">
                                <form method="POST" action="cart.php" style="display:inline-block;">
                                    <input type="hidden" name="action" value="update_qty">
                                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['id'] ?? '') ?>">
                                    <div class="qty-controls">
                                        <button type="button" class="qty-btn" onclick="this.parentNode.querySelector('input[type=number]').stepDown(); this.form.submit();">-</button>
                                        <input type="number" class="qty-input" name="quantity" value="<?= intval($item['quantity'] ?? 1) ?>" min="1" onchange="this.form.submit();">
                                        <button type="button" class="qty-btn" onclick="this.parentNode.querySelector('input[type=number]').stepUp(); this.form.submit();">+</button>
                                    </div>
                                </form>
                                <form method="POST" action="cart.php" style="display:inline-block;">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="item_id" value="<?= htmlspecialchars($item['id'] ?? '') ?>">
                                    <button type="submit" class="remove-btn"><i class="ph ph-trash"></i> Remove</button>
                                </form>
                            </div>
                        </div>
                        <div class="item-price-total">
                            <span>₹<?= number_format((floatval($item['price'] ?? 0)) * intval($item['quantity'] ?? 1), 2) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Order Summary -->
            <div class="order-summary">
                <h2 class="summary-title">Summary</h2>
                
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>₹<?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="summary-row">
                    <span>Standard Shipping</span>
                    <span>Free</span>
                </div>
                <div class="summary-row">
                    <span>Estimated Tax (5%)</span>
                    <span>₹<?= number_format($tax, 2) ?></span>
                </div>

                <div class="summary-row total">
                    <span>Total</span>
                    <span class="total-amount">₹<?= number_format($total, 2) ?></span>
                </div>

                <button class="checkout-btn" onclick="alert('Thank you for buying our products!')">
                    <span>Proceed to Checkout</span> <i class="ph ph-arrow-right"></i>
                </button>
                
                <div class="secure-checkout">
                    <i class="ph ph-lock-key"></i> Secure Encrypted Checkout
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'footer.php'; ?>
