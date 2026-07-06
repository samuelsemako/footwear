<?php
// product.php

require_once 'config/database.php';

// Validate slug parameter
$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

$shoe = null;
if (!empty($slug)) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM shoes WHERE slug = :slug AND status = 'published' LIMIT 1");
        $stmt->execute(['slug' => $slug]);
        $shoe = $stmt->fetch();
    } catch (PDOException $e) {
        error_log($e->getMessage());
    }
}

// 404 Layout if shoe is not found
if (!$shoe) {
    require_once 'templates/header.php';
    ?>
    <section class="max-w-6xl mx-auto px-4 md:px-8 py-32 flex flex-col items-center justify-center text-center">
        <span class="text-3xl mb-4 animate-bounce">⚠️</span>
        <span class="text-[10px] uppercase tracking-widest text-[#dfba6b] font-semibold mb-2">Error 404</span>
        <h1 class="font-serif text-3xl md:text-5xl font-light text-[#fcfaf7] mb-6">Shoe Not Found</h1>
        <p class="font-sans text-xs text-coffee-latte font-light tracking-wide max-w-sm leading-relaxed mb-8">
            The shoe style you are looking for is not available or has been removed.
        </p>
        <a href="index.php" class="inline-block btn-gold-gradient text-[#130b07] text-[11px] tracking-widest uppercase font-bold px-8 py-4 rounded-full shadow-md hover:shadow-lg transition-all duration-300">
            Go to Showroom
        </a>
    </section>
    <?php
    require_once 'templates/footer.php';
    exit;
}

// Set product-specific SEO tags
$seo_title = htmlspecialchars($shoe['name']) . " | Bespoke Handmade Celebrity Shoes | KlassicHighdee";
$seo_desc = htmlspecialchars(mb_strimwidth(strip_tags($shoe['description']), 0, 160, "..."));
$seo_type = "product";
$seo_image = $shoe['side_view_img'];
$seo_product = $shoe;

require_once 'templates/header.php';

// Check which optional views were uploaded
$has_top = !empty($shoe['top_view_img']);
$has_sole = !empty($shoe['sole_view_img']);
$has_multiple = ($has_top || $has_sole);
?>

