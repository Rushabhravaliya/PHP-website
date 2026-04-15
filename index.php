<?php 
$extra_css = "
<style>
/* Hero Section */
.hero {
    min-height: calc(100vh - 80px); /* minus header */
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding-top: 4rem;
}

/* Abstract Background Glows removed to simplify */

.hero-content {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    align-items: center;
    z-index: 10;
    position: relative;
}

.hero-text h1 {
    font-family: 'Outfit', sans-serif;
    font-size: 4.5rem;
    font-weight: 800;
    line-height: 1.1;
    margin-bottom: 1.5rem;
    letter-spacing: -2px;
}

.hero-text p {
    font-size: 1.25rem;
    color: var(--color-text-muted);
    margin-bottom: 2.5rem;
    max-width: 90%;
}

.hero-actions {
    display: flex;
    gap: 1.5rem;
}

/* 3D Hero Product Card */
.hero-visual {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
}

.hero-card {
    width: 100%;
    max-width: 450px;
    padding: 2rem;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.5s ease;
}

.hero-card:hover {
    transform: translateY(-10px);
}

.hero-card-inner {
    position: relative;
    width: 100%;
    height: 100%;
    background: var(--color-bg-light);
    border-radius: var(--radius-lg);
    border: 1px solid var(--color-primary);
    padding: 2rem;
}

.mockup-item {
    width: 100%;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.hero-product-link {
    text-decoration: none;
    color: inherit;
    display: block;
}

.hero-product-img {
    width: 250px;
    height: 250px;
    object-fit: cover;
    border-radius: var(--radius-md);
    transition: transform 0.3s ease;
}

.hero-card:hover .hero-product-img {
    transform: scale(1.05);
}

.hero-product-title {
    z-index: 10;
    font-size: 1.5rem;
    margin-top: 1.5rem;
    text-align: center;
    font-weight: 800;
    letter-spacing: 1px;
}

.hero-product-price {
    z-index: 10;
    color: var(--color-primary);
    font-weight: bold;
    margin-top: 0.5rem;
}

/* Features Section */
.features {
    padding: 6rem 0;
    background: linear-gradient(to bottom, transparent, var(--color-bg-light));
    position: relative;
    border-top: 1px solid var(--glass-border);
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 2rem;
}

.feature-card {
    padding: 2.5rem;
    border-radius: var(--radius-lg);
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    transition: var(--transition);
    text-align: center;
}

.feature-card:hover {
    transform: translateY(-10px);
}

.feature-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 1.5rem;
    background: rgba(6, 182, 212, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: var(--color-primary);
}

.feature-card h3 {
    font-size: 1.25rem;
    margin-bottom: 1rem;
}

.feature-card p {
    color: var(--color-text-muted);
    font-size: 0.95rem;
}

@media (max-width: 992px) {
    .hero-content {
        grid-template-columns: 1fr;
        text-align: center;
    }
    
    .hero-text h1 {
        font-size: 3.5rem;
    }
    
    .hero-text p {
        margin: 0 auto 2rem;
    }
    
    .hero-actions {
        justify-content: center;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
}
</style>
";

include 'header.php'; 
?>

<main>
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text animate-fade-in">
                    <h1>Premium <span style="color: #f43f5e;">Anime</span> Gear.</h1>
                    <p>Experience the intersection of otaku culture and high-quality streetwear. Exclusive designs and unmatched comfort.</p>
                    <div class="hero-actions">
                        <a href="products.php" class="btn btn-primary">
                            Explore Collection <i class="ph ph-arrow-right"></i>
                        </a>
                        <a href="about.php" class="btn btn-outline">
                            Our Story
                        </a>
                    </div>
                </div>
                
                <div class="hero-visual">
                    <a href="products.php" class="hero-card hero-product-link">
                        <div class="hero-card-inner">
                            <div class="mockup-item">
                                <img src="images/anime_tee.png" alt="Hero Product" class="hero-product-img">
                                <h3 class="hero-product-title">SHINIGAMI TEE</h3>
                                <p class="hero-product-price">₹3,499.00</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="ph ph-shield-check"></i></div>
                    <h3>Adaptive Tech-Wear</h3>
                    <p>Materials engineered to adapt to your body temperature and urban environments seamlessly.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="ph ph-lightning"></i></div>
                    <h3>Kinetic Energy</h3>
                    <p>Bold neon accents that reflect your momentum. Designed to be seen in the darkest nights.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="ph ph-globe"></i></div>
                    <h3>Global Fulfillment</h3>
                    <p>Shipped efficiently worldwide with premium unboxing experiences delivered straight to your door.</p>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
