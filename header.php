<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Function to determine active menu item
function isActive($page) {
    $current_page = basename($_SERVER['PHP_SELF']);
    return ($current_page == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otaku Nation | Anime Clothing</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    
    <!-- Phosphor Icons for modern sleek icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
    
    <!-- Allow page-specific styles -->
    <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>

    <header class="site-header">
        <div class="container">
            <a href="index.php" class="logo" style="text-transform: uppercase; font-family: 'Outfit', sans-serif; letter-spacing: 2px;">
                OTAKU NATION
            </a>
            
            <nav class="nav-links">
                <a href="home.php" class="<?= isActive('home.php') ?>">Home</a>
                <a href="products.php" class="<?= isActive('products.php') ?>">Shop</a>
                <a href="about.php" class="<?= isActive('about.php') ?>">About</a>
            </nav>
            
            <div class="header-actions">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="profile.php" class="icon-btn profile-btn" title="Profile"><i class="ph ph-user"></i></a>
                <?php else: ?>
                    <a href="login.php" class="icon-btn login-btn" title="Login" style="font-size: 0.9rem; text-decoration: none; color: var(--color-text); font-weight: bold; border: 1px solid var(--glass-border); padding: 0.5rem 1rem; border-radius: var(--radius-md);">Login</a>
                <?php endif; ?>
                <a href="cart.php" class="icon-btn cart-btn">
                    <i class="ph ph-shopping-cart-simple"></i>
                </a>
            </div>
        </div>
    </header>