<!-- Single Product Details & 3D Viewer -->
<section class="max-w-6xl mx-auto px-4 md:px-8 py-6 sm:py-10 md:py-16 relative z-10">
    <!-- background glowing aura -->
    <div class="absolute top-10 left-10 w-72 h-72 bg-[#dfba6b]/5 rounded-full blur-[100px] pointer-events-none animate-float-slow"></div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start relative z-10">
        
        <!-- Left: Interactive Media Viewer Block (Takes 7 cols on Desktop) -->
        <div class="lg:col-span-7 flex flex-col space-y-6">
            
            <!-- 3D Perspective Media Frame Scene -->
            <div class="scene-3d aspect-[4/5] w-full rounded-3xl overflow-hidden bg-[#1c110a] border border-[#dfba6b]/10 shadow-2xl relative">
                <!-- Rotate Wrapper -->
                <div id="viewer-container" class="preserve-3d w-full h-full transform transition-transform duration-500 ease-out">
                    <img 
                        id="active-viewer-img" 
                        src="<?= htmlspecialchars($shoe['side_view_img']) ?>" 
                        alt="<?= htmlspecialchars($shoe['name']) ?>" 
                        class="backface-hidden h-full w-full object-cover object-center"
                    >
                </div>
            </div>
            
            <!-- Horizontal Interactive Thumbnail Selector Pills (Only show if multiple views exist) -->
            <?php if ($has_multiple): ?>
                <?php 
                $col_count = 1 + ($has_top ? 1 : 0) + ($has_sole ? 1 : 0);
                ?>
                <div class="grid grid-cols-<?= $col_count ?> gap-2 sm:gap-3 bg-[#1c110a]/50 backdrop-blur-md p-1.5 sm:p-2 rounded-full border border-[#dfba6b]/15 shadow-md mx-1">
                    <button 
                        onclick="switchCameraView('side', '<?= htmlspecialchars($shoe['side_view_img']) ?>')"
                        id="btn-view-side"
                        class="btn-view-tab py-2.5 sm:py-3 px-2 rounded-full text-[9px] sm:text-[10px] font-semibold tracking-widest uppercase text-[#130b07] bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] transition-all duration-300 focus:outline-none shadow-sm shadow-[#dfba6b]/20"
                    >
                        Side View
                    </button>
                    
                    <?php if ($has_top): ?>
                        <button 
                            onclick="switchCameraView('top', '<?= htmlspecialchars($shoe['top_view_img']) ?>')"
                            id="btn-view-top"
                            class="btn-view-tab py-2.5 sm:py-3 px-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10 transition-all duration-300 focus:outline-none"
                        >
                            Top View
                        </button>
                    <?php endif; ?>
                    
                    <?php if ($has_sole): ?>
                        <button 
                            onclick="switchCameraView('sole', '<?= htmlspecialchars($shoe['sole_view_img']) ?>')"
                            id="btn-view-sole"
                            class="btn-view-tab py-2.5 sm:py-3 px-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10 transition-all duration-300 focus:outline-none"
                        >
                            Sole View
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        </div>
        
        <!-- Right: Editorial Details & Action Layer (Takes 5 cols on Desktop) -->
        <div class="lg:col-span-5 flex flex-col space-y-6 sm:space-y-8 lg:sticky lg:top-24 bg-[#1c110a]/50 backdrop-blur-md border border-[#dfba6b]/15 p-6 sm:p-8 rounded-3xl shadow-2xl shadow-black/40">
            
            <!-- Breadcrumbs -->
            <div class="flex items-center space-x-2 text-[9px] uppercase tracking-widest text-[#dfba6b] font-semibold">
                <a href="index.php" class="hover:text-[#f3d081] transition-colors">Showroom</a>
                <span>/</span>
                <span class="text-[#fcfaf7]">Details</span>
            </div>
            
            <!-- Product Identity -->
            <div class="flex items-center justify-between border-b border-[#dfba6b]/15 pb-5 sm:pb-6">
                <div>
                    <h1 class="font-serif text-2xl sm:text-3xl font-bold text-[#fcfaf7] tracking-wide leading-tight">
                        <?= htmlspecialchars($shoe['name']) ?>
                    </h1>
                    <span class="text-[8px] sm:text-[9px] uppercase tracking-widest font-bold text-[#dfba6b] bg-[#dfba6b]/10 px-2.5 py-1 rounded-full border border-[#dfba6b]/20 mt-1 inline-block">
                        Base Price
                    </span>
                    <span class="text-[8px] sm:text-[9px] uppercase tracking-widest font-bold text-[#dfba6b]/80 bg-[#dfba6b]/5 px-2.5 py-1 rounded-full border border-[#dfba6b]/10 mt-1 inline-block ml-1.5">
                        <?= htmlspecialchars($shoe['type']) ?>
                    </span>
                </div>
                
                <span class="text-xl sm:text-2xl font-bold text-[#dfba6b] tracking-wider whitespace-nowrap">
                    ₦<?= number_format($shoe['price'], 2) ?>
                </span>
            </div>
            
            <!-- Description -->
            <div class="prose prose-neutral max-w-none">
                <span class="text-[9px] sm:text-[10px] uppercase tracking-widest text-[#dfba6b] font-bold block mb-2">
                    Description
                </span>
                <p class="text-xs sm:text-sm text-coffee-latte font-light tracking-wide leading-relaxed whitespace-pre-line">
                    <?= htmlspecialchars($shoe['description']) ?>
                </p>
            </div>
            
            <!-- Action Layer -->
            <div class="pt-2">
                <button 
                    onclick="openInquiryModal()"
                    class="w-full btn-gold-gradient text-[#130b07] text-[10px] sm:text-[11px] tracking-widest uppercase font-bold py-4 rounded-full shadow-lg focus:outline-none"
                >
                    Order Now
                </button>
                <p class="text-[9px] text-[#dfba6b] text-center font-light mt-3 tracking-wide">
                    Click to place your order silently. We will message you on WhatsApp soon.
                </p>
            </div>
            
        </div>
        
    </div>
</section>

<!-- Luxury Booking Inquiry Modal Overlay (3D Drop down transition, scroll-safe) -->
<div 
    id="booking-modal" 
    class="fixed inset-0 z-[100] flex items-center justify-center bg-black/60 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-500 scene-3d p-4"
>
    <!-- Modal Panel (Scroll-safe on mobile max-h) -->
    <div 
        id="modal-panel"
        class="bg-[#1c110a]/95 backdrop-blur-xl border border-[#dfba6b]/20 max-w-md w-full p-6 sm:p-8 rounded-3xl shadow-2xl relative transform -translate-y-20 rotateX(-20deg) transition-all duration-500 ease-out max-h-[90vh] overflow-y-auto no-scrollbar"
    >
        <!-- Close Button -->
        <button 
            onclick="closeInquiryModal()"
            class="absolute top-5 right-5 text-coffee-latte hover:text-[#dfba6b] hover:scale-110 transition-all focus:outline-none z-10"
            aria-label="Close modal"
        >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        
        <div class="text-center flex flex-col items-center mb-6 pt-2">
            <span class="text-[9px] uppercase tracking-widest text-[#dfba6b] bg-[#dfba6b]/10 px-3 py-1 rounded-full border border-[#dfba6b]/20 font-semibold mb-3">
                ⚜️ Place Your Order
            </span>
            <h3 class="font-serif text-2xl font-bold text-[#fcfaf7]">
                <?= htmlspecialchars($shoe['name']) ?>
            </h3>
            <p class="text-xs text-[#dfba6b] font-semibold tracking-wide mt-1">
                Price: ₦<?= number_format($shoe['price'], 2) ?>
            </p>
        </div>
        
        <form onsubmit="event.preventDefault(); handleModalSubmit();" class="space-y-4">
            <!-- Full Name -->
            <div class="flex flex-col space-y-1">
                <label for="client-name" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Full Name</label>
                <input 
                    type="text" 
                    id="client-name"
                    placeholder="Enter your name" 
                    required 
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
            </div>
            
            <!-- WhatsApp Number -->
            <div class="flex flex-col space-y-1">
                <label for="client-phone" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">WhatsApp Number</label>
                <input 
                    type="text" 
                    id="client-phone"
                    placeholder="e.g. 08012345678" 
                    required 
                    class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                >
            </div>
            
            <button 
                type="submit" 
                class="w-full btn-gold-gradient text-[#130b07] text-[11px] tracking-widest uppercase font-bold py-4 rounded-full shadow-md focus:outline-none mt-2"
            >
                Submit Order
            </button>
        </form>
    </div>
