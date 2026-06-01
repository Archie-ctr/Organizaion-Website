<?php
/**
 * Shared Header layout for Royal Village International Foundation
 */
require_once __DIR__ . '/db.php';

// Fetch settings from site_settings table
$settings = [
    'logo' => 'https://d64gsuwffb70l.cloudfront.net/6a0c48e7482add8d9312f354_1779190001642_6ba746dd.png',
    'siteName' => "Royal Village Int'l",
    'tagline' => 'Royal Village International Foundation',
    'backgroundMusic' => '',
    'heroTitle' => "Empowering Africa's Future Through Education",
    'heroSubtitle' => 'Royal Village International Foundation provides scholarships, vocational training, and community support.',
    'heroImage' => 'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1600',
    'aboutTitle' => 'About Royal Village',
    'aboutText' => 'Royal Village International Foundation is committed to empowering African youth...',
    'contactEmail' => 'info@rvif.org',
    'contactPhone' => '+231 770 000 000',
    'address' => 'Monrovia, Liberia',
    'facebook' => 'https://facebook.com',
    'twitter' => 'https://twitter.com',
    'instagram' => 'https://instagram.com',
    'stats' => ['scholars' => 50, 'countries' => 4, 'programs' => 4, 'years' => 6]
];

try {
    $stmt = $pdo->prepare("SELECT value FROM site_settings WHERE id = 'main' LIMIT 1");
    $stmt->execute();
    $row = $stmt->fetch();
    if ($row && !empty($row['value'])) {
        $dbSettings = json_decode($row['value'], true);
        if (is_array($dbSettings)) {
            $settings = array_merge($settings, $dbSettings);
        }
    }
} catch (Exception $e) {
    // Silent fail
}

$current_page = basename($_SERVER['PHP_SELF']);

function navClass($pageName, $current_page) {
    if ($current_page === $pageName || ($pageName === 'index.php' && $current_page === '')) {
        return 'nav-link active';
    }
    return 'nav-link';
}

