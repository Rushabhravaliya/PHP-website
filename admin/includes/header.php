<?php
// admin/includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ── Simple session guard ──────────────────────────────────────────────────────
// Every admin page includes this file. If the visitor is not logged in,
// send them straight to the login page. Only login.php itself is exempt.
$current_file = basename($_SERVER['PHP_SELF']);
if ($current_file !== 'login.php') {
    if (empty($_SESSION['admin_logged_in'])) {
        header("Location: login.php");
        exit();
    }
}
// ─────────────────────────────────────────────────────────────────────────────

function adminIsActive($page) {
    return basename($_SERVER['PHP_SELF']) === $page ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otaku Nation — Admin Panel</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Outfit:wght@600;800&display=swap" rel="stylesheet">

    <!-- Phosphor Icons — same CDN as main site -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        /* =============================================
           CSS CUSTOM PROPERTIES
        ============================================= */
        :root {
            /* Base colours — matches main site */
            --color-bg:          #0f172a;
            --color-bg-dark:     #080e1a;
            --color-bg-light:    #1e293b;
            --color-primary:     #06b6d4;
            --color-primary-glow: rgba(6, 182, 212, 0.4);

            /* Text */
            --color-text:        #f8fafc;
            --color-text-muted:  #94a3b8;

            /* Semantic colours */
            --color-success:     #34d399;
            --color-success-bg:  rgba(52, 211, 153, 0.1);
            --color-success-border: rgba(52, 211, 153, 0.3);

            --color-warning:     #fbbf24;
            --color-warning-bg:  rgba(251, 191, 36, 0.1);
            --color-warning-border: rgba(251, 191, 36, 0.3);

            --color-danger:      #f43f5e;
            --color-danger-bg:   rgba(244, 63, 94, 0.1);
            --color-danger-border: rgba(244, 63, 94, 0.3);

            /* Glass / borders */
            --glass-bg:          rgba(30, 41, 59, 0.7);
            --glass-border:      rgba(255, 255, 255, 0.08);

            /* Shape */
            --radius-sm:         8px;
            --radius-md:         12px;
            --radius-lg:         18px;
            --radius-full:       9999px;

            /* Motion */
            --transition:        all 0.25s cubic-bezier(0.4, 0, 0.2, 1);

            /* Layout */
            --sidebar-width:     260px;
            --topbar-height:     64px;
        }

        /* =============================================
           RESET & BASE
        ============================================= */
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
            transition: var(--transition);
        }

        ul { list-style: none; }

        /* =============================================
           SIDEBAR
        ============================================= */
        .admin-sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: var(--color-bg-dark);
            border-right: 1px solid var(--glass-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 200;
            transition: var(--transition);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--glass-border);
            height: var(--topbar-height);
        }

        .sidebar-brand-icon {
            width: 34px;
            height: 34px;
            background: var(--color-primary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #000;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .sidebar-brand-text {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: 0.5px;
        }

        .sidebar-brand-text span {
            color: var(--color-primary);
        }

        .sidebar-nav {
            flex: 1;
            padding: 1.25rem 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--color-text-muted);
            padding: 0.75rem 0.75rem 0.4rem;
            margin-top: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.7rem 0.75rem;
            border-radius: var(--radius-md);
            color: var(--color-text-muted);
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
        }

        .nav-link i {
            font-size: 1.15rem;
            flex-shrink: 0;
            width: 20px;
            text-align: center;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.05);
            color: var(--color-text);
        }

        .nav-link.active {
            background: rgba(6, 182, 212, 0.12);
            color: var(--color-primary);
            border-left: 3px solid var(--color-primary);
            padding-left: calc(0.75rem - 3px);
        }

        .sidebar-footer {
            padding: 1rem 0.75rem;
            border-top: 1px solid var(--glass-border);
        }

        .sidebar-footer .nav-link {
            color: var(--color-danger);
        }

        .sidebar-footer .nav-link:hover {
            background: var(--color-danger-bg);
            color: var(--color-danger);
        }

        /* Quick action buttons in sidebar */
        .sidebar-actions {
            padding: 0 0.75rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .sidebar-actions-label {
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--color-text-muted);
            padding: 0.5rem 0 0.4rem;
        }

        .quick-btn {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.6rem 0.75rem;
            border-radius: var(--radius-md);
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--glass-border);
            background: rgba(255,255,255,0.03);
            color: var(--color-text-muted);
            width: 100%;
            text-align: left;
            font-family: inherit;
        }

        .quick-btn i {
            font-size: 1rem;
            flex-shrink: 0;
        }

        .quick-btn:hover {
            background: rgba(6, 182, 212, 0.08);
            border-color: rgba(6, 182, 212, 0.3);
            color: var(--color-primary);
        }

        .quick-btn.green:hover {
            background: var(--color-success-bg);
            border-color: var(--color-success-border);
            color: var(--color-success);
        }

        .quick-btn.yellow:hover {
            background: var(--color-warning-bg);
            border-color: var(--color-warning-border);
            color: var(--color-warning);
        }

        /* =============================================
           MAIN LAYOUT
        ============================================= */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* =============================================
           TOP BAR
        ============================================= */
        .admin-topbar {
            height: var(--topbar-height);
            background: rgba(8, 14, 26, 0.8);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--glass-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .topbar-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-text);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-admin-badge {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.2);
            padding: 0.35rem 0.85rem;
            border-radius: var(--radius-full);
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--color-primary);
        }

        /* =============================================
           PAGE CONTENT WRAPPER
        ============================================= */
        .admin-content {
            flex: 1;
            padding: 2rem;
        }

        .page-header {
            margin-bottom: 2rem;
        }

        .page-header h1 {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            margin-bottom: 0.25rem;
        }

        .page-header p {
            color: var(--color-text-muted);
            font-size: 0.9rem;
        }

        /* =============================================
           CARD
        ============================================= */
        .card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            backdrop-filter: blur(10px);
        }

        /* =============================================
           STATS GRID
        ============================================= */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.25rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: var(--glass-bg);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: var(--transition);
        }

        .stat-card:hover {
            border-color: rgba(6, 182, 212, 0.3);
            transform: translateY(-2px);
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        .stat-icon.cyan   { background: rgba(6, 182, 212, 0.15); color: var(--color-primary); }
        .stat-icon.green  { background: var(--color-success-bg); color: var(--color-success); }
        .stat-icon.yellow { background: var(--color-warning-bg); color: var(--color-warning); }
        .stat-icon.red    { background: var(--color-danger-bg);  color: var(--color-danger); }

        .stat-info h3 {
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .stat-info p {
            font-size: 0.8rem;
            color: var(--color-text-muted);
            margin-top: 0.15rem;
        }

        /* =============================================
           TABLE
        ============================================= */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .admin-table th {
            text-align: left;
            padding: 0.75rem 1rem;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--color-text-muted);
            border-bottom: 1px solid var(--glass-border);
            white-space: nowrap;
        }

        .admin-table td {
            padding: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.04);
            vertical-align: middle;
        }

        .admin-table tbody tr:last-child td {
            border-bottom: none;
        }

        .admin-table tbody tr:hover td {
            background: rgba(255, 255, 255, 0.02);
        }

        /* =============================================
           STATUS BADGES
        ============================================= */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.75rem;
            border-radius: var(--radius-full);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .status-success {
            background: var(--color-success-bg);
            color: var(--color-success);
            border: 1px solid var(--color-success-border);
        }

        .status-warning {
            background: var(--color-warning-bg);
            color: var(--color-warning);
            border: 1px solid var(--color-warning-border);
        }

        .status-danger {
            background: var(--color-danger-bg);
            color: var(--color-danger);
            border: 1px solid var(--color-danger-border);
        }

        /* =============================================
           BUTTONS
        ============================================= */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.6rem 1.25rem;
            border-radius: var(--radius-md);
            font-family: inherit;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--color-primary);
            color: #000;
        }

        .btn-primary:hover {
            background: #08cbe8;
            box-shadow: 0 0 16px var(--color-primary-glow);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--glass-border);
            color: var(--color-text-muted);
        }

        .btn-outline:hover {
            border-color: var(--color-primary);
            color: var(--color-primary);
            background: rgba(6, 182, 212, 0.06);
        }

        .btn-danger {
            background: var(--color-danger-bg);
            border: 1px solid var(--color-danger-border);
            color: var(--color-danger);
        }

        .btn-danger:hover {
            background: var(--color-danger);
            color: #fff;
        }

        /* Icon-only action buttons inside tables */
        .btn-icon {
            background: transparent;
            border: none;
            padding: 0.35rem 0.5rem;
            border-radius: var(--radius-sm);
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-icon.edit  { color: var(--color-primary); }
        .btn-icon.edit:hover  { background: rgba(6, 182, 212, 0.12); }

        .btn-icon.delete { color: var(--color-danger); }
        .btn-icon.delete:hover { background: var(--color-danger-bg); }

        /* =============================================
           FORM CONTROLS (used in settings + login)
        ============================================= */
        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.4rem;
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--color-text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            background: rgba(0, 0, 0, 0.25);
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            color: var(--color-text);
            font-family: inherit;
            font-size: 0.9rem;
            transition: var(--transition);
            outline: none;
        }

        .form-control:focus {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(6, 182, 212, 0.15);
        }

        select.form-control option {
            background: var(--color-bg-light);
            color: var(--color-text);
        }

        /* =============================================
           RESPONSIVE — collapse sidebar on small screens
        ============================================= */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }

            .admin-sidebar.open {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .admin-content {
                padding: 1.25rem;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- ===== SIDEBAR ===== -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon"><i class="ph-fill ph-sword"></i></div>
            <span class="sidebar-brand-text">Otaku<span>Admin</span></span>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-section-label">Main</span>
            <a href="index.php" class="nav-link <?= adminIsActive('index.php') ?>">
                <i class="ph-fill ph-squares-four"></i> Dashboard
            </a>

            <span class="nav-section-label">Store</span>
            <a href="products.php" class="nav-link <?= adminIsActive('products.php') ?>">
                <i class="ph-fill ph-t-shirt"></i> Products
            </a>
            <a href="orders.php" class="nav-link <?= adminIsActive('orders.php') ?>">
                <i class="ph-fill ph-package"></i> Orders
            </a>
            <a href="users.php" class="nav-link <?= adminIsActive('users.php') ?>">
                <i class="ph-fill ph-users"></i> Customers
            </a>

            <span class="nav-section-label">System</span>
            <a href="settings.php" class="nav-link <?= adminIsActive('settings.php') ?>">
                <i class="ph-fill ph-gear"></i> Settings
            </a>
            <a href="../index.php" class="nav-link" target="_blank">
                <i class="ph ph-arrow-square-out"></i> View Store
            </a>
        </nav>

        <!-- Quick Actions -->
        <div class="sidebar-actions">
            <div class="sidebar-actions-label">Quick Actions</div>
            <button class="quick-btn green" onclick="alert('Add Product — coming soon!')">
                <i class="ph ph-plus-circle"></i> Add Product
            </button>
            <button class="quick-btn" onclick="alert('Export Orders — coming soon!')">
                <i class="ph ph-export"></i> Export Orders
            </button>
            <button class="quick-btn yellow" onclick="alert('Announcements — coming soon!')">
                <i class="ph ph-megaphone"></i> Announcement
            </button>
        </div>

        <div class="sidebar-footer">
            <a href="login.php?logout=1" class="nav-link">
                <i class="ph-fill ph-sign-out"></i> Logout
            </a>
        </div>
    </aside>

    <!-- ===== MAIN AREA ===== -->
    <div class="admin-main">

        <!-- Top Bar -->
        <header class="admin-topbar">
            <div style="display:flex; align-items:center; gap:1rem;">
                <!-- Mobile menu toggle -->
                <button id="sidebarToggle" onclick="document.getElementById('adminSidebar').classList.toggle('open')"
                    style="display:none; background:transparent; border:none; color:var(--color-text); font-size:1.4rem; cursor:pointer; padding:0.25rem;">
                    <i class="ph ph-list"></i>
                </button>
                <span class="topbar-title">
                    <?php
                    $titles = [
                        'index.php'    => 'Dashboard',
                        'products.php' => 'Products',
                        'orders.php'   => 'Orders',
                        'users.php'    => 'Customers',
                        'settings.php' => 'Settings',
                    ];
                    echo $titles[basename($_SERVER['PHP_SELF'])] ?? 'Admin Panel';
                    ?>
                </span>
            </div>
            <div class="topbar-right">
                <div class="topbar-admin-badge">
                    <i class="ph-fill ph-shield-check"></i> Admin
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="admin-content">
