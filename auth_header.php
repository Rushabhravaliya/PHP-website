<?php
// auth_header.php - Minimal header for login/register pages
if (session_status() === PHP_SESSION_NONE) {
    session_start();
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
    
    <!-- Phosphor Icons -->
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css?v=<?= filemtime('style.css') ?>">
    
    <!-- Page-specific styles -->
    <?php if (isset($extra_css)) echo $extra_css; ?>
</head>
<body>

    <!-- Minimal header with just logo -->
    <header class="site-header" style="position: relative;">
        <div class="container">
            <a href="index.php" class="logo" style="text-transform: uppercase; font-family: 'Outfit', sans-serif; letter-spacing: 2px;">
                OTAKU NATION
            </a>
            
            <!-- Back to store link -->
            <div class="header-actions">
                <a href="index.php" class="back-to-store-btn" title="Back to Store">
                    <i class="ph ph-arrow-left"></i> <span>Back to Store</span>
                </a>
            </div>
        </div>
    </header>

    <style>
        .back-to-store-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--color-text-muted);
            text-decoration: none;
            border: 1px solid var(--glass-border);
            border-radius: var(--radius-md);
            background: rgba(255, 255, 255, 0.05);
            transition: var(--transition);
            white-space: nowrap;
        }
        
        .back-to-store-btn:hover {
            color: var(--color-primary);
            border-color: var(--color-primary);
            background: rgba(6, 182, 212, 0.1);
            transform: translateX(-2px);
        }
        
        .back-to-store-btn i {
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* Responsive adjustments for auth header */
        @media (max-width: 768px) {
            .back-to-store-btn {
                padding: 0.5rem 0.8rem;
                font-size: 0.8rem;
            }
            
            .logo {
                font-size: 1.2rem !important;
            }
        }

        @media (max-width: 480px) {
            .back-to-store-btn span {
                display: none;
            }
            
            .back-to-store-btn {
                padding: 0.5rem;
                width: 40px;
                height: 40px;
                justify-content: center;
            }
        }
    </style>