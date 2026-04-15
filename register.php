<?php
// register.php
// Redirect if already logged in (mock)
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

$extra_css = "
<style>
.login-container {
    min-height: calc(100vh - 200px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 4rem 1rem;
    position: relative;
}

.login-card {
    background: var(--glass-bg);
    border: 1px solid var(--glass-border);
    border-radius: var(--radius-lg);
    padding: 3rem;
    width: 100%;
    max-width: 450px;
}

.login-header {
    text-align: center;
    margin-bottom: 2rem;
}

.login-icon {
    font-size: 3rem;
    color: var(--color-primary);
    margin-bottom: 1rem;
}

.login-title {
    font-family: 'Outfit', sans-serif;
    font-size: 2rem;
    font-weight: 800;
    margin-bottom: 0.5rem;
}

.login-subtitle {
    color: var(--color-text-muted);
    font-size: 1rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    display: block;
    margin-bottom: 0.5rem;
    font-weight: 500;
    color: var(--color-text);
}

.form-input {
    width: 100%;
    background: rgba(0,0,0,0.3);
    border: 1px solid var(--glass-border);
    padding: 0.8rem 1rem;
    border-radius: var(--radius-md);
    color: #fff;
    font-family: inherit;
    font-size: 1rem;
    transition: var(--transition);
    outline: none;
}

.form-input:focus {
    border-color: var(--color-primary);
}

.login-btn {
    width: 100%;
    background: var(--color-primary);
    color: #000;
    border: none;
    padding: 1rem;
    font-size: 1.1rem;
    font-weight: 800;
    border-radius: var(--radius-md);
    cursor: pointer;
    transition: var(--transition);
    margin-top: 1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.login-btn:hover {
    background: #fff;
}

.login-footer {
    margin-top: 2rem;
    text-align: center;
    color: var(--color-text-muted);
    font-size: 0.9rem;
}

.login-footer a {
    color: var(--color-primary);
    text-decoration: none;
    font-weight: 600;
    transition: var(--transition);
}

.login-footer a:hover {
    color: #fff;
}
</style>
";
include 'auth_header.php';

// Check if there is an error message
$error = isset($_GET['error']) ? htmlspecialchars($_GET['error']) : '';
?>

<main class="login-container container">
    <div class="login-card">
        <div class="login-header">
            <div class="login-icon"><i class="ph ph-user-plus"></i></div>
            <h1 class="login-title">Join the Otaku Nation</h1>
            <p class="login-subtitle">Create an account to unlock your profile.</p>
        </div>
        
        <?php if ($error): ?>
        <div style="background: rgba(244, 63, 94, 0.1); border: 1px solid #f43f5e; color: #f43f5e; padding: 1rem; border-radius: var(--radius-md); text-align: center; margin-bottom: 1.5rem;">
            <?= $error ?>
        </div>
        <?php endif; ?>

        <form action="register_process.php" method="POST">
            <div class="form-group">
                <label class="form-label" for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" class="form-input" placeholder="Enter your name" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-input" placeholder="Enter your email" required>
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input" placeholder="password" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-input" placeholder="confirm password" required>
            </div>
            
            <button type="submit" class="login-btn">Register <i class="ph ph-arrow-right"></i></button>
        </form>
        
        <div class="login-footer">
            <p>Already have an account? <a href="login.php">Login Here</a></p>
        </div>
    </div>
</main>

<?php include 'auth_footer.php'; ?>
