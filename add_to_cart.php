<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product_id = $_POST['product_id'] ?? '';
    $product_name = $_POST['product_name'] ?? '';
    $product_price = $_POST['product_price'] ?? 0;
    $product_image = $_POST['product_image'] ?? '';
    $product_category = $_POST['product_category'] ?? '';

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $item_exists = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] += 1;
            $item_exists = true;
            break;
        }
    }

    if (!$item_exists) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product_name,
            'price' => floatval(str_replace(['₹', ','], '', $product_price)),
            'image' => $product_image,
            'category' => $product_category,
            'quantity' => 1
        ];
    }

    // Redirect back to the referring page
    $redirect_url = $_SERVER['HTTP_REFERER'] ?? 'products.php';
    
    // If it's a "Buy Now" action, redirect straight to cart instead
    if (isset($_POST['action']) && $_POST['action'] === 'buy_now') {
        $redirect_url = 'cart.php';
    }

    header("Location: " . $redirect_url);
    exit();
}
?>
