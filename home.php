<?php 
$extra_css = "
<style>
/* Home Page Specific */
.home-banner {
    background: linear-gradient(135deg, var(--color-bg-light), var(--color-bg));
    border-bottom: 1px solid var(--glass-border);
    padding: 4rem 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.home-banner h1 {
    font-size: 3rem;
    margin-bottom: 1rem;
    position: relative;
    z-index: 10;
}

.home-banner p {
    color: var(--color-text-muted);
    font-size: 1.1rem;
    max-width: 600px;
    margin: 0 auto;
    position: relative;
    z-index: 10;
}

/* Category Grid */
.section-title {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid var(--glass-border);
}

.section-title h2 {
    font-size: 2rem;
    font-weight: 700;
}

.section-title a {
    color: var(--color-primary);
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.section-title a:hover {
    text-decoration: underline;
}

.category-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
    margin: 4rem 0;
}

.category-card {
    position: relative;
    border-radius: var(--radius-lg);
    overflow: hidden;
    aspect-ratio: 4/5;
    group: hover;
    cursor: pointer;
    display: block;
}

.category-bg {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--color-bg-light);
    display: flex;
    align-items: center;
    justify-content: center;
}

.category-bg img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s ease;
}

.category-card:hover .category-bg img {
    transform: scale(1.05);
}

.category-content {
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    padding: 2rem;
    background: linear-gradient(to top, rgba(15,23,42,0.9), transparent);
    z-index: 10;
}

.category-content h3 {
    font-size: 1.5rem;
    margin-bottom: 0.5rem;
}

.category-content span {
    color: var(--color-primary);
    font-weight: bold;
    font-size: 0.9rem;
    letter-spacing: 1px;
}

/* Trending Products */
.product-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 2rem;
    margin-bottom: 5rem;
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
    border-color: rgba(255, 255, 255, 0.2);
}

.product-image {
    width: 100%;
    aspect-ratio: 1;
    border-radius: var(--radius-md);
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Removed product-image::after glow effect */



.product-info {
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}

.product-category {
    font-size: 0.8rem;
    color: var(--color-text-muted);
    margin-bottom: 0.25rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.product-title {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 1rem;
    color: var(--color-text);
}

.product-footer {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: auto;
}

.product-price {
    font-size: 1.25rem;
    font-weight: 800;
    color: var(--color-primary);
}


@media (max-width: 992px) {
    .category-grid {
        grid-template-columns: repeat(2, 1fr);
    }
    .product-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .category-grid, .product-grid {
        grid-template-columns: 1fr;
    }
    .section-title {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
}
</style>
";

include 'header.php'; 
?>

<main>
    <section class="home-banner">
        <div class="container animate-fade-in">
            <h1>Welcome to Otaku Nation.</h1>
            <p>Browse our latest arrivals. Merging anime culture with premium aesthetic streetwear.</p>
        </div>
    </section>

    <div class="container">
        <!-- Categories -->
        <section class="category-grid">
            <a href="products.php" class="category-card">
                <div class="category-bg">
                    <img src="images/anime_tee.png" alt="Graphic Tees">
                </div>
                <div class="category-content">
                    <span>TOPS</span>
                    <h3>Graphic Tees</h3>
                </div>
            </a>
            <a href="products.php" class="category-card">
                <div class="category-bg">
                    <img src="images/anime_hoodie.png" alt="Anime Hoodies">
                </div>
                <div class="category-content">
                    <span>OUTERWEAR</span>
                    <h3>Anime Hoodies</h3>
                </div>
            </a>
            <a href="products.php" class="category-card">
                <div class="category-bg">
                    <img src="images/anime_pants.png" alt="Cargo Pants">
                </div>
                <div class="category-content">
                    <span>BOTTOMS</span>
                    <h3>Cargo Pants</h3>
                </div>
            </a>
        </section>

        <!-- Trending Products -->
        <section>
            <div class="section-title">
                <h2>Trending Now</h2>
                <a href="products.php">View All Drops <i class="ph ph-arrow-right"></i></a>
            </div>
            
            <div class="product-grid">
                <!-- Product 1 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/anime_jacket.png" alt="Apex Shell Jacket V2">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Outerwear</span>
                        <h4 class="product-title">Apex Shell Jacket V2</h4>
                        <div class="product-footer">
                            <span class="product-price">₹24,999</span>                            <div class="action-buttons"><button class="add-to-cart-btn" title="Add to Cart"><i class="ph ph-shopping-cart-simple"></i></button><button class="buy-now-btn">Buy</button></div>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/anime_pants.png" alt="Carbon Cargo Pants">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Bottoms</span>
                        <h4 class="product-title">Carbon Cargo Pants</h4>
                        <div class="product-footer">
                            <span class="product-price">₹14,999</span>                            <div class="action-buttons"><button class="add-to-cart-btn" title="Add to Cart"><i class="ph ph-shopping-cart-simple"></i></button><button class="buy-now-btn">Buy</button></div>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/anime_tee.png" alt="Oversized Hex Tee">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Tops</span>
                        <h4 class="product-title">Oversized Hex Tee</h4>
                        <div class="product-footer">
                            <span class="product-price">₹4,999</span>                            <div class="action-buttons"><button class="add-to-cart-btn" title="Add to Cart"><i class="ph ph-shopping-cart-simple"></i></button><button class="buy-now-btn">Buy</button></div>
                        </div>
                    </div>
                </div>

                <!-- Product 4 -->
                <div class="product-card">
                    <div class="product-image">
                        <img src="images/anime_hoodie.png" alt="Shadow Graphic Hoodie">
                    </div>
                    <div class="product-info">
                        <span class="product-category">Outerwear</span>
                        <h4 class="product-title">Shadow Graphic Hoodie</h4>
                        <div class="product-footer">
                            <span class="product-price">₹9,999</span>                            <div class="action-buttons"><button class="add-to-cart-btn" title="Add to Cart"><i class="ph ph-shopping-cart-simple"></i></button><button class="buy-now-btn">Buy</button></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>

<?php include 'footer.php'; ?>
