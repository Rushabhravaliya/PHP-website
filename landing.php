<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otaku Nation | Anime Streetwear</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Outfit:wght@700;800;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #f43f5e;
            --primary-hover: #e11d48;
            --bg-dark: #0f172a;
            --text-light: #f8fafc;
            --text-muted: #cbd5e1;
            --glass-bg: rgba(15, 23, 42, 0.6);
            --glass-border: rgba(255, 255, 255, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text-light);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        .landing-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100vw;
            position: relative;
        }

        /* Ambient Glow Effects */
        .ambient-glow {
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(244,63,94,0.15) 0%, rgba(15,23,42,0) 70%);
            top: -20%;
            left: -10%;
            border-radius: 50%;
            z-index: 1;
            filter: blur(60px);
            animation: pulseGlow 8s infinite alternate ease-in-out;
        }

        @keyframes pulseGlow {
            0% { transform: scale(1); opacity: 0.6; }
            100% { transform: scale(1.2); opacity: 1; }
        }

        .landing-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 8%;
            z-index: 10;
            position: relative;
            background: linear-gradient(to right, var(--bg-dark) 40%, transparent 100%);
        }

        /* Glassmorphism Content Box (Optional enhancement) */
        .content-box {
            max-width: 650px;
            animation: slideUpFade 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
            transform: translateY(30px);
        }

        @keyframes slideUpFade {
            to { opacity: 1; transform: translateY(0); }
        }

        .landing-title {
            font-family: 'Outfit', sans-serif;
            font-size: clamp(3.5rem, 6vw, 6rem);
            font-weight: 900;
            letter-spacing: -0.04em;
            margin-bottom: 1.5rem;
            line-height: 1.05;
            text-transform: uppercase;
        }

        .landing-title .highlight {
            color: var(--primary);
            position: relative;
            display: inline-block;
        }

        .landing-title .highlight::after {
            content: '';
            position: absolute;
            bottom: 8px;
            left: 0;
            width: 100%;
            height: 8px;
            background: var(--primary);
            opacity: 0.3;
            z-index: -1;
            transform: skewX(-15deg);
        }

        .landing-subtitle {
            font-size: clamp(1.1rem, 1.5vw, 1.35rem);
            color: var(--text-muted);
            line-height: 1.7;
            margin-bottom: 3.5rem;
            max-width: 540px;
            font-weight: 400;
        }

        /* Premium Button */
        .enter-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 1.25rem 2.5rem;
            background: linear-gradient(135deg, var(--primary) 0%, #be123c 100%);
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.15rem;
            text-decoration: none;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-radius: 50px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 10px 30px -10px rgba(244, 63, 94, 0.5);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            width: fit-content;
        }

        .enter-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: all 0.5s ease;
        }

        .enter-btn:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px -10px rgba(244, 63, 94, 0.7);
        }

        .enter-btn:hover::before {
            left: 100%;
        }

        .enter-btn svg {
            width: 24px;
            height: 24px;
            transition: transform 0.3s ease;
        }

        .enter-btn:hover svg {
            transform: translateX(5px);
        }

        .landing-image {
            position: absolute;
            top: 0;
            right: 0;
            width: 65%;
            height: 100%;
            background-image: url('images/anime_jacket.png');
            background-size: cover;
            background-position: center 20%;
            z-index: 1;
        }

        /* Gradient overlays to smoothly blend image into the dark background */
        .image-overlay-left {
            position: absolute;
            top: 0;
            left: 0;
            width: 40%;
            height: 100%;
            background: linear-gradient(to right, var(--bg-dark) 0%, transparent 100%);
            z-index: 2;
        }

        .image-overlay-bottom {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 30%;
            background: linear-gradient(to top, var(--bg-dark) 0%, transparent 100%);
            z-index: 2;
        }

        /* Mobile Responsiveness */
        @media (max-width: 992px) {
            .landing-wrapper {
                flex-direction: column;
            }
            .landing-image {
                position: relative;
                width: 100%;
                height: 50vh;
                order: -1;
            }
            .landing-content {
                padding: 3rem 8%;
                background: var(--bg-dark);
                justify-content: flex-start;
            }
            .image-overlay-left {
                width: 100%;
                background: linear-gradient(to top, var(--bg-dark) 0%, transparent 100%);
                top: auto;
                bottom: 0;
                height: 50%;
            }
            .ambient-glow {
                top: 50%;
            }
            .landing-title {
                margin-top: -2rem;
            }
        }
    </style>
</head>
<body>
    <div class="landing-wrapper">
        <div class="ambient-glow"></div>
        
        <div class="landing-content">
            <div class="content-box">
                <h1 class="landing-title">Otaku <span class="highlight">Nation</span></h1>
                <p class="landing-subtitle">Premium anime-inspired streetwear. Designed in Tokyo, worn everywhere. Elevate your everyday fit with exclusive drops.</p>
                <a href="index.php" class="enter-btn">
                    Shop Collection
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                    </svg>
                </a>
            </div>
        </div>
        
        <div class="landing-image">
            <div class="image-overlay-left"></div>
            <div class="image-overlay-bottom"></div>
        </div>
    </div>
</body>
</html>
