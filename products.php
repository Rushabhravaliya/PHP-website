<?php 
$extra_css = "
<style>
.plp-header {
    padding: 3rem 0;
    border-bottom: 1px solid var(--glass-border);
    margin-bottom: 2rem;
}
.plp-title {
    font-size: 2.5rem;
    font-family: 'Outfit', sans-serif;
    font-weight: 800;
    margin-bottom: 0.5rem;
    letter-spacing: -1px;
}
.plp-subtitle {
    color: var(--color-text-muted);
    font-size: 1.1rem;
}
.plp-layout {
    display: block;
    padding-bottom: 4rem;
}
.products-top-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    background: rgba(255,255,255,0.02);
    padding: 1rem 1.5rem;
    border-radius: var(--radius-md);
    border: 1px solid var(--glass-border);
}
.plp-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
}
.product-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    transition: var(--transition);
    position: relative;
    display: flex;
    flex-direction: column;
}
.product-card:hover {
    transform: translateY(-5px);
    border-color: rgba(6,182,212,0.25);
    box-shadow: 0 12px 30px rgba(0,0,0,0.3);
}
.product-image {
    width: 100%;
    aspect-ratio: 1;
    background: rgba(255,255,255,0.03);
    border-radius: var(--radius-md);
    margin-bottom: 1.25rem;
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
    display: block;
}
.product-image::after {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle, var(--color-primary-glow) 0%, transparent 60%);
    opacity: 0;
    transition: var(--transition);
}
.product-card:hover .product-image::after { opacity: 0.4; }
.product-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}
.product-category {
    font-size: 0.72rem;
    color: var(--color-primary);
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    font-weight: 600;
}
.product-title {
    font-size: 1.05rem;
    font-weight: 600;
    margin-bottom: 0.5rem;
    color: var(--color-text);
}
.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
    padding-top: 1rem;
    border-top: 1px dashed rgba(255,255,255,0.1);
}
.product-price {
    font-size: 1.3rem;
    font-weight: 800;
    color: #fff;
}
.action-buttons {
    display: flex;
    align-items: center;
    gap: 0.6rem;
}
.add-to-cart-btn {
    background: rgba(255,255,255,0.05);
    color: var(--color-text);
    border: 1px solid var(--glass-border);
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    font-size: 1.2rem;
    flex-shrink: 0;
}
.add-to-cart-btn:hover {
    background: rgba(6,182,212,0.15);
    border-color: var(--color-primary);
    color: var(--color-primary);
}
.buy-now-btn {
    background: var(--color-primary);
    color: #000;
    border: none;
    height: 40px;
    padding: 0 1.1rem;
    border-radius: var(--radius-full);
    font-weight: 800;
    font-size: 0.82rem;
    cursor: pointer;
    transition: var(--transition);
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
}
.buy-now-btn:hover {
    background: #fff;
    box-shadow: 0 0 15px var(--color-primary-glow);
    transform: translateY(-2px);
}
</style>
";

include 'header.php'; 

// Product data array — single source of truth for the grid
$products = [
    ['img'=>'anime_jacket.png',   'cat'=>'Outerwear',   'name'=>'Akatsuki Shell Jacket',      'price'=>'₹24,999'],
    ['img'=>'anime_sneakers.png', 'cat'=>'Footwear',    'name'=>'Tokyo Street Runners',        'price'=>'₹19,999'],
    ['img'=>'anime_pants.png',    'cat'=>'Bottoms',     'name'=>'Shinobi Cargo Pants',         'price'=>'₹14,999'],
    ['img'=>'anime_tee.png',      'cat'=>'Tops',        'name'=>'Shinigami Oversized Tee',     'price'=>'₹4,999'],
    ['img'=>'anime_bag.png',      'cat'=>'Accessories', 'name'=>'Stealth Commuter Pack',       'price'=>'₹11,999'],
    ['img'=>'anime_hoodie.png',   'cat'=>'Outerwear',   'name'=>'Shadow Graphic Hoodie',       'price'=>'₹2,999'],
    ['img'=>'anime_jacket.png',   'cat'=>'Outerwear',   'name'=>'Cyber-Ronin Tech Bomber',     'price'=>'₹35,999'],
    ['img'=>'anime_pants.png',    'cat'=>'Bottoms',     'name'=>'Mecha Utility Cargos',        'price'=>'₹16,999'],
    ['img'=>'anime_tee.png',      'cat'=>'Tops',        'name'=>'Neo-Tokyo Heavyweight Tee',   'price'=>'₹4,499'],
    ['img'=>'anime_sneakers.png', 'cat'=>'Footwear',    'name'=>'Vanguard High-Tops',          'price'=>'₹15,999'],
    ['img'=>'anime_bag.png',      'cat'=>'Accessories', 'name'=>'Tactical Sling Bag V3',       'price'=>'₹8,999'],
    ['img'=>'anime_hoodie.png',   'cat'=>'Outerwear',   'name'=>'Espada Fleece Pullover',      'price'=>'₹14,999'],
    ['img'=>'anime_pants.png',    'cat'=>'Bottoms',     'name'=>'Shuriken Track Pants',        'price'=>'₹10,999'],
    ['img'=>'anime_tee.png',      'cat'=>'Tops',        'name'=>'Limitless Boxy Shirt',        'price'=>'₹3,499'],
    ['img'=>'anime_jacket.png',   'cat'=>'Outerwear',   'name'=>'Hunter Windbreaker',          'price'=>'₹22,999'],
    ['img'=>'anime_sneakers.png', 'cat'=>'Footwear',    'name'=>'Strike-Force Trainers',       'price'=>'₹16,999'],
    ['img'=>'anime_bag.png',      'cat'=>'Accessories', 'name'=>'Ronin Duffle Bag',            'price'=>'₹13,999'],
    ['img'=>'anime_tee.png',      'cat'=>'Tops',        'name'=>'Ghost Long-Sleeve Shirt',     'price'=>'₹3,999'],
];
?>

<main class="container">
    <div class="plp-header">
        <h1 class="plp-title">Explore Otaku Collection.</h1>
        <p class="plp-subtitle">Premium anime-inspired streetwear and exclusive apparel drops.</p>
    </div>

    <div class="plp-layout">
        <div class="products-area">
            <div class="products-top-bar">
                <div>Showing <?= count($products) ?> Products</div>
            </div>

            <div class="plp-grid">
                <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <a href="products.php" class="product-image"
                       style="background-image: url('images/<?= htmlspecialchars($p['img']) ?>');"></a>
                    <div class="product-info">
                        <span class="product-category"><?= htmlspecialchars($p['cat']) ?></span>
                        <a href="products.php" style="text-decoration:none; color:inherit;">
                            <h4 class="product-title"><?= htmlspecialchars($p['name']) ?></h4>
                        </a>
                        <div class="product-footer">
                            <span class="product-price"><?= htmlspecialchars($p['price']) ?></span>
                            <div class="action-buttons">
                                <button class="add-to-cart-btn" aria-label="Add to Cart" title="Add to Cart">
                                    <i class="ph ph-shopping-cart-simple"></i>
                                </button>
                                <button class="buy-now-btn">
                                    <i class="ph-fill ph-lightning"></i> Buy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
