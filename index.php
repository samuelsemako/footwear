<?php
// index.php

require_once 'config/database.php';

// Fetch first 10 published shoes, sorted by newest arrivals
try {
    $stmt = $pdo->prepare("SELECT * FROM shoes WHERE status = 'published' ORDER BY created_at DESC LIMIT 10 OFFSET 0");
    $stmt->execute();
    $shoes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $shoes = [];
}

// Determine if there are more shoes to load initially
$totalShoesCount = 0;
try {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM shoes WHERE status = 'published'");
    $countStmt->execute();
    $totalShoesCount = intval($countStmt->fetchColumn());
} catch (PDOException $e) {
    error_log($e->getMessage());
}
$hasMoreInitial = $totalShoesCount > count($shoes);

// Custom SEO tags for the homepage
if (!empty($shoes)) {
    $seo_image = $shoes[0]['side_view_img'];
}

require_once 'templates/header.php';
?>

<!-- Ambient Floating Blur Auras -->
<div class="relative overflow-hidden w-full bg-[#130b07]">
    <div class="absolute top-10 left-[-10%] w-[40vw] h-[40vw] max-w-md bg-[#dfba6b]/10 rounded-full blur-[110px] pointer-events-none animate-float-slow"></div>
    <div class="absolute top-[20%] right-[-10%] w-[45vw] h-[45vw] max-w-md bg-[#b58c3d]/8 rounded-full blur-[130px] pointer-events-none animate-float-medium" style="animation-delay: 2s;"></div>

    <!-- Lively Luxury Hero Introduction -->
    <section class="relative max-w-6xl mx-auto px-4 md:px-8 py-12 md:py-24 flex flex-col items-center justify-center text-center z-10">
        
        <!-- Animated Badge -->
        <span class="inline-flex items-center space-x-2 bg-[#dfba6b]/10 border border-[#dfba6b]/30 px-4 py-1.5 rounded-full text-[9px] sm:text-[10px] uppercase tracking-widest text-[#dfba6b] font-semibold mb-6 animate-pulse-glow">
            <span>✨</span>
            <span>Handmade Custom Shoe Gallery</span>
        </span>
        
        <!-- Simplified Responsive Title -->
        <h1 class="font-serif text-3xl sm:text-5xl md:text-7xl font-extrabold text-[#fcfaf7] leading-tight max-w-4xl mb-6 tracking-tight animate-float-medium">
            Handmade Custom Shoes for
            <span class="block bg-gradient-to-r from-[#b58c3d] via-[#dfba6b] to-[#fcfaf7] bg-clip-text text-transparent pb-2">
                Celebrities & VIPs
            </span>
        </h1>
        
        <p class="font-sans text-xs sm:text-sm md:text-base text-coffee-latte font-light tracking-wide max-w-2xl leading-relaxed mb-8 sm:mb-10 px-2">
            Welcome to KlassicHighdee. We make high-quality custom shoes by hand. Each pair is specially made to fit you perfectly. Hover over any shoe to look closely at it.
        </p>
        
        <!-- Simplified Responsive CTA Buttons -->
        <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 w-full sm:w-auto px-4 sm:px-0">
            <a 
                href="#showroom-section" 
                class="btn-gold-gradient text-[#130b07] text-[10px] sm:text-[11px] tracking-widest uppercase font-bold px-8 py-4 rounded-full shadow-lg text-center"
            >
                View Collection
            </a>
            <a 
                href="#inquiry-section" 
                class="bg-transparent text-[#dfba6b] border border-[#dfba6b]/45 text-[10px] sm:text-[11px] tracking-widest uppercase font-bold px-8 py-4 rounded-full hover:bg-[#dfba6b]/10 hover:shadow-md hover:scale-105 transition-all duration-300 text-center"
            >
                Order Custom Shoes
            </a>
        </div>
        
        <div class="w-16 h-[2px] bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] mt-10 sm:mt-14 rounded-full"></div>
    </section>
</div>