function mobileNavClass($pageName, $current_page) {
    if ($current_page === $pageName || ($pageName === 'index.php' && $current_page === '')) {
        return 'mobile-nav-link active';
    }
    return 'mobile-nav-link';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['siteName']); ?> – <?php echo htmlspecialchars($settings['tagline']); ?></title>
    <meta name="description" content="Royal Village International Foundation empowers African youth through quality education, vocational training, and community development.">
    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Premium Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Inter:wght@300;400;500;600;700&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- AOS Animation Library -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        serif: ['Cormorant Garamond', 'Georgia', 'serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        royal: {
                            50: '#faf5ff',
                            100: '#f3e8ff',
                            200: '#e9d5ff',
                            300: '#d8b4fe',
                            400: '#c084fc',
                            500: '#a855f7',
                            600: '#9333ea',
                            700: '#7e22ce',
                            800: '#6b21a8',
                            900: '#581c87',
                            950: '#3b0764',
                        },
                        gold: {
                            300: '#fde68a',
                            400: '#fbbf24',
                            500: '#f59e0b',
                            600: '#d97706',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-slow': 'pulse 4s ease-in-out infinite',
                        'shimmer': 'shimmer 2s linear infinite',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0px)' },
                            '50%': { transform: 'translateY(-15px)' },
                        },
                        shimmer: {
                            '0%': { backgroundPosition: '-200% center' },
                            '100%': { backgroundPosition: '200% center' },
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* ==================== GLOBAL STYLES ==================== */
        *, *::before, *::after { box-sizing: border-box; }

        :root {
            --royal-purple: #581c87;
            --royal-gold: #f59e0b;
            --royal-light: #faf5ff;
            --nav-height: 80px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #faf5ff;
            color: #1e1b4b;
            overflow-x: hidden;
        }

        /* ==================== SCROLLBAR ==================== */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #f3e8ff; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(to bottom, #7e22ce, #f59e0b); border-radius: 3px; }

        /* ==================== NAVIGATION ==================== */
        .site-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .site-header.scrolled {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(88, 28, 135, 0.12);
            border-bottom: 1px solid rgba(168, 85, 247, 0.15);
        }

        .site-header.top {
            background: transparent;
        }

        .site-header.top.page-has-hero {
            background: transparent;
        }

        .site-header.top:not(.page-has-hero) {
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(20px);
            box-shadow: 0 4px 30px rgba(88, 28, 135, 0.08);
            border-bottom: 1px solid rgba(168, 85, 247, 0.12);
        }

        .nav-link {
            position: relative;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Outfit', sans-serif;
            letter-spacing: 0.02em;
            border-radius: 8px;
            transition: all 0.25s ease;
            color: #4c1d95;
            text-decoration: none;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 14px;
            right: 14px;
            height: 2px;
            background: linear-gradient(90deg, #7e22ce, #f59e0b);
            border-radius: 2px;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.3s ease;
        }

        .nav-link:hover { color: #7e22ce; background: rgba(168, 85, 247, 0.08); }
        .nav-link:hover::after { transform: scaleX(1); }
        .nav-link.active { color: #7e22ce; background: rgba(168, 85, 247, 0.1); }
        .nav-link.active::after { transform: scaleX(1); }

        /* When header is transparent (over hero) */
        .site-header.top.page-has-hero .nav-link { color: rgba(255, 255, 255, 0.9); }
        .site-header.top.page-has-hero .nav-link:hover { color: #fde68a; background: rgba(255,255,255,0.1); }
        .site-header.top.page-has-hero .nav-link.active { color: #fde68a; background: rgba(255,255,255,0.15); }
        .site-header.top.page-has-hero .nav-link::after { background: linear-gradient(90deg, #fde68a, #fbbf24); }

        .mobile-nav-link {
            display: block;
            padding: 10px 16px;
            border-radius: 10px;
            font-family: 'Outfit', sans-serif;
            font-weight: 500;
            font-size: 0.9rem;
            color: #4c1d95;
            text-decoration: none;
            transition: all 0.2s ease;
        }
        .mobile-nav-link:hover { background: rgba(168,85,247,0.1); color: #7e22ce; }
        .mobile-nav-link.active { background: rgba(168,85,247,0.12); color: #7e22ce; font-weight: 600; }

        /* Donate Button */
        .btn-donate {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #3b0764;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.875rem;
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
            letter-spacing: 0.03em;
        }
        .btn-donate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 158, 11, 0.5);
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
        }

        /* Logo area */
        .logo-name {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-weight: 700;
            font-size: 1.2rem;
            background: linear-gradient(135deg, #4c1d95, #7e22ce);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .site-header.top.page-has-hero .logo-name {
            background: linear-gradient(135deg, #e9d5ff, #fff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .logo-tag {
            font-size: 0.65rem;
            font-family: 'Outfit', sans-serif;
            font-weight: 400;
            color: #7e22ce;
            letter-spacing: 0.05em;
        }
        .site-header.top.page-has-hero .logo-tag { color: rgba(233, 213, 255, 0.8); }

        /* ==================== MOBILE MENU ==================== */
        #mobile-menu {
            display: none;
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(20px);
            border-top: 1px solid rgba(168,85,247,0.15);
        }
        #mobile-menu.open { display: block; }

        /* ==================== PAGE BODY OFFSET ==================== */
        body.has-transparent-header main { margin-top: 0; }
        body:not(.has-transparent-header) main { margin-top: var(--nav-height); }

        /* ==================== SECTION LABELS ==================== */
        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-family: 'Outfit', sans-serif;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #d97706;
            margin-bottom: 12px;
        }
        .section-label::before {
            content: '';
            display: inline-block;
            width: 28px;
            height: 2px;
            background: linear-gradient(90deg, #d97706, #f59e0b);
            border-radius: 2px;
        }

        /* ==================== HEADINGS ==================== */
        .heading-xl {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            line-height: 1.1;
            color: #3b0764;
        }
        .heading-lg {
            font-family: 'Cormorant Garamond', Georgia, serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            line-height: 1.15;
            color: #3b0764;
        }

        /* ==================== BUTTONS ==================== */
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #7e22ce 0%, #581c87 100%);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(126, 34, 206, 0.35);
            letter-spacing: 0.02em;
            font-size: 0.95rem;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(126, 34, 206, 0.45);
        }

        .btn-gold {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: #3b0764;
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.4);
            letter-spacing: 0.02em;
            font-size: 0.95rem;
        }
        .btn-gold:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(245, 158, 11, 0.5);
        }

        .btn-outline-white {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255,255,255,0.12);
            backdrop-filter: blur(10px);
            border: 1.5px solid rgba(255,255,255,0.4);
            color: #fff;
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
            padding: 14px 32px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            letter-spacing: 0.02em;
            font-size: 0.95rem;
        }
        .btn-outline-white:hover {
            background: rgba(255,255,255,0.22);
            transform: translateY(-3px);
            border-color: rgba(255,255,255,0.6);
        }

        /* ==================== CARDS ==================== */
        .card-glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(168,85,247,0.12);
            border-radius: 24px;
            transition: all 0.4s cubic-bezier(0.4,0,0.2,1);
            overflow: hidden;
        }
        .card-glass:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 60px rgba(88,28,135,0.15);
            border-color: rgba(168,85,247,0.25);
        }

        /* ==================== PAGE HERO (inner pages) ==================== */
        .page-hero {
            position: relative;
            padding: 100px 0 80px;
            background: linear-gradient(135deg, #3b0764 0%, #581c87 40%, #6b21a8 70%, #4c1d95 100%);
            overflow: hidden;
        }
        .page-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .page-hero::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 60px;
            background: #faf5ff;
            clip-path: ellipse(55% 100% at 50% 100%);
        }

        .page-hero-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.25;
        }

        /* ==================== AOS OVERRIDES ==================== */
        [data-aos] { pointer-events: none; }
        [data-aos].aos-animate { pointer-events: auto; }

        /* ==================== DIVIDER ==================== */
        .gold-divider {
            width: 60px;
            height: 3px;
            background: linear-gradient(90deg, #f59e0b, #d97706);
            border-radius: 3px;
            margin: 16px 0;
        }

        /* ==================== GRADIENT TEXT ==================== */
        .text-gradient {
            background: linear-gradient(135deg, #7e22ce 0%, #f59e0b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ==================== LOADING PROGRESS ==================== */
        #page-progress {
            position: fixed;
            top: 0;
            left: 0;
            height: 3px;
            background: linear-gradient(90deg, #7e22ce, #f59e0b, #7e22ce);
            background-size: 200% auto;
            z-index: 9999;
            transition: width 0.3s ease;
            animation: shimmer 2s linear infinite;
        }

        /* ==================== BACK TO TOP ==================== */
        #back-to-top {
            position: fixed;
            bottom: 100px;
            right: 24px;
            z-index: 500;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: linear-gradient(135deg, #7e22ce, #581c87);
            color: #fff;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(126,34,206,0.4);
            transition: all 0.3s ease;
            opacity: 0;
            transform: translateY(20px);
        }
        #back-to-top.visible {
            opacity: 1;
            transform: translateY(0);
        }
        #back-to-top:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(126,34,206,0.5);
        }

        /* ==================== GLOBAL PREMIUM ENHANCEMENTS ==================== */
        /* Dynamic Button Pulse & Shimmer */
        .btn-primary, .btn-gold, .btn-outline-white, .btn-donate {
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        .btn-primary::before, .btn-gold::before, .btn-outline-white::before, .btn-donate::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: -1;
        }
        .btn-primary:hover::before, .btn-gold:hover::before, .btn-outline-white:hover::before, .btn-donate:hover::before {
            left: 100%;
        }

        /* Glassmorphic interactive input focus rings */
        input[type="text"], input[type="email"], select, textarea {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
        }
        input[type="text"]:focus, input[type="email"]:focus, select:focus, textarea:focus {
            border-color: #a855f7 !important;
            box-shadow: 0 0 0 4px rgba(168, 85, 247, 0.15) !important;
            background: #fff !important;
        }

        /* Soft Hover for static image containers */
        .img-zoom {
            transition: transform 0.8s cubic-bezier(0.16, 1, 0.3, 1) !important;
        }
        .img-zoom:hover {
            transform: scale(1.06) !important;
        }

        /* Continuous micro-animations for elements in viewport */
        .animate-float-slow {
            animation: floatSlow 8s ease-in-out infinite;
        }
        .animate-float-fast {
            animation: floatFast 4s ease-in-out infinite;
        }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(0.5deg); }
        }
        @keyframes floatFast {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-6px); }
        }

        /* Glassmorphic Cards enhanced highlights */
        .card-glass {
            box-shadow: 0 8px 32px rgba(88, 28, 135, 0.04);
            border: 1px solid rgba(168, 85, 247, 0.08);
        }
        .card-glass:hover {
            border-color: rgba(168, 85, 247, 0.25) !important;
            box-shadow: 0 20px 40px rgba(88, 28, 135, 0.12) !important;
            transform: translateY(-5px) scale(1.01) !important;
        }

        /* ==================== PROFESSIONAL DROPDOWN STYLING ==================== */
        .nav-dropdown-wrapper {
            position: relative;
            display: inline-block;
        }

        .nav-dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 500;
            font-family: 'Outfit', sans-serif;
            letter-spacing: 0.02em;
            border-radius: 8px;
            transition: all 0.25s ease;
            color: #4c1d95;
            background: transparent;
            border: none;
            cursor: pointer;
        }

        .site-header.top.page-has-hero .nav-dropdown-trigger {
            color: rgba(255, 255, 255, 0.9);
        }

        .nav-dropdown-trigger:hover, .nav-dropdown-trigger.active {
            color: #7e22ce;
            background: rgba(168, 85, 247, 0.08);
        }

        .site-header.top.page-has-hero .nav-dropdown-trigger:hover, .site-header.top.page-has-hero .nav-dropdown-trigger.active {
            color: #fde68a;
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-dropdown-trigger:hover .trigger-icon, .nav-dropdown-trigger.active .trigger-icon {
            transform: rotate(180deg);
        }

        /* Dropdown Menu Box */
        .nav-dropdown-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(10px);
            opacity: 0;
            visibility: hidden;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(168, 85, 247, 0.15);
            border-radius: 16px;
            padding: 10px;
            min-width: 280px;
            box-shadow: 0 15px 40px rgba(88, 28, 135, 0.15);
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 4px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .nav-dropdown-wrapper:hover .nav-dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(4px);
            pointer-events: auto;
        }

        /* Dropdown Item */
        .nav-dropdown-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            border-radius: 12px;
            color: #3b0764;
            text-decoration: none;
            transition: all 0.2s ease;
            text-align: left;
        }

        .nav-dropdown-item:hover {
            background: rgba(168, 85, 247, 0.06);
            transform: translateX(4px);
        }

        .item-icon-box {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: rgba(126, 34, 206, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7e22ce;
            transition: all 0.2s ease;
            flex-shrink: 0;
        }

        .nav-dropdown-item:hover .item-icon-box {
            background: #7e22ce;
            color: #fff;
        }

        .item-title {
            font-family: 'Outfit', sans-serif;
            font-size: 0.85rem;
            font-weight: 600;
            color: #3b0764;
            line-height: 1.2;
        }

        .item-desc {
            font-family: 'Inter', sans-serif;
            font-size: 0.7rem;
            color: #9ca3af;
            margin-top: 1px;
            line-height: 1.2;
        }
    </style>
</head>
<body class="<?php echo ($current_page === 'index.php' || $current_page === '') ? 'has-transparent-header' : ''; ?>">

    <!-- Page Progress Bar -->
    <div id="page-progress" style="width:0%"></div>

    <!-- NAVIGATION HEADER -->
    <header id="site-header" class="site-header <?php echo ($current_page === 'index.php' || $current_page === '') ? 'top page-has-hero' : 'top'; ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between" style="height: var(--nav-height)">
                <!-- Logo -->
                <a href="/ROYALCMS/" class="flex items-center gap-4 group" style="text-decoration:none">
                    <div class="relative">
                        <img src="<?php echo htmlspecialchars($settings['logo']); ?>" alt="Royal Village International Foundation Logo" class="h-14 w-14 object-contain transition-transform duration-300 group-hover:scale-105" />
                        <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-gradient-to-br from-yellow-400 to-yellow-600 rounded-full opacity-80"></div>
                    </div>
                    <div class="hidden lg:block">
                        <div class="logo-name leading-tight text-lg">Royal Village International Foundation</div>
                        <div class="logo-tag text-xs">Empowering Africa Through Education</div>
                    </div>
                    <div class="hidden sm:block lg:hidden">
                        <div class="logo-name leading-tight">RVIF</div>
                        <div class="logo-tag">Royal Village Int'l</div>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <nav class="hidden xl:flex items-center gap-1.5">
                    <a href="/ROYALCMS/index.php" class="<?php echo navClass('index.php', $current_page); ?>">Home</a>
                    
                    <!-- Dropdown: About Us -->
                    <div class="nav-dropdown-wrapper">
                        <button class="nav-dropdown-trigger <?php echo in_array($current_page, ['about.php', 'team.php', 'partners.php']) ? 'active' : ''; ?>">
                            About Us <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200 trigger-icon"></i>
                        </button>
                        <div class="nav-dropdown-menu">
                            <a href="/ROYALCMS/about.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="info" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Who We Are</div>
                                    <div class="item-desc">Our mission, values, and vision</div>
                                </div>
                            </a>
                            <a href="/ROYALCMS/team.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="users" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Meet the Team</div>
                                    <div class="item-desc">The leadership and dedicated staff</div>
                                </div>
                            </a>
                            <a href="/ROYALCMS/partners.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="handshake" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Our Partners</div>
                                    <div class="item-desc">Universities and support networks</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown: Our Impact -->
                    <div class="nav-dropdown-wrapper">
                        <button class="nav-dropdown-trigger <?php echo in_array($current_page, ['our-work.php', 'beneficiaries.php', 'impact.php']) ? 'active' : ''; ?>">
                            Our Impact <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200 trigger-icon"></i>
                        </button>
                        <div class="nav-dropdown-menu">
                            <a href="/ROYALCMS/our-work.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="heart" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Our Work</div>
                                    <div class="item-desc">Ongoing support and outreach</div>
                                </div>
                            </a>
                            <a href="/ROYALCMS/beneficiaries.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="graduation-cap" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Scholars Database</div>
                                    <div class="item-desc">Meet our sponsored students</div>
                                </div>
                            </a>
                            <a href="/ROYALCMS/impact.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="bar-chart-2" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Impact Statistics</div>
                                    <div class="item-desc">Numbers, metrics, and updates</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <!-- Dropdown: Resources -->
                    <div class="nav-dropdown-wrapper">
                        <button class="nav-dropdown-trigger <?php echo in_array($current_page, ['programs.php', 'blog.php']) ? 'active' : ''; ?>">
                            Resources <i data-lucide="chevron-down" class="w-3.5 h-3.5 transition-transform duration-200 trigger-icon"></i>
                        </button>
                        <div class="nav-dropdown-menu" style="min-width: 240px;">
                            <a href="/ROYALCMS/programs.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="briefcase" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">Programs Roster</div>
                                    <div class="item-desc">Active educational tracks</div>
                                </div>
                            </a>
                            <a href="/ROYALCMS/blog.php" class="nav-dropdown-item">
                                <div class="item-icon-box"><i data-lucide="file-text" class="w-4 h-4"></i></div>
                                <div>
                                    <div class="item-title">News & Stories</div>
                                    <div class="item-desc">Updates from our communities</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <a href="/ROYALCMS/contact.php" class="<?php echo navClass('contact.php', $current_page); ?>">Contact</a>
                </nav>

                <div class="flex items-center gap-3">
                    <a href="/ROYALCMS/donate.php" class="btn-donate hidden sm:inline-flex">
                        <i data-lucide="heart" class="w-4 h-4"></i> Donate
                    </a>
                    <!-- Mobile Hamburger -->
                    <button id="mobile-menu-btn" class="xl:hidden p-2.5 rounded-xl transition" style="color: inherit" aria-label="Toggle menu">
                        <i data-lucide="menu" id="hamburger-icon" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu">
            <div class="px-4 py-4 space-y-1 max-h-[75vh] overflow-y-auto">
                <div style="font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;color:#9ca3af;letter-spacing:0.1em;text-transform:uppercase;padding:8px 16px 4px;">Main Portal</div>
                <a href="/ROYALCMS/index.php" class="<?php echo mobileNavClass('index.php', $current_page); ?>">Home</a>
                <a href="/ROYALCMS/contact.php" class="<?php echo mobileNavClass('contact.php', $current_page); ?>">Contact Us</a>

                <div style="font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;color:#9ca3af;letter-spacing:0.1em;text-transform:uppercase;padding:12px 16px 4px;border-top:1px solid rgba(168,85,247,0.06);margin-top:6px;">About RVIF</div>
                <a href="/ROYALCMS/about.php" class="<?php echo mobileNavClass('about.php', $current_page); ?>">Who We Are</a>
                <a href="/ROYALCMS/team.php" class="<?php echo mobileNavClass('team.php', $current_page); ?>">Meet the Team</a>
                <a href="/ROYALCMS/partners.php" class="<?php echo mobileNavClass('partners.php', $current_page); ?>">Our Partners</a>

                <div style="font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;color:#9ca3af;letter-spacing:0.1em;text-transform:uppercase;padding:12px 16px 4px;border-top:1px solid rgba(168,85,247,0.06);margin-top:6px;">Our Impact</div>
                <a href="/ROYALCMS/our-work.php" class="<?php echo mobileNavClass('our-work.php', $current_page); ?>">Our Work</a>
                <a href="/ROYALCMS/beneficiaries.php" class="<?php echo mobileNavClass('beneficiaries.php', $current_page); ?>">Scholars Database</a>
                <a href="/ROYALCMS/impact.php" class="<?php echo mobileNavClass('impact.php', $current_page); ?>">Impact Statistics</a>

                <div style="font-family:'Outfit',sans-serif;font-size:0.65rem;font-weight:700;color:#9ca3af;letter-spacing:0.1em;text-transform:uppercase;padding:12px 16px 4px;border-top:1px solid rgba(168,85,247,0.06);margin-top:6px;">Resources</div>
                <a href="/ROYALCMS/programs.php" class="<?php echo mobileNavClass('programs.php', $current_page); ?>">Programs Roster</a>
                <a href="/ROYALCMS/blog.php" class="<?php echo mobileNavClass('blog.php', $current_page); ?>">News & Stories</a>
                
                <div class="pt-4 pb-1">
                    <a href="/ROYALCMS/donate.php" class="btn-donate w-full justify-center">
                        <i data-lucide="heart" class="w-4 h-4"></i> Donate Now
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Back to Top Button -->
    <button id="back-to-top" aria-label="Back to top">
        <i data-lucide="chevron-up" class="w-5 h-5"></i>
    </button>

    <!-- Main Content Area -->
    <main>
