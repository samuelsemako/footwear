<?php
// templates/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$is_admin = isset($_SESSION['admin_id']);

// Calculate dynamic base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) ? "https://" : "http://";
$host = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'localhost';
$dir = isset($_SERVER['SCRIPT_NAME']) ? dirname($_SERVER['SCRIPT_NAME']) : '';
$dir = str_replace('\\', '/', $dir);
$dir = ($dir === '/') ? '' : $dir;
$base_url = $protocol . $host . $dir;

// Default SEO variables if not specified by the page
$seo_title = isset($seo_title) ? $seo_title : "KlassicHighdee Footwear";
$seo_desc = isset($seo_desc) ? $seo_desc : "KlassicHighdee makes high-quality custom bespoke shoes by hand for celebrities and VIPs. Elevate your footwear style with Nigeria's premium custom shoemaker.";
$seo_url = isset($seo_url) ? $seo_url : $protocol . $host . (isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '');
$seo_image = isset($seo_image) ? $seo_image : $base_url . "/public/uploads/hero-thumbnail.jpg";
$seo_type = isset($seo_type) ? $seo_type : "website";

// Normalize relative image paths to absolute URLs for social share cards
if (!preg_match('/^https?:\/\//i', $seo_image)) {
    $seo_image = $base_url . '/' . ltrim($seo_image, '/');
}
?>
<!DOCTYPE html>
<html lang="en" class="h-full bg-[#130b07] selection:bg-[#dfba6b] selection:text-[#130b07]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    
    <!-- Primary SEO Meta Tags -->
    <title><?= htmlspecialchars($seo_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($seo_desc) ?>">
    
    <!-- Favicon / Brand Icons -->
    <link rel="icon" type="image/png" href="<?= $base_url ?>/public/logo.png">
    <link rel="shortcut icon" type="image/png" href="<?= $base_url ?>/public/logo.png">
    <link rel="apple-touch-icon" href="<?= $base_url ?>/public/logo.png">
    
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= htmlspecialchars($seo_url) ?>">
    
    <!-- Open Graph / Facebook / LinkedIn Meta Tags -->
    <meta property="og:locale" content="en_NG">
    <meta property="og:site_name" content="KlassicHighdee">
    <?php if ($seo_type === 'product'): ?>
        <meta property="og:type" content="product">
    <?php else: ?>
        <meta property="og:type" content="website">
    <?php endif; ?>
    <meta property="og:title" content="<?= htmlspecialchars($seo_title) ?>">
    <meta property="og:description" content="<?= htmlspecialchars($seo_desc) ?>">
    <meta property="og:url" content="<?= htmlspecialchars($seo_url) ?>">
    <meta property="og:image" content="<?= htmlspecialchars($seo_image) ?>">
    <?php if (strpos($seo_image, 'https://') === 0): ?>
        <meta property="og:image:secure_url" content="<?= htmlspecialchars($seo_image) ?>">
    <?php endif; ?>
    <meta property="og:image:alt" content="<?= htmlspecialchars($seo_title) ?>">
    
    <?php if ($seo_type === 'product' && isset($seo_product)): ?>
        <!-- Rich Product Open Graph Data -->
        <meta property="product:price:amount" content="<?= $seo_product['price'] ?>">
        <meta property="product:price:currency" content="NGN">
        <meta property="product:availability" content="instock">
        <meta property="product:brand" content="KlassicHighdee">
        <meta property="product:condition" content="new">
        <meta property="product:retailer_item_id" content="KH-SHOE-<?= $seo_product['id'] ?>">
        <?php if (!empty($seo_product['type'])): ?>
            <meta property="product:category" content="<?= htmlspecialchars($seo_product['type']) ?>">
        <?php endif; ?>
    <?php endif; ?>
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= htmlspecialchars($seo_title) ?>">
    <meta name="twitter:description" content="<?= htmlspecialchars($seo_desc) ?>">
    <meta name="twitter:image" content="<?= htmlspecialchars($seo_image) ?>">
    <?php if ($seo_type === 'product' && isset($seo_product)): ?>
        <!-- Rich Twitter Card Product Data -->
        <meta name="twitter:label1" content="Price">
        <meta name="twitter:data1" content="₦<?= number_format($seo_product['price'], 2) ?>">
        <meta name="twitter:label2" content="Availability">
        <meta name="twitter:data2" content="In Stock">
    <?php endif; ?>

    <!-- Schema.org JSON-LD Structured Data -->
    <?php if ($seo_type === 'product' && isset($seo_product)): ?>
        <!-- Product Structured Data -->
        <script type="application/ld+json">
        {
          "@context": "https://schema.org/",
          "@type": "Product",
          "name": "<?= htmlspecialchars($seo_product['name']) ?>",
          "image": [
            "<?= htmlspecialchars($seo_image) ?>"
            <?php if (!empty($seo_product['top_view_img'])): ?>,"<?= htmlspecialchars($base_url . '/' . ltrim($seo_product['top_view_img'], '/')) ?>"<?php endif; ?>
            <?php if (!empty($seo_product['sole_view_img'])): ?>,"<?= htmlspecialchars($base_url . '/' . ltrim($seo_product['sole_view_img'], '/')) ?>"<?php endif; ?>
          ],
          "description": "<?= htmlspecialchars(strip_tags($seo_product['description'])) ?>",
          "sku": "KH-SHOE-<?= $seo_product['id'] ?>",
          "brand": {
            "@type": "Brand",
            "name": "KlassicHighdee"
          },
          "offers": {
            "@type": "Offer",
            "url": "<?= htmlspecialchars($seo_url) ?>",
            "priceCurrency": "NGN",
            "price": "<?= $seo_product['price'] ?>",
            "itemCondition": "https://schema.org/NewCondition",
            "availability": "https://schema.org/InStock",
            "seller": {
              "@type": "LocalBusiness",
              "name": "KlassicHighdee",
              "image": "<?= htmlspecialchars($seo_image) ?>",
              "telephone": "+2348107244380",
              "priceRange": "₦₦₦",
              "address": {
                "@type": "PostalAddress",
                "streetAddress": "2.No 146, lafenwa-Ayobo Road , Aparadija Cele bus stop",
                "addressLocality": "Ota",
                "addressRegion": "Ogun State",
                "postalCode": "112101",
                "addressCountry": "NG"
              }
            }
          }
        }
        </script>
    <?php else: ?>
        <!-- Shoe Store LocalBusiness Structured Data -->
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "ShoeStore",
          "name": "KlassicHighdee",
          "image": "<?= htmlspecialchars($seo_image) ?>",
          "@id": "<?= htmlspecialchars($base_url) ?>/#store",
          "url": "<?= htmlspecialchars($base_url) ?>/",
          "telephone": "+2348107244380",
          "priceRange": "₦₦₦",
          "address": {
            "@type": "PostalAddress",
            "streetAddress": "2.No 146, lafenwa-Ayobo Road , Aparadija Cele bus stop",
            "addressLocality": "Ota",
            "addressRegion": "Ogun State",
            "postalCode": "112101",
            "addressCountry": "NG"
          },
          "geo": {
            "@type": "GeoCoordinates",
            "latitude": 6.6225,
            "longitude": 3.2384
          },
          "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": [
              "Monday",
              "Tuesday",
              "Wednesday",
              "Thursday",
              "Friday",
              "Saturday"
            ],
            "opens": "09:00",
            "closes": "18:00"
          },
          "sameAs": [
            "https://instagram.com/klassichighdee_footwears",
            "https://facebook.com/klassichighdee.footwears",
            "https://tiktok.com/@klassichighdee_footwear",
            "https://snapchat.com/add/klassichighdee"
          ]
        }
        </script>
    <?php endif; ?>
    
    <!-- Google Fonts: Cormorant Garamond (Serif) & Inter (Sans-Serif) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        serif: ['"Cormorant Garamond"', 'serif'],
                        sans: ['"Inter"', 'sans-serif'],
                    },
                    colors: {
                        coffee: {
                            darkest: '#0c0705',
                            dark: '#130b07',
                            medium: '#23150e',
                            light: '#352117',
                            latte: '#b5a499',
                        },
                        luxury: {
                            gold: '#dfba6b',
                            goldlight: '#f3d081',
                            golddark: '#b58c3d',
                            cream: '#fcfaf7',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom 3D & Dark Animation Engines -->
    <style>
        /* 3D Scene Configurations */
        .scene-3d {
            perspective: 1200px;
        }
        .preserve-3d {
            transform-style: preserve-3d;
        }
        .backface-hidden {
            backface-visibility: hidden;
            -webkit-backface-visibility: hidden;
        }
        
        /* Floating animations */
        @keyframes float-slow {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-12px) rotate(1deg); }
        }
        @keyframes float-medium {
            0%, 100% { transform: translateY(0px) scale(1); }
            50% { transform: translateY(-8px) scale(1.01); }
        }
        @keyframes pulse-gold-glow {
            0%, 100% { box-shadow: 0 0 15px rgba(223, 186, 107, 0.1); }
            50% { box-shadow: 0 0 25px rgba(223, 186, 107, 0.25); }
        }
        
        .animate-float-slow {
            animation: float-slow 7s ease-in-out infinite;
        }
        .animate-float-medium {
            animation: float-medium 4s ease-in-out infinite;
        }
        .animate-pulse-glow {
            animation: pulse-gold-glow 3s ease-in-out infinite;
        }
        
        /* 3D Tilt Card Effects */
        .tilt-card {
            transition: transform 0.1s ease-out, box-shadow 0.3s ease;
            transform-style: preserve-3d;
        }
        
        /* Dynamic Gold Button Hover Effects */
        .btn-gold-gradient {
            background: linear-gradient(135deg, #b58c3d, #dfba6b, #b58c3d);
            background-size: 200% 200%;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-gold-gradient:hover {
            background-position: 100% 100%;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(223, 186, 107, 0.25);
        }
        
        /* Hide scrollbars */
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="font-sans text-[#fcfaf7] bg-[#130b07] min-h-full flex flex-col antialiased">

    <!-- Sticky Blurred Translucent Navigation Bar -->
    <header class="sticky top-0 z-50 w-full bg-[#130b07]/60 backdrop-blur-xl border-b border-[#dfba6b]/15 shadow-lg transition-all duration-300">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 md:px-8 h-16 flex items-center justify-between">
            
            <!-- Brand Logo / Wordmark -->
            <a href="index.php" class="flex items-center space-x-3 select-none group">
                <div class="h-8 w-8 overflow-hidden rounded-full border border-[#dfba6b]/30 bg-[#0c0705] flex-shrink-0 flex items-center justify-center p-0.5 group-hover:border-[#dfba6b]/60 transition-colors duration-300">
                    <img src="<?= $base_url ?>/public/logo.png" alt="KlassicHighdee Logo" class="h-full w-full object-contain">
                </div>
                <span class="font-serif text-lg md:text-xl font-bold tracking-widest bg-gradient-to-r from-[#b58c3d] via-[#dfba6b] to-[#fcfaf7] bg-clip-text text-transparent transition-transform duration-300 uppercase">
                    KlassicHighdee
                </span>
            </a>
            
            <!-- Desktop/Tablet Nav Links (Shown at 500px viewport and above) -->
            <nav class="hidden min-[500px]:flex items-center space-x-4 md:space-x-6 text-[10px] font-medium tracking-wider uppercase">
                <a href="index.php" class="text-[#b5a499] hover:text-[#dfba6b] px-3 py-1.5 rounded-full hover:bg-[#dfba6b]/10 transition-all duration-300">
                    Showroom
                </a>
                
                <?php if ($is_admin): ?>
                    <a href="dashboard.php" class="bg-[#dfba6b] text-[#130b07] font-semibold px-4 py-2 rounded-full hover:bg-[#f3d081] transition-all duration-300 shadow-md shadow-[#dfba6b]/20">
                        Dashboard
                    </a>
                    <a href="login.php?action=logout" class="text-[#b5a499] hover:text-[#fcfaf7] px-3 py-1.5 transition-colors duration-200">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="index.php#inquiry-section" class="text-[#b5a499] hover:text-[#dfba6b] px-3 py-1.5 rounded-full hover:bg-[#dfba6b]/10 transition-all duration-300">
                        Inquire
                    </a>
                    <a href="login.php" class="border border-[#dfba6b]/40 text-[#dfba6b] px-4 py-2 rounded-full hover:bg-[#dfba6b]/10 transition-all duration-300">
                        Admin
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Mobile Menu Toggle Button (Visible below 500px) -->
            <button 
                id="mobile-menu-toggle"
                onclick="toggleMobileMenu()"
                class="flex min-[500px]:hidden items-center justify-center p-2 rounded-full border border-[#dfba6b]/20 text-[#dfba6b] hover:bg-[#dfba6b]/10 transition-all duration-300 focus:outline-none"
                aria-label="Toggle Menu"
            >
                <!-- Hamburger Icon -->
                <svg id="hamburger-icon" class="w-5 h-5 block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6h16M4 12h16m-7 6h7"></path>
                </svg>
                <!-- Close Icon -->
                <svg id="close-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
            
        </div>

        <!-- Mobile Menu Drawer Overlay -->
        <div 
            id="mobile-drawer"
            class="absolute inset-x-0 top-16 bg-[#130b07]/95 backdrop-blur-2xl border-b border-[#dfba6b]/15 transition-all duration-300 transform -translate-y-[120%] opacity-0 pointer-events-none z-40 py-6 px-6 flex flex-col space-y-4 text-center shadow-xl shadow-black/50 min-[500px]:hidden"
        >
            <a 
                href="index.php" 
                onclick="toggleMobileMenu()"
                class="text-sm font-medium tracking-widest text-[#fcfaf7] hover:text-[#dfba6b] py-2 border-b border-[#dfba6b]/5 transition-colors"
            >
                Showroom
            </a>
            
            <?php if ($is_admin): ?>
                <a 
                    href="dashboard.php" 
                    onclick="toggleMobileMenu()"
                    class="mx-auto bg-[#dfba6b] text-[#130b07] font-semibold px-6 py-2.5 rounded-full hover:bg-[#f3d081] transition-all tracking-wider text-xs shadow-md shadow-[#dfba6b]/20"
                >
                    Dashboard
                </a>
                <a 
                    href="login.php?action=logout" 
                    onclick="toggleMobileMenu()"
                    class="text-xs font-semibold tracking-widest text-[#b5a499] hover:text-[#fcfaf7] py-2 transition-colors"
                >
                    Logout
                </a>
            <?php else: ?>
                <a 
                    href="index.php#inquiry-section" 
                    onclick="toggleMobileMenu()"
                    class="text-sm font-medium tracking-widest text-[#fcfaf7] hover:text-[#dfba6b] py-2 border-b border-[#dfba6b]/5 transition-colors"
                >
                    Inquire
                </a>
                <a 
                    href="login.php" 
                    onclick="toggleMobileMenu()"
                    class="mx-auto border border-[#dfba6b]/40 text-[#dfba6b] px-6 py-2.5 rounded-full hover:bg-[#dfba6b]/10 transition-all tracking-wider text-xs"
                >
                    Admin Login
                </a>
            <?php endif; ?>
        </div>
    </header>

    <script>
        function toggleMobileMenu() {
            const drawer = document.getElementById('mobile-drawer');
            const hamburger = document.getElementById('hamburger-icon');
            const close = document.getElementById('close-icon');
            
            if (!drawer) return;

            const isOpen = !drawer.classList.contains('-translate-y-[120%]');
            
            if (isOpen) {
                drawer.classList.add('-translate-y-[120%]', 'opacity-0', 'pointer-events-none');
                drawer.classList.remove('translate-y-0', 'opacity-100');
                hamburger.classList.remove('hidden');
                hamburger.classList.add('block');
                close.classList.remove('block');
                close.classList.add('hidden');
            } else {
                drawer.classList.remove('-translate-y-[120%]', 'opacity-0', 'pointer-events-none');
                drawer.classList.add('translate-y-0', 'opacity-100');
                hamburger.classList.remove('block');
                hamburger.classList.add('hidden');
                close.classList.remove('hidden');
                close.classList.add('block');
            }
        }
    </script>

    <!-- Main Content wrapper to push footer down -->
    <main class="flex-grow">