<!-- Public Grid Showcase Section -->
<section id="showroom-section" class="max-w-6xl mx-auto px-4 md:px-8 pb-20 sm:pb-28 relative z-10">
    <div class="text-center mb-12 sm:mb-16">
        <h2 class="font-serif text-2xl sm:text-3xl font-light text-[#dfba6b] tracking-wider uppercase">Our Shoes</h2>
        <p class="text-[10px] sm:text-xs text-coffee-latte mt-2 font-light">Click on any shoe to see all views and details</p>
    </div>

    <?php if (empty($shoes)): ?>
        <!-- Simplified Empty State -->
        <div class="border border-[#dfba6b]/20 bg-[#1c110a]/70 backdrop-blur-md rounded-3xl p-8 sm:p-12 text-center max-w-sm sm:max-w-md mx-auto shadow-xl shadow-black/40">
            <div class="text-4xl mb-4 animate-bounce">👟</div>
            <span class="font-serif text-xl sm:text-2xl font-light text-[#fcfaf7] block mb-2">No Shoes Added Yet</span>
            <p class="text-xs text-coffee-latte font-light leading-relaxed mb-6">
                We are currently uploading new custom designs. Please check back soon, or log in to manage the collection.
            </p>
            <a href="login.php" class="inline-block btn-gold-gradient text-[#130b07] text-[10px] tracking-widest uppercase font-semibold px-8 py-3.5 rounded-full hover:shadow-lg transition-all duration-300">
                Admin Access
            </a>
        </div>
    <?php else: ?>
        <!-- Elegant Horizontal Pill Filter Bar -->
        <div class="flex items-center justify-start md:justify-center mb-12 overflow-x-auto no-scrollbar py-2 px-4 -mx-4 md:mx-0 max-w-full">
            <div class="flex flex-nowrap space-x-2 bg-[#1c110a]/50 backdrop-blur-md p-1.5 rounded-full border border-[#dfba6b]/15 shadow-inner">
                <button 
                    onclick="filterCollection('all')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-semibold tracking-widest uppercase transition-all duration-300 bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] text-[#130b07] shadow-sm shadow-[#dfba6b]/20"
                    data-filter="all"
                >
                    All
                </button>
                <button 
                    onclick="filterCollection('Loafers')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Loafers"
                >
                    Loafers
                </button>
                <button 
                    onclick="filterCollection('Oxfords')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Oxfords"
                >
                    Oxfords
                </button>
                <button 
                    onclick="filterCollection('Monk Straps')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Monk Straps"
                >
                    Monks
                </button>
                <button 
                    onclick="filterCollection('Chelsea Boots')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Chelsea Boots"
                >
                    Chelsea
                </button>
                <button 
                    onclick="filterCollection('Boots')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Boots"
                >
                    Boots
                </button>
                <button 
                    onclick="filterCollection('Sneakers')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Sneakers"
                >
                    Sneakers
                </button>
                <button 
                    onclick="filterCollection('Sandals & Slippers')"
                    class="filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10"
                    data-filter="Sandals & Slippers"
                >
                    Sandals
                </button>
            </div>
        </div>

        <!-- Grid: 1-column on mobile, 2-column on tablet, 4-column desktop -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-x-4 gap-y-10 sm:gap-x-6 sm:gap-y-14 md:gap-x-8 md:gap-y-16">
            <?php foreach ($shoes as $shoe): ?>
                <a 
                    href="product.php?slug=<?= htmlspecialchars($shoe['slug']) ?>" 
                    class="shoe-card group flex flex-col focus:outline-none transition-all duration-500 ease-out transform scale-100 opacity-100"
                    data-shoe-type="<?= htmlspecialchars($shoe['type']) ?>"
                    onmousemove="handleTilt(event, this)"
                    onmouseleave="resetTilt(this)"
                >
                    <!-- 3D Perspective Card Container -->
                    <div class="scene-3d aspect-[4/5] w-full rounded-2xl sm:rounded-3xl overflow-hidden bg-[#1c110a] border border-[#dfba6b]/10 shadow-xl relative mb-3 sm:mb-4 transition-all duration-300 group-hover:border-[#dfba6b]/30">
                        <img 
                            src="<?= htmlspecialchars($shoe['side_view_img']) ?>" 
                            alt="<?= htmlspecialchars($shoe['name']) ?>" 
                            class="tilt-target h-full w-full object-cover object-center transition-all duration-300 ease-out transform scale-100 pointer-events-none"
                            loading="lazy"
                        >
                    </div>
                    
                    <!-- Product Details -->
                    <div class="flex flex-col space-y-1 px-2">
                        <div class="flex justify-between items-baseline">
                            <span class="text-[8px] uppercase tracking-widest text-[#dfba6b] font-bold"><?= htmlspecialchars($shoe['type']) ?></span>
                        </div>
                        <h3 class="font-serif text-base sm:text-lg font-medium text-[#fcfaf7] group-hover:text-[#dfba6b] transition-colors duration-300">
                            <?= htmlspecialchars($shoe['name']) ?>
                        </h3>
                        <div class="flex justify-between items-center">
                            <span class="text-xs font-semibold text-[#dfba6b] tracking-wider">
                                ₦<?= number_format($shoe['price'], 2) ?>
                            </span>
                            <span class="text-[8px] sm:text-[9px] uppercase tracking-widest font-bold text-[#dfba6b] bg-[#dfba6b]/10 px-2.5 py-0.5 rounded-full border border-[#dfba6b]/20">
                                View
                            </span>
                        </div>
                    </div>
                    
                </a>
            <?php endforeach; ?>
        </div>
        
        <!-- Infinite Scroll Loader Trigger -->
        <div 
            id="infinite-scroll-trigger" 
            class="w-full text-center mt-12 py-6 text-xs text-[#dfba6b]/60 font-light tracking-widest uppercase transition-all duration-300 <?= $hasMoreInitial ? 'block' : 'hidden' ?>"
        >
            <span class="inline-block animate-bounce mr-2">👟</span> Loading more designs...
        </div>
    <?php endif; ?>
