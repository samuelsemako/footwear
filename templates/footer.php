<?php
// templates/footer.php
?>
    </main>

    <!-- Minimalist Rich Dark Coffee & Gold Corporate Footer -->
    <footer class="relative bg-[#0c0705] border-t border-[#dfba6b]/15 py-16 px-6 mt-20 overflow-hidden">
        <!-- Background Glowing Aura -->
        <div class="absolute -bottom-24 -left-24 w-96 h-96 bg-gradient-to-tr from-[#dfba6b]/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -top-24 -right-24 w-96 h-96 bg-gradient-to-bl from-[#b58c3d]/5 to-transparent rounded-full blur-3xl pointer-events-none"></div>
        
        <div class="relative max-w-6xl mx-auto z-10">
            <!-- 4-Column Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 pb-12 border-b border-[#dfba6b]/10 text-left">
                
                <!-- Column 1: Brand & Craftsmanship -->
                <div class="flex flex-col space-y-4">
                    <div class="flex items-center space-x-3">
                        <div class="h-8 w-8 overflow-hidden rounded-full border border-[#dfba6b]/30 bg-[#0c0705] flex-shrink-0 flex items-center justify-center p-0.5">
                            <img src="<?= $base_url ?>/public/logo.png" alt="KlassicHighdee Logo" class="h-full w-full object-contain">
                        </div>
                        <span class="font-serif text-lg font-bold tracking-widest bg-gradient-to-r from-[#b58c3d] via-[#dfba6b] to-[#fcfaf7] bg-clip-text text-transparent uppercase">
                            KLASSIC HIGHDEE
                        </span>
                    </div>
                    <p class="text-xs text-coffee-latte font-light leading-relaxed">
                        Bespoke craftsmanship for VIPs and celebrities. Every pair is custom measured, meticulously cut, and crafted by hand in Nigeria.
                    </p>
                    <span class="text-[10px] text-[#dfba6b] font-medium tracking-widest uppercase">
                        ⚜️ Handmade Luxury
                    </span>
                </div>
                
                <!-- Column 2: Our Collection -->
                <div class="flex flex-col space-y-4">
                    <h4 class="font-serif text-sm font-bold tracking-widest text-[#dfba6b] uppercase">The Collection</h4>
                    <ul class="space-y-2 text-xs text-coffee-latte font-light">
                        <li>
                            <a href="index.php#showroom-section" onclick="if(window.filterCollection) filterCollection('Loafers');" class="hover:text-[#dfba6b] transition-all duration-300">Loafers</a>
                        </li>
                        <li>
                            <a href="index.php#showroom-section" onclick="if(window.filterCollection) filterCollection('Oxfords');" class="hover:text-[#dfba6b] transition-all duration-300">Oxfords</a>
                        </li>
                        <li>
                            <a href="index.php#showroom-section" onclick="if(window.filterCollection) filterCollection('Monk Straps');" class="hover:text-[#dfba6b] transition-all duration-300">Monk Straps</a>
                        </li>
                        <li>
                            <a href="index.php#showroom-section" onclick="if(window.filterCollection) filterCollection('Sneakers');" class="hover:text-[#dfba6b] transition-all duration-300">Sneakers</a>
                        </li>
                        <li>
                            <a href="index.php#showroom-section" onclick="if(window.filterCollection) filterCollection('Boots');" class="hover:text-[#dfba6b] transition-all duration-300">Boots</a>
                        </li>
                    </ul>
                </div>
                
                <!-- Column 3: Head Office & Studio -->
                <div class="flex flex-col space-y-4">
                    <h4 class="font-serif text-sm font-bold tracking-widest text-[#dfba6b] uppercase">Head Office</h4>
                    <div class="space-y-3 text-xs text-coffee-latte font-light leading-relaxed">
                        <p class="text-[#fcfaf7]">
                            2.No 146, lafenwa-Ayobo Road,<br>
                            Aparadija Cele bus stop, Ota
                        </p>
                        <p>
                            <span class="text-[#dfba6b] font-medium">WhatsApp / Phone:</span><br>
                            <a href="https://wa.me/2348107244380" class="hover:underline hover:text-[#dfba6b] transition-colors">+234 810 724 4380</a>
                        </p>
                        <p>
                            <span class="text-[#dfba6b] font-medium">Email:</span><br>
                            <a href="mailto:Klassichighdee@gmail.com" class="hover:underline hover:text-[#dfba6b] transition-colors">Klassichighdee@gmail.com</a>
                        </p>
                    </div>
                </div>
                
                <!-- Column 4: Connect With Us -->
                <div class="flex flex-col space-y-4">
                    <h4 class="font-serif text-sm font-bold tracking-widest text-[#dfba6b] uppercase">Follow The Process</h4>
                    <p class="text-xs text-coffee-latte font-light leading-relaxed mb-1">
                        Watch our shoemakers craft premium designs behind the scenes.
                    </p>
                    
                    <div class="flex flex-col space-y-2.5 text-xs text-[#dfba6b]">
                        <!-- Instagram -->
                        <a href="https://instagram.com/klassichighdee_footwears" target="_blank" class="hover:text-[#fcfaf7] transition-all flex items-center space-x-2 w-max">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
                            </svg>
                            <span>Instagram</span>
                        </a>
                        
                        <!-- Facebook -->
                        <a href="https://facebook.com/klassichighdee.footwears" target="_blank" class="hover:text-[#fcfaf7] transition-all flex items-center space-x-2 w-max">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            <span>Facebook</span>
                        </a>
                        
                        <!-- TikTok -->
                        <a href="https://tiktok.com/@klassichighdee_footwear" target="_blank" class="hover:text-[#fcfaf7] transition-all flex items-center space-x-2 w-max">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.17-2.86-.74-3.99-1.72-.08-.07-.15-.15-.22-.23v6.3c.01 1.91-.48 3.84-1.55 5.39-1.63 2.42-4.5 3.88-7.42 3.59-3.23-.28-6.1-2.65-6.84-5.83-.87-3.59.95-7.59 4.3-8.91 1.04-.42 2.17-.61 3.3-.57v4.11c-.76-.08-1.54.08-2.21.46-1.14.63-1.78 1.95-1.57 3.24.23 1.48 1.58 2.62 3.08 2.53 1.58-.07 2.85-1.39 2.92-2.97.02-3.83.01-7.66.02-11.49.02-1.92.01-3.85.02-5.78z"/>
                            </svg>
                            <span>TikTok</span>
                        </a>

                        <!-- Snapchat -->
                        <a href="https://snapchat.com/add/klassichighdee" target="_blank" class="hover:text-[#fcfaf7] transition-all flex items-center space-x-2 w-max">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M12 2c-3.9 0-5.8 2.8-5.8 5.7 0 1.1.4 2.2.8 3 .2.4.4.9.4 1.4 0 .9-.6 1.7-1.3 2.1C5 14.8 4 16.3 4 18c0 1.7 1.3 3 3 3h10c1.7 0 3-1.3 3-3 0-1.7-1-3.2-2.1-3.8-.7-.4-1.3-1.2-1.3-2.1 0-.5.2-1 .4-1.4.4-.8.8-1.9.8-3C17.8 4.8 15.9 2 12 2zm0 2c3 0 3.8 2.3 3.8 3.7 0 .8-.3 1.7-.6 2.4-.3.6-.6 1.3-.6 2 0 1.5 1 2.8 2.3 3.4.8.4 1.1.9 1.1 1.5 0 .6-.4 1-1 1H7c-.6 0-1-.4-1-1 0-.6.3-1.1 1.1-1.5 1.3-.6 2.3-1.9 2.3-3.4 0-.7-.3-1.4-.6-2-.3-.7-.6-1.6-.6-2.4C8.2 6.3 9 4 12 4z"/>
                            </svg>
                            <span>Snapchat</span>
                        </a>
                    </div>
                </div>
                
            </div>
            
            <!-- Bottom Sub-Footer -->
            <div class="relative pt-8 flex flex-col md:flex-row justify-between items-center text-[10px] text-coffee-latte font-light tracking-wide space-y-4 md:space-y-0">
                <p>&copy; <?= date('Y') ?> KlassicHighdee. All rights reserved. Handcrafted in Nigeria.</p>
                <div class="flex space-x-6">
                    <a href="index.php" class="hover:text-[#dfba6b] transition-colors">Showroom</a>
                    <span>•</span>
                    <a href="login.php" class="hover:text-[#dfba6b] transition-colors">Admin Login</a>
                </div>
            </div>
        </div>
    </footer>

    <!-- ========================================== -->
    <!-- GLOBAL SYSTEM CUSTOM MODAL ALERTS & CONFIRMS -->
    <!-- ========================================== -->

    <!-- 1. Global Custom Alert Modal -->
    <div 
        id="global-alert-modal" 
        class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-500 scene-3d p-4"
    >
        <div 
            id="global-alert-panel" 
            class="bg-[#1c110a]/95 backdrop-blur-xl border border-[#dfba6b]/20 max-w-sm w-full p-6 rounded-3xl shadow-2xl relative transform -translate-y-12 rotateX(-15deg) transition-all duration-500 ease-out text-center"
        >
            <span id="global-alert-icon" class="text-3xl mb-3 block animate-bounce">🔔</span>
            <h3 id="global-alert-title" class="font-serif text-xl font-bold text-[#fcfaf7] mb-2 tracking-wide">Notification</h3>
            <p id="global-alert-message" class="text-xs text-coffee-latte font-light leading-relaxed mb-6 px-2"></p>
            <button 
                onclick="closeGlobalAlert()" 
                class="w-full btn-gold-gradient text-[#130b07] text-[10px] tracking-widest uppercase font-bold py-3 rounded-full shadow-md focus:outline-none"
            >
                OK
            </button>
        </div>
    </div>

    <!-- 2. Global Custom Confirm Modal -->
    <div 
        id="global-confirm-modal" 
        class="fixed inset-0 z-[200] flex items-center justify-center bg-black/60 backdrop-blur-md opacity-0 pointer-events-none transition-all duration-500 scene-3d p-4"
    >
        <div 
            id="global-confirm-panel" 
            class="bg-[#1c110a]/95 backdrop-blur-xl border border-[#dfba6b]/20 max-w-sm w-full p-6 rounded-3xl shadow-2xl relative transform -translate-y-12 rotateX(-15deg) transition-all duration-500 ease-out text-center"
        >
            <span id="global-confirm-icon" class="text-3xl mb-3 block">❓</span>
            <h3 id="global-confirm-title" class="font-serif text-xl font-bold text-[#fcfaf7] mb-2 tracking-wide">Are you sure?</h3>
            <p id="global-confirm-message" class="text-xs text-coffee-latte font-light leading-relaxed mb-6 px-2"></p>
            <div class="flex space-x-3">
                <button 
                    id="global-confirm-cancel-btn" 
                    class="bg-transparent text-[#dfba6b] border border-[#dfba6b]/40 text-[10px] tracking-widest uppercase font-bold px-6 py-3 rounded-full hover:bg-[#dfba6b]/10 transition-all duration-300 w-1/2 focus:outline-none"
                >
                    Cancel
                </button>
                <button 
                    id="global-confirm-ok-btn" 
                    class="w-1/2 btn-gold-gradient text-[#130b07] text-[10px] tracking-widest uppercase font-bold py-3 rounded-full shadow-md focus:outline-none"
                >
                    Confirm
                </button>
            </div>
        </div>
    </div>

    <script>
        // Modal Alert Controller
        function showSystemAlert(title, message, icon = '🔔') {
            const modal = document.getElementById('global-alert-modal');
            const panel = document.getElementById('global-alert-panel');
            const titleEl = document.getElementById('global-alert-title');
            const msgEl = document.getElementById('global-alert-message');
            const iconEl = document.getElementById('global-alert-icon');
            
            if (!modal || !panel) return;
            
            titleEl.textContent = title;
            msgEl.textContent = message;
            iconEl.textContent = icon;
            
            modal.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                panel.style.transform = 'translateY(0) rotateX(0deg)';
            }, 50);
        }
        
        function closeGlobalAlert() {
            const modal = document.getElementById('global-alert-modal');
            const panel = document.getElementById('global-alert-panel');
            if (!modal || !panel) return;
            
            panel.style.transform = 'translateY(-50px) rotateX(-15deg)';
            modal.classList.add('opacity-0', 'pointer-events-none');
        }

        // Modal Confirm Controller
        let confirmCallback = null;
        
        function showSystemConfirm(title, message, callback, icon = '❓') {
            const modal = document.getElementById('global-confirm-modal');
            const panel = document.getElementById('global-confirm-panel');
            const titleEl = document.getElementById('global-confirm-title');
            const msgEl = document.getElementById('global-confirm-message');
            const iconEl = document.getElementById('global-confirm-icon');
            
            if (!modal || !panel) return;
            
            titleEl.textContent = title;
            msgEl.textContent = message;
            iconEl.textContent = icon;
            confirmCallback = callback;
            
            modal.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                panel.style.transform = 'translateY(0) rotateX(0deg)';
            }, 50);
        }
        
        function closeSystemConfirm(confirmed = false) {
            const modal = document.getElementById('global-confirm-modal');
            const panel = document.getElementById('global-confirm-panel');
            if (!modal || !panel) return;
            
            panel.style.transform = 'translateY(-50px) rotateX(-15deg)';
            modal.classList.add('opacity-0', 'pointer-events-none');
            
            if (confirmed && confirmCallback) {
                confirmCallback();
            }
            confirmCallback = null;
        }
        
        // Modal Confirm Event Listeners
        document.getElementById('global-confirm-cancel-btn').addEventListener('click', () => closeSystemConfirm(false));
        document.getElementById('global-confirm-ok-btn').addEventListener('click', () => closeSystemConfirm(true));
        
        // Export to window so other scripts can access them directly
        window.showSystemAlert = showSystemAlert;
        window.showSystemConfirm = showSystemConfirm;

        // Override standard window.alert to use the custom 3D modal
        window.alert = function(message) {
            showSystemAlert('System Message', message, '🔔');
        };
    </script>

</body>
</html>
