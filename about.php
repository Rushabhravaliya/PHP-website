<?php 
$extra_css = "
<style>
/* About Us Hero */
.about-hero {
    min-height: 70vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
    overflow: hidden;
    padding: 6rem 0;
}

.about-bg-elements {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
}

/* Abstract shapes removed */

.about-content {
    position: relative;
    z-index: 10;
    max-width: 800px;
    margin: 0 auto;
}

.about-title {
    font-size: 4.5rem;
    font-family: 'Outfit', sans-serif;
    font-weight: 800;
    letter-spacing: -2px;
    margin-bottom: 2rem;
    line-height: 1.1;
}

.about-mission {
    font-size: 1.5rem;
    color: var(--color-text-muted);
    font-weight: 300;
    line-height: 1.8;
}

/* Values Section */
.values-section {
    padding: 6rem 0;
    background: var(--color-bg-light);
    border-top: 1px solid var(--glass-border);
    border-bottom: 1px solid var(--glass-border);
}

.values-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3rem;
}

.value-card {
    background: var(--glass-bg);
    padding: 3rem 2rem;
    border-radius: var(--radius-lg);
    border: 1px solid var(--glass-border);
    text-align: center;
    transition: var(--transition);
}

.value-card:hover {
    transform: translateY(-10px);
    border-color: var(--color-primary);
    box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

.value-icon {
    font-size: 3rem;
    color: var(--color-primary);
    margin-bottom: 1.5rem;
    display: inline-block;
    filter: drop-shadow(0 0 10px var(--color-primary-glow));
}

.value-card h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    font-family: 'Outfit', sans-serif;
}

.value-card p {
    color: var(--color-text-muted);
    line-height: 1.6;
}

/* Image/Story Section */
.story-section {
    padding: 8rem 0;
}

.story-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 5rem;
    align-items: center;
}

.story-image {
    position: relative;
    border-radius: var(--radius-lg);
    aspect-ratio: 4/5;
    background: linear-gradient(to bottom right, #1e293b, #0f172a);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 8rem;
    border: 1px solid var(--glass-border);
    overflow: hidden;
    box-shadow: -20px 20px 60px rgba(0,0,0,0.5);
}

.story-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at top right, rgba(6, 182, 212, 0.2), transparent 50%);
}

.story-text h2 {
    font-size: 3rem;
    font-family: 'Outfit', sans-serif;
    margin-bottom: 1.5rem;
    line-height: 1.2;
}

.story-text p {
    font-size: 1.1rem;
    color: var(--color-text-muted);
    margin-bottom: 1.5rem;
    line-height: 1.8;
}

@media (max-width: 992px) {
    .about-title {
        font-size: 3.5rem;
    }
    .values-grid {
        grid-template-columns: 1fr;
    }
    .story-grid {
        grid-template-columns: 1fr;
        gap: 3rem;
    }
    .story-text {
        order: -1;
    }
    .story-image {
        aspect-ratio: 16/9;
    }
}
</style>
";

include 'header.php'; 
?>

<main>
    <!-- Hero Section -->
    <section class="about-hero">
        <div class="about-bg-elements">
            <div class="shape-1"></div>
            <div class="shape-2"></div>
            <div class="shape-3"></div>
        </div>
        
        <div class="container">
            <div class="about-content animate-fade-in">
                <h1 class="about-title">Otaku Nation.<br>Premium <span style="color: #f43f5e;">Anime</span> Gear.</h1>
                <p class="about-mission">
                    Otaku Nation was forged at the intersection of Japanese anime culture and modern streetwear aesthetics. We engineer garments that allow you to represent your favorite series with subtle, high-quality designs that fit the urban environment.
                </p>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="values-section">
        <div class="container">
            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon"><i class="ph ph-t-shirt"></i></div>
                    <h3>Premium Materials</h3>
                    <p>Every seam, zipper, and fabric choice is calculated. We use heavyweight cotton and technical fabrics designed to outlast standard merch.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="ph ph-paint-brush"></i></div>
                    <h3>Subtle Aesthetic</h3>
                    <p>Wear your fandom with pride, but make it fashion. Our designs feature minimalist nods and striking graphics for those who know.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon"><i class="ph ph-globe"></i></div>
                    <h3>Global Community</h3>
                    <p>From Tokyo to New York. Join a worldwide collective of fans who appreciate quality streetwear over basic merchandise.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Story Section -->
    <section class="story-section">
        <div class="container">
            <div class="story-grid">
                <div class="story-image">
                    <img src="images/anime_varsity.png" alt="Premium Anime Streetwear" style="width: 100%; height: 100%; object-fit: cover; z-index: 10; position: relative;" onerror="this.src='images/anime_jacket.png'">
                </div>
                <div class="story-text">
                    <h2>Born from Culture.</h2>
                    <p>Founded in 2026, Otaku Nation started as a passion project between anime fans and fashion designers who were unsatisfied with traditional merchandise. The goal was simple: create gear that respects the source material but looks incredible on the street.</p>
                    <p>What began as a limited run of graphic tees quickly evolved into a global movement. Today, Otaku Nation equips a new generation of creators and fans who refuse to wear anything less than premium.</p>
                    <a href="products.php" class="btn btn-primary" style="margin-top: 1rem;">Explore Our Core Line <i class="ph ph-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>