</div>

<!-- JAVASCRIPT 3D ANIMATION ENGINE -->
<script>
    function switchCameraView(viewName, imgSrc) {
        const container = document.getElementById('viewer-container');
        const img = document.getElementById('active-viewer-img');
        if (!container || !img) return;
        
        container.style.transition = 'transform 0.25s ease-in';
        container.style.transform = 'rotateY(90deg) scale(0.92)';
        
        setTimeout(() => {
            img.src = imgSrc;
            container.style.transform = 'rotateY(-90deg) scale(0.92)';
            
            setTimeout(() => {
                container.style.transition = 'transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275)';
                container.style.transform = 'rotateY(0deg) scale(1)';
            }, 50);
        }, 250);
        
        document.querySelectorAll('.btn-view-tab').forEach(btn => {
            btn.className = "btn-view-tab py-2.5 sm:py-3 px-2 rounded-full text-[9px] sm:text-[10px] font-medium tracking-widest uppercase text-[#b5a499] hover:text-[#fcfaf7] hover:bg-[#dfba6b]/10 transition-all duration-300 focus:outline-none";
        });
        
        const activeBtn = document.getElementById(`btn-view-${viewName}`);
        if (activeBtn) {
            activeBtn.className = "btn-view-tab py-2.5 sm:py-3 px-2 rounded-full text-[9px] sm:text-[10px] font-semibold tracking-widest uppercase text-[#130b07] bg-gradient-to-r from-[#b58c3d] to-[#dfba6b] transition-all duration-300 focus:outline-none shadow-sm shadow-[#dfba6b]/20";
        }
    }

    function openInquiryModal() {
        const modal = document.getElementById('booking-modal');
        const panel = document.getElementById('modal-panel');
        
        modal.classList.remove('opacity-0', 'pointer-events-none');
        
        setTimeout(() => {
            panel.style.transform = 'translateY(0) rotateX(0deg)';
        }, 50);
    }
    
    function closeInquiryModal() {
        const modal = document.getElementById('booking-modal');
        const panel = document.getElementById('modal-panel');
        
        panel.style.transform = 'translateY(-50px) rotateX(-20deg)';
        modal.classList.add('opacity-0', 'pointer-events-none');
    }
    
    async function handleModalSubmit() {
        const fullName = document.getElementById('client-name').value;
        const whatsapp = document.getElementById('client-phone').value;
        const shoeId = <?= intval($shoe['id']) ?>;
        
        const submitBtn = document.querySelector('#modal-panel button[type="submit"]');
        const originalBtnText = submitBtn.textContent;
        submitBtn.textContent = "Submitting Order...";
        submitBtn.disabled = true;
        
        try {
            const response = await fetch('src/order-handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    shoe_id: shoeId,
                    customer_name: fullName,
                    customer_whatsapp: whatsapp
                })
            });
            
            const result = await response.json();
            
            if (response.ok && result.success) {
                const orderId = result.order_id;
                const ownerPhone = "2348107244380";
                const shoeName = <?= json_encode($shoe['name']) ?>;
                const shoePrice = <?= json_encode(number_format($shoe['price'], 2)) ?>;
                const text = `Hello KlassicHighdee, my name is ${fullName}.\n\nI want to place Order #${orderId} for the shoe: ${shoeName} (Price: ₦${shoePrice}).\n\nMy WhatsApp number is ${whatsapp}.`;
                const whatsappUrl = `https://api.whatsapp.com/send?phone=${ownerPhone}&text=${encodeURIComponent(text)}`;
                
                // Show success modal advising redirect
                showSystemAlert('Order Received', 'Your order details have been saved. We are now redirecting you to WhatsApp to finish your purchase!', '✨');
                closeInquiryModal();
                
                // Reset fields
                document.getElementById('client-name').value = '';
                document.getElementById('client-phone').value = '';
                
                // Redirect user to WhatsApp after a brief delay so they read the modal
                setTimeout(() => {
                    window.location.href = whatsappUrl;
                }, 1500);
            } else {
                showSystemAlert('Order Failed', result.message || 'Error occurred. Please try again.', '⚠️');
            }
        } catch (e) {
            console.error(e);
            showSystemAlert('Order Failed', 'Connection error. Order could not be placed.', '⚠️');
        } finally {
            submitBtn.textContent = originalBtnText;
            submitBtn.disabled = false;
        }
    }
    
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeInquiryModal();
    });
    
    document.getElementById('booking-modal').addEventListener('click', (e) => {
        if (e.target.id === 'booking-modal') closeInquiryModal();
    });
</script>

<?php
require_once 'templates/footer.php';
?>
