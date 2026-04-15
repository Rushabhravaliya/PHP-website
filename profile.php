<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=profile.php");
    exit();
}
$extra_css = "
<style>
/* Profile Layout */
.profile-layout {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 3rem;
    padding: 4rem 0 6rem;
}

/* Sidebar Profile Info */
.profile-sidebar {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 2.5rem;
    height: fit-content;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.profile-sidebar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 150px;
    background: linear-gradient(135deg, rgba(6, 182, 212, 0.2), transparent);
    z-index: 0;
}

/* Futuristic Avatar */
.avatar-container {
    position: relative;
    width: 140px;
    height: 140px;
    margin: 0 auto 1.5rem;
    z-index: 10;
}

.avatar-ring {
    position: absolute;
    top: -5px;
    left: -5px;
    right: -5px;
    bottom: -5px;
    border: 2px solid rgba(6, 182, 212, 0.5);
    border-radius: 50%;
}

.avatar-image {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: var(--color-bg-light);
    border: 3px solid var(--color-primary);
    box-shadow: 0 0 20px rgba(6, 182, 212, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    position: relative;
    overflow: hidden;
    z-index: 2;
}

.avatar-image::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 50%;
    background: linear-gradient(to bottom, rgba(255,255,255,0.1), transparent);
}

.profile-name {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 0.25rem;
    position: relative;
    z-index: 10;
}

.profile-tier {
    display: inline-block;
    background: rgba(6, 182, 212, 0.1);
    color: var(--color-primary);
    border: 1px solid var(--color-primary);
    padding: 0.25rem 0.75rem;
    border-radius: var(--radius-full);
    font-size: 0.8rem;
    font-weight: bold;
    letter-spacing: 1px;
    margin-bottom: 2rem;
    position: relative;
    z-index: 10;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    text-align: left;
    position: relative;
    z-index: 10;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    border-radius: var(--radius-md);
    color: var(--color-text-muted);
    font-weight: 500;
    transition: var(--transition);
    cursor: pointer;
}

.nav-item:hover, .nav-item.active {
    background: rgba(255, 255, 255, 0.05);
    color: var(--color-text);
}

.nav-item.active {
    border-left: 3px solid var(--color-primary);
    background: linear-gradient(90deg, rgba(6,182,212,0.1), transparent);
}

.nav-item i {
    font-size: 1.25rem;
    color: var(--color-primary);
}

/* Dashboard Content */
.dashboard-header {
    margin-bottom: 2rem;
}

.dashboard-title {
    font-size: 2.5rem;
    font-family: 'Outfit', sans-serif;
    font-weight: 800;
    margin-bottom: 0.5rem;
}

/* Order History Cards */
.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
}

.section-header h2 {
    font-size: 1.5rem;
    font-weight: 700;
}

.btn-sm {
    padding: 0.5rem 1rem;
    font-size: 0.85rem;
}

.order-card {
    background: rgba(30, 41, 59, 0.5);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 1.5rem;
    margin-bottom: 1.5rem;
    transition: var(--transition);
}

.order-card:hover {
    background: var(--glass-bg);
    border-color: rgba(6, 182, 212, 0.3);
    transform: translateY(-2px);
}

.order-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    padding-bottom: 1rem;
    margin-bottom: 1.5rem;
}

.order-id {
    font-family: monospace;
    font-size: 1.1rem;
    color: var(--color-primary);
    font-weight: bold;
}

.order-date {
    color: var(--color-text-muted);
    font-size: 0.9rem;
}

.order-status {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.4rem 1rem;
    border-radius: var(--radius-full);
    font-size: 0.85rem;
    font-weight: bold;
    letter-spacing: 1px;
}

.status-shipped {
    background: rgba(52, 211, 153, 0.1);
    color: #34d399; /* Green */
    border: 1px solid rgba(52, 211, 153, 0.3);
}

.status-processing {
    background: rgba(251, 191, 36, 0.1);
    color: #fbbf24; /* Yellow */
    border: 1px solid rgba(251, 191, 36, 0.3);
}

.order-body {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.order-items {
    display: flex;
    gap: 1rem;
}

.order-item-img {
    width: 60px;
    height: 60px;
    background: rgba(0,0,0,0.3);
    background-size: cover;
    background-position: center;
    border-radius: var(--radius-md);
    border: 1px solid rgba(255,255,255,0.05);
}

.order-total {
    text-align: right;
}

.order-total p {
    color: var(--color-text-muted);
    font-size: 0.9rem;
    margin-bottom: 0.25rem;
}

.order-total h4 {
    font-size: 1.25rem;
    font-weight: 800;
}

@media (max-width: 992px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 576px) {
    .order-body {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.5rem;
    }
    .order-total {
        text-align: left;
    }
}
</style>
";

include 'header.php'; 
?>

<main class="container">
    <div class="profile-layout">
        <!-- Sidebar -->
        <aside class="profile-sidebar">
            <div class="avatar-container">
                <div class="avatar-ring"></div>
                <div class="avatar-image">👤</div>
            </div>
            
            <h2 class="profile-name"><?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User name'; ?></h2>
            <div class="profile-tier">OTAKU ELITE</div>
            
            <nav class="nav-menu">
                <div class="nav-item active">
                    <i class="ph ph-squares-four"></i> Dashboard
                </div>

                <div class="nav-item">
                    <i class="ph ph-heart"></i> Wishlist
                </div>

                <a href="logout.php" class="nav-item" style="color: #ef4444; font-weight: 700;">
                    <i class="ph ph-sign-out"></i> Log Out
                </a>
            </nav>
        </aside>

        <!-- Main Dashboard -->
        <div class="dashboard-content">
            <div class="dashboard-header">
                <h1 class="dashboard-title">Overview</h1>
                <p style="color: var(--color-text-muted);">Welcome back, <?php echo isset($_SESSION['user_name']) ? htmlspecialchars($_SESSION['user_name']) : 'User'; ?>. Your mission logs and gear status.</p>
            </div>





        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