</section>

<!-- Inquire Section -->
<section id="inquiry-section" class="relative border-t border-[#dfba6b]/15 bg-gradient-to-b from-[#130b07] to-[#0c0705] py-16 sm:py-24 px-4 md:px-8 overflow-hidden">
    <!-- background visual aura -->
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-[#dfba6b]/5 rounded-full blur-[100px] pointer-events-none"></div>
    
    <div class="relative max-w-2xl mx-auto text-center flex flex-col items-center z-10">
        <span class="inline-flex items-center space-x-1 bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-3 py-1 rounded-full text-[9px] uppercase tracking-widest text-[#dfba6b] font-semibold mb-4">
            <span>📞</span>
            <span>Order Custom Shoes</span>
        </span>
        <h2 class="font-serif text-3xl sm:text-4xl font-semibold text-[#fcfaf7] mb-6 tracking-wide">
            Order Your Custom Shoes
        </h2>
        <p class="font-sans text-xs text-coffee-latte font-light tracking-wide leading-relaxed mb-8 sm:mb-10 max-w-md px-2">
            Get in touch with us to start making your dream shoes. Enter your details below to place an order or ask questions.
        </p>
        
        <!-- Dynamic Form -->
        <form onsubmit="handleInquirySubmit(event);" class="w-full space-y-4 sm:space-y-5 bg-[#1c110a]/50 backdrop-blur-md border border-[#dfba6b]/15 p-6 sm:p-10 rounded-3xl shadow-xl shadow-black/40">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <input 
                    type="text" 
                    id="inquiry-name"
                    placeholder="Full Name" 
                    required 
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
                <input 
                    type="email" 
                    id="inquiry-email"
                    placeholder="Email Address" 
                    required 
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
            </div>
            <textarea 
                id="inquiry-message"
                placeholder="Write what you want here (e.g. style options, color preference, delivery time)" 
                rows="4" 
                required 
                class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-2xl text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner resize-none"
            ></textarea>
            <button 
                type="submit" 
                class="w-full btn-gold-gradient text-[#130b07] text-[11px] tracking-widest uppercase font-bold py-4 rounded-full shadow-md focus:outline-none"
            >
                Submit Request
            </button>
        </form>
    </div>
</section>

<!-- 3D INTERACTIVE TILT CONTROLLER -->
<script>
    function handleTilt(e, card) {
        if (window.innerWidth < 768) return;
        
        const img = card.querySelector('.tilt-target');
        if (!img) return;

        const cardRect = card.getBoundingClientRect();
        const cardWidth = cardRect.width;
        const cardHeight = cardRect.height;
        
        const mouseX = e.clientX - cardRect.left - cardWidth / 2;
        const mouseY = e.clientY - cardRect.top - cardHeight / 2;
        
        const maxRotation = 12;
        
        const rotateX = -(mouseY / cardHeight) * maxRotation;
        const rotateY = (mouseX / cardWidth) * maxRotation;
        
        img.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale(1.05)`;
        img.parentNode.style.boxShadow = `0 20px 40px rgba(0, 0, 0, 0.5), 0 5px 15px rgba(223, 186, 107, 0.07)`;
        img.parentNode.style.borderColor = `rgba(223, 186, 107, 0.3)`;
    }

    function resetTilt(card) {
        const img = card.querySelector('.tilt-target');
        if (!img) return;
        
        img.style.transform = `perspective(1000px) rotateX(0deg) rotateY(0deg) scale(1)`;
        img.parentNode.style.boxShadow = `0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.2)`;
        img.parentNode.style.borderColor = `rgba(223, 186, 107, 0.1)`;
    }

    function handleInquirySubmit(e) {
        e.preventDefault();
        const name = document.getElementById('inquiry-name').value;
        const email = document.getElementById('inquiry-email').value;
        const msg = document.getElementById('inquiry-message').value;
        
        const ownerPhone = "2348107244380";
        const text = `Hello KlassicHighdee, my name is ${name} (Email: ${email}). I have an inquiry: ${msg}`;
        const whatsappUrl = `https://api.whatsapp.com/send?phone=${ownerPhone}&text=${encodeURIComponent(text)}`;
        
        showSystemAlert('Inquiry Received', 'Thank you! We are redirecting you to WhatsApp to send your inquiry.', '✨');
        
        setTimeout(() => {
            window.location.href = whatsappUrl;
        }, 1500);
        
        document.getElementById('inquiry-name').value = '';
        document.getElementById('inquiry-email').value = '';
        document.getElementById('inquiry-message').value = '';
    }

    // Infinite Scroll & Filtering State
    let loadedCount = <?= count($shoes) ?>;
    let currentFilter = 'all';
    let infiniteScrollActive = <?= $hasMoreInitial ? 'true' : 'false' ?>;
    let isFetching = false;
    let scrollObserver = null;

    function initInfiniteScroll() {
        const trigger = document.getElementById('infinite-scroll-trigger');
        if (!trigger) return;
        
        if (scrollObserver) {
            scrollObserver.disconnect();
        }
        
        scrollObserver = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && infiniteScrollActive && !isFetching) {
                fetchNextShoes();
            }
        }, {
            rootMargin: '150px' // Load when trigger is within 150px of the viewport
        });
        
        scrollObserver.observe(trigger);
    }

    async function fetchNextShoes() {
        if (isFetching) return;
        isFetching = true;
        
        const trigger = document.getElementById('infinite-scroll-trigger');
        if (trigger && infiniteScrollActive) {
            trigger.innerHTML = '<span class="inline-block animate-pulse mr-2">⚙️</span> Handcrafting next batch...';
        }
        
        try {
            const response = await fetch(`src/shoes-fetcher.php?offset=${loadedCount}&limit=10&type=${currentFilter}`);
            const result = await response.json();
            
            if (response.ok && result.success) {
                const grid = document.querySelector('#showroom-section .grid');
                if (!grid) return;
                
                const shoes = result.shoes;
                
                if (shoes.length > 0) {
                    shoes.forEach(shoe => {
                        const formattedPrice = parseFloat(shoe.price).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                        
                        const card = document.createElement('a');
                        card.href = `product.php?slug=${encodeURIComponent(shoe.slug)}`;
                        card.className = "shoe-card group flex flex-col focus:outline-none transition-all duration-500 ease-out transform scale-75 opacity-0";
                        card.setAttribute('data-shoe-type', shoe.type);
                        card.setAttribute('onmousemove', 'handleTilt(event, this)');
                        card.setAttribute('onmouseleave', 'resetTilt(this)');
                        
                        card.innerHTML = `
                            <!-- 3D Perspective Card Container -->
                            <div class="scene-3d aspect-[4/5] w-full rounded-2xl sm:rounded-3xl overflow-hidden bg-[#1c110a] border border-[#dfba6b]/10 shadow-xl relative mb-3 sm:mb-4 transition-all duration-300 group-hover:border-[#dfba6b]/30">
                                <img 
                                    src="${escapeHtml(shoe.side_view_img)}" 
                                    alt="${escapeHtml(shoe.name)}" 
                                    class="tilt-target h-full w-full object-cover object-center transition-all duration-300 ease-out transform scale-100 pointer-events-none"
                                    loading="lazy"
                                >
                            </div>
                            
                            <!-- Product Details -->
                            <div class="flex flex-col space-y-1 px-2">
                                <div class="flex justify-between items-baseline">
                                    <span class="text-[8px] uppercase tracking-widest text-[#dfba6b] font-bold">${escapeHtml(shoe.type)}</span>
                                </div>
                                <h3 class="font-serif text-base sm:text-lg font-medium text-[#fcfaf7] group-hover:text-[#dfba6b] transition-colors duration-300">
                                    ${escapeHtml(shoe.name)}
                                </h3>
                                <div class="flex justify-between items-center">
                                    <span class="text-xs font-semibold text-[#dfba6b] tracking-wider">
                                        ₦${formattedPrice}
                                    </span>
                                    <span class="text-[8px] sm:text-[9px] uppercase tracking-widest font-bold text-[#dfba6b] bg-[#dfba6b]/10 px-2.5 py-0.5 rounded-full border border-[#dfba6b]/20">
                                        View
                                    </span>
                                </div>
                            </div>
                        `;
                        
                        grid.appendChild(card);
                        
                        // Trigger entrance transition
                        setTimeout(() => {
                            card.style.transform = 'scale(1)';
                            card.style.opacity = '1';
                        }, 50);
                    });
                }
                
                loadedCount += shoes.length;
                infiniteScrollActive = result.has_more;
                
                if (grid.children.length === 0) {
                    grid.innerHTML = '<div class="col-span-full text-center py-16 text-xs text-coffee-latte font-light">No custom designs found in this category.</div>';
                }
                
                if (trigger) {
                    if (infiniteScrollActive) {
                        trigger.innerHTML = '<span class="inline-block animate-bounce mr-2">👟</span> Loading more designs...';
                        trigger.classList.remove('hidden');
                        trigger.classList.add('block');
                    } else {
                        trigger.innerHTML = '✨ All premium designs loaded.';
                        setTimeout(() => {
                            if (!infiniteScrollActive) {
                                trigger.classList.add('hidden');
                                trigger.classList.remove('block');
                            }
                        }, 3000);
                    }
                }
            }
        } catch (error) {
            console.error('Error fetching next shoes:', error);
        } finally {
            isFetching = false;
        }
    }

    async function filterCollection(type) {
        if (isFetching) return;
        
        const pills = document.querySelectorAll('.filter-pill');
        
        // Update active class on pills
        pills.forEach(pill => {
            if (pill.getAttribute('data-filter') === type) {
                pill.className = "filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-semibold tracking-widest uppercase transition-all duration-300 bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] text-[#130b07] shadow-sm shadow-[#dfba6b]/20";
            } else {
                pill.className = "filter-pill flex-shrink-0 px-5 py-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase transition-all duration-300 text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10";
            }
        });
        
        currentFilter = type;
        loadedCount = 0;
        infiniteScrollActive = true;
        
        // Clear grid
        const grid = document.querySelector('#showroom-section .grid');
        if (grid) grid.innerHTML = '';
        
        // Fetch first batch of the filtered category
        await fetchNextShoes();
        
        // Restart dynamic scroll observer
        const trigger = document.getElementById('infinite-scroll-trigger');
        if (trigger) {
            trigger.classList.remove('hidden');
            trigger.classList.add('block');
            initInfiniteScroll();
        }
    }

    function escapeHtml(text) {
        if (!text) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.toString().replace(/[&<>"']/g, m => map[m]);
    }

    // Initialize Intersection Observer on DOM load
    document.addEventListener('DOMContentLoaded', () => {
        initInfiniteScroll();
    });
</script>

<?php
require_once 'templates/footer.php';
?>
