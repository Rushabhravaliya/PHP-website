<?php
// admin/login.php
session_start();

// Handle logout request
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}

// Already logged in — go straight to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin123') {
        $_SESSION['admin_logged_in'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Otaku Nation</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        :root {
            --color-bg:       #0f172a;
            --color-bg-dark:  #080e1a;
            --color-bg-light: #1e293b;
            --color-primary:  #06b6d4;
            --color-primary-glow: rgba(6,182,212,0.4);
            --color-text:     #f8fafc;
            --color-text-muted: #94a3b8;
            --color-danger:   #f43f5e;
            --glass-bg:       rgba(30,41,59,0.7);
            --glass-border:   rgba(255,255,255,0.08);
            --radius-md:      12px;
            --radius-lg:      18px;
            --transition:     all 0.25s cubic-bezier(0.4,0,0.2,1);
        }

        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

        body {
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--color-bg-dark);
            color: var(--color-text);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            -webkit-font-smoothing: antialiased;
        }

        /* Ambient glow */
        body::before {
            content: '';
            position: fixed;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(6,182,212,0.08) 0%, transparent 70%);
            pointer-events: none;
        }

        .login-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 3rem;
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            position: relative;
            z-index: 1;
        }

        .login-brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.4rem;
        }

        .login-brand .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--color-primary);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 1.2rem;
        }

        .login-brand .accent { color: var(--color-primary); }

        .login-subtitle {
            text-align: center;
            color: var(--color-text-muted);
            font-size: 0.9rem;
            margin-bottom: 2.5rem;
        }

        .error-box {
            background: rgba(244,63,94,0.1);
            border: 1px solid rgba(244,63,94,0.3);
            color: var(--color-danger);
            padding: 0.85rem 1rem;
            border-radius: var(--radius-md);
            font-size: 0.875rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-group { margin-bottom: 1.25rem; }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--color-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.4rem;
        }

        .form-input {
            width: 100%;
            padding: 0.8rem 1rem;
            background: rgba(0,0,0,0.25);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            color: var(--color-text);
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: var(--transition);
        }

        .form-input:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(6,182,212,0.15);
        }

        .form-input::placeholder { color: rgba(148,163,184,0.5); }

        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: var(--color-primary);
            color: #000;
            border: none;
            border-radius: var(--radius-md);
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            background: #08cbe8;
            box-shadow: 0 0 20px var(--color-primary-glow);
            transform: translateY(-2px);
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: var(--color-text-muted);
            text-decoration: none;
            transition: var(--transition);
        }

        .back-link:hover { color: var(--color-primary); }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-brand">
            <div class="brand-icon"><i class="ph-fill ph-sword"></i></div>
            Otaku<span class="accent">Admin</span>
        </div>
        <p class="login-subtitle">Enter your credentials to access the control panel</p>

        <?php if ($error): ?>
        <div class="error-box">
            <i class="ph-fill ph-warning-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="username">Username</label>
                <input type="text" id="username" name="username" class="form-input"
                       placeholder="admin" required autocomplete="username"
                       value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <input type="password" id="password" name="password" class="form-input"
                       placeholder="••••••••" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn-login">
                <i class="ph-fill ph-sign-in"></i> Sign In
            </button>
        </form>

        <a href="../index.php" class="back-link">
            <i class="ph ph-arrow-left"></i> Back to Store
        </a>
    </div>
</body>
</html>
