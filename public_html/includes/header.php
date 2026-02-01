<?php
/**
 * Header Component
 */
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo esc(getPageDescription(getCurrentPage())); ?>">
    <meta name="keywords" content="pharmaceutical, bulk drugs, API, manufacturing, quality">
    <meta name="author" content="">
    <meta name="robots" content="index, follow">
    
    <?php $__page = getCurrentPage(); $__canonical = getCanonicalUrl($__page); ?>
    <!-- Canonical -->
    <link rel="canonical" href="<?php echo esc($__canonical); ?>">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo esc($__canonical); ?>">
    <meta property="og:title" content="<?php echo esc(getPageTitle($__page)); ?>">
    <meta property="og:description" content="<?php echo esc(getPageDescription($__page)); ?>">
    <meta property="og:image" content="<?php echo ASSETS_URL; ?>/images/og-image.png">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="<?php echo esc(getPageTitle($__page)); ?>">
    <meta property="twitter:description" content="<?php echo esc(getPageDescription($__page)); ?>">
    <meta property="twitter:image" content="<?php echo ASSETS_URL; ?>/images/og-image.png">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?php echo ASSETS_URL; ?>/images/favicon.png">

    <!-- JSON-LD Organization Schema -->
    <?php if (isset($organizationSchema)) : ?>
    <script type="application/ld+json">
    <?php echo json_encode($organizationSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
    </script>
    <?php endif; ?>
    
    <!-- JSON-LD Breadcrumbs Schema -->
    <?php if (isset($breadcrumbsSchema)) : ?>
    <script type="application/ld+json">
    <?php echo json_encode($breadcrumbsSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
    </script>
    <?php endif; ?>
    
    <!-- Tailwind CSS with Custom Configuration -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            primary: '#1B93AA',
                            secondary: '#E7E640',
                            accent: '#E7E640',
                            light: '#F8FAFC',
                            dark: '#0F172A',
                            text: '#475569',
                        }
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                        'heading': ['Montserrat', 'Inter', 'sans-serif'],
                        'accent': ['Playfair Display', 'Georgia', 'serif'],
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.6s ease-out forwards',
                        'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                        'fade-in-down': 'fadeInDown 0.6s ease-out forwards',
                        'slide-in-left': 'slideInLeft 0.6s ease-out forwards',
                        'slide-in-right': 'slideInRight 0.6s ease-out forwards',
                        'scale-in': 'scaleIn 0.5s ease-out forwards',
                        'float': 'float 3s ease-in-out infinite',
                        'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                        'ken-burns': 'kenBurns 20s ease-in-out infinite alternate',
                    }
                }
            }
        }
    </script>
    
    <!-- AOS - Animate On Scroll Library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Preload Hero Carousel Images -->
    <link rel="preload" as="image" href="<?php echo ASSETS_URL; ?>/images/hero1.jpg">
    <link rel="preload" as="image" href="<?php echo ASSETS_URL; ?>/images/hero2.png">
    <link rel="preload" as="image" href="<?php echo ASSETS_URL; ?>/images/hero3.png">
    <link rel="preload" as="image" href="<?php echo ASSETS_URL; ?>/images/hero4.jpg">
    
    <!-- Google Fonts - Inter, Playfair Display (Mercury alternative), Montserrat (Gotham alternative) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/tailwind.min.css">
    
    <!-- Main Styles -->
    <link rel="stylesheet" href="<?php echo ASSETS_URL; ?>/css/carousel.css">
    
    <title><?php echo esc(getPageTitle(getCurrentPage())); ?></title>
    
    <style>
        /* Font Family Definitions - DK Pharmachem Style */
        :root {
            --font-body: 'Inter', system-ui, sans-serif;
            --font-heading: 'Montserrat', 'Inter', sans-serif;
            --font-accent: 'Playfair Display', Georgia, serif;
        }
        
        * {
            font-family: var(--font-body);
        }
        
        h1, h2, h3, h4, h5, h6 {
            font-family: var(--font-heading);
        }
        
        .font-accent, .font-serif {
            font-family: var(--font-accent);
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #1B94AB;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #0f5c6b;
        }
        
        /* Smooth scroll for entire page */
        html {
            scroll-behavior: smooth;
        }
        
        /* Page loader */
        .page-loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #1B94AB 0%, #0f5c6b 100%);
            z-index: 9999;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }
        .page-loader.hidden {
            opacity: 0;
            visibility: hidden;
        }
        .loader-logo {
            max-width: 120px;
            max-height: 120px;
            width: auto;
            height: auto;
            margin-bottom: 20px;
            animation: logoGlow 2s ease-in-out infinite;
            filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3));
        }
        .loader-text {
            color: white;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
            animation: fadeInUp 1s ease-out;
            opacity: 0;
            animation-fill-mode: forwards;
            animation-delay: 0.5s;
        }
        .loading-dots {
            display: inline-block;
            animation: dots 1.4s infinite;
        }
        @keyframes logoGlow {
            0%, 100% { 
                transform: translateY(0) scale(1);
                opacity: 0.8;
                filter: drop-shadow(0 8px 16px rgba(0,0,0,0.3)) brightness(1);
            }
            50% { 
                transform: translateY(-15px) scale(1.1);
                opacity: 1;
                filter: drop-shadow(0 12px 24px rgba(0,0,0,0.4)) brightness(1.2);
            }
        }
        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60%, 100% { content: '...'; }
        }
        .loader-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 1; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        
        /* Custom animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 5px rgba(27, 148, 171, 0.5); }
            50% { box-shadow: 0 0 20px rgba(27, 148, 171, 0.8), 0 0 30px rgba(27, 148, 171, 0.4); }
        }
        @keyframes kenBurns {
            0% { transform: scale(1) translate(0, 0); }
            100% { transform: scale(1.1) translate(-2%, -2%); }
        }
        
        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #1B94AB 0%, #0f5c6b 50%, #1B94AB 100%);
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: gradientShift 3s ease-in-out infinite;
        }
        @keyframes gradientShift {
            0%, 100% { background-position: 0% center; }
            50% { background-position: 100% center; }
        }
        
        /* Button hover effects */
        .btn-premium {
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s ease;
        }
        .btn-premium:hover::before {
            left: 100%;
        }
        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 40px rgba(27, 148, 171, 0.4);
        }
        
        /* Card hover lift effect */
        .card-lift {
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .card-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        /* Link underline animation */
        .nav-link {
            position: relative;
        }
        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: #1B94AB;
            transition: width 0.3s ease;
        }
        .nav-link:hover::after {
            width: 100%;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-700 overflow-x-hidden">
    <!-- Page Loader -->
    <div class="page-loader" id="page-loader">
        <img src="<?php echo ASSETS_URL; ?>/images/favicon.png" alt="Loading..." class="loader-logo">
        <div class="loader-text">
            Loading<span class="loading-dots">...</span>
        </div>
    </div>
    
    <!-- Skip to main content -->
    <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 bg-brand-primary text-white px-4 py-2 rounded z-50">Skip to main content</a>
