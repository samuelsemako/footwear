<?php
// dashboard.php

require_once 'src/auth.php';
require_once 'config/database.php';

// Force authorization check
require_admin_login();

// Retrieve CSRF token
$csrf_token = get_csrf_token();

// Fetch current inventory count and paginated items
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 10;
$offset = ($page - 1) * $limit;
$total_shoes = 0;
$total_pages = 0;

try {
    // 1. Get total count
    $total_stmt = $pdo->query("SELECT COUNT(*) FROM shoes");
    $total_shoes = intval($total_stmt->fetchColumn());
    $total_pages = ceil($total_shoes / $limit);
    
    // 2. Fetch paginated shoes
    $stmt = $pdo->prepare("SELECT * FROM shoes ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $shoes = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    $shoes = [];
}

// Set dashboard-specific SEO tags
$seo_title = "Admin Control Panel | KlassicHighdee";
$seo_desc = "Manage published custom shoe listings, drafts, and visitor bookings.";
$seo_type = "website";

require_once 'templates/header.php';
?>

<!-- Ambient Floating Blur Auras -->
<div class="relative w-full min-h-screen overflow-hidden bg-[#130b07]">
    <div class="absolute top-10 left-[-10%] w-[30vw] h-[30vw] bg-[#dfba6b]/5 rounded-full blur-[100px] pointer-events-none animate-float-slow"></div>
    <div class="absolute bottom-10 right-[-10%] w-[35vw] h-[35vw] bg-[#b58c3d]/5 rounded-full blur-[100px] pointer-events-none animate-float-medium"></div>

    <div class="relative max-w-6xl mx-auto px-4 md:px-8 py-10 z-10">
        
        <!-- Panel Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-[#dfba6b]/15 pb-6 mb-10 space-y-4 md:space-y-0">
            <div>
                <span class="inline-flex items-center space-x-1.5 bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-3 py-1 rounded-full text-[9px] uppercase tracking-widest text-[#dfba6b] font-semibold mb-1 animate-pulse-glow">
                    <span>⚙️</span>
                    <span>Admin Control Panel</span>
                </span>
                <h1 class="font-serif text-3xl font-bold bg-gradient-to-r from-[#b58c3d] via-[#dfba6b] to-[#fcfaf7] bg-clip-text text-transparent tracking-wide">Admin Control Panel</h1>
            </div>
            <div class="flex items-center space-x-3 text-[10px] text-coffee-latte font-light uppercase tracking-wider bg-[#1c110a]/60 backdrop-blur-md px-4 py-2 rounded-full border border-[#dfba6b]/15 shadow-md">
                <span>Signed in as:</span>
                <span class="text-[#dfba6b] font-semibold"><?= htmlspecialchars($_SESSION['admin_username']) ?></span>
            </div>
        </div>

        <!-- Main Grid: Form Left, List Right -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left: Upload/Publish Interface (Takes 5 cols on Desktop) -->
            <div class="lg:col-span-5 bg-[#1c110a]/70 backdrop-blur-xl border border-[#dfba6b]/15 p-6 md:p-8 rounded-3xl shadow-xl shadow-black/40 relative overflow-hidden">
                <h2 id="form-title" class="font-serif text-2xl font-bold text-[#fcfaf7] mb-6 tracking-wide">Upload New Shoe</h2>
                
                <!-- Dynamic Notification Alerts (Targeted by JS) -->
                <div id="upload-status" class="hidden mb-6 text-xs font-light px-4 py-3 rounded-2xl tracking-wide border transition-all duration-300"></div>
                
                <!-- Upload Form -->
                <form id="upload-form" class="space-y-5" enctype="multipart/form-data">
                    <!-- CSRF Token -->
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
                    
                    <!-- Shoe ID (only populated in edit mode) -->
                    <input type="hidden" name="shoe_id" id="shoe_id" value="">
                    
                    <!-- Name -->
                    <div class="flex flex-col space-y-1">
                        <label for="name" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Shoe Name</label>
                        <input 
                            type="text" 
                            name="name" 
                            id="name" 
                            required 
                            class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                        >
                    </div>
                    
                    <!-- Price -->
                    <div class="flex flex-col space-y-1">
                        <label for="price" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Price (Naira ₦)</label>
                        <input 
                            type="number" 
                            name="price" 
                            id="price" 
                            step="0.01" 
                            required 
                            placeholder="150000.00"
                            class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner"
                        >
                    </div>

                    <!-- Shoe Type -->
                    <div class="flex flex-col space-y-1">
                        <label for="type" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Shoe Type</label>
                        <select 
                            name="type" 
                            id="type" 
                            required
                            class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner cursor-pointer"
                        >
                            <option value="Loafers">Loafers</option>
                            <option value="Oxfords">Oxfords</option>
                            <option value="Monk Straps">Monk Straps</option>
                            <option value="Chelsea Boots">Chelsea Boots</option>
                            <option value="Boots">Boots</option>
                            <option value="Sneakers">Sneakers</option>
                            <option value="Sandals & Slippers">Sandals & Slippers</option>
                        </select>
                    </div>
                    
                    <!-- Description -->
                    <div class="flex flex-col space-y-1">
                        <label for="description" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Description</label>
                        <textarea 
                            name="description" 
                            id="description" 
                            rows="4" 
                            required 
                            class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-2xl text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner resize-none"
                        ></textarea>
                    </div>

                    <!-- Status -->
                    <div class="flex flex-col space-y-1">
                        <label for="status" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">Visibility Status</label>
                        <select 
                            name="status" 
                            id="status" 
                            class="w-full bg-[#130b07]/50 border border-[#dfba6b]/15 px-4 py-3 rounded-full text-xs text-[#fcfaf7] placeholder-[#b5a499]/50 focus:outline-none focus:border-[#dfba6b] focus:bg-[#130b07]/80 transition-all duration-300 shadow-inner cursor-pointer"
                        >
                            <option value="published">Published (Show on website)</option>
                            <option value="draft">Draft (Keep private)</option>
                        </select>
                    </div>

                    <!-- Separation Line -->
                    <div class="w-full h-[1px] bg-[#dfba6b]/15 my-4"></div>
                    <span class="text-[10px] uppercase tracking-widest text-[#dfba6b] font-semibold block mb-2 px-2">Shoe Image Files</span>
                    
                    <!-- File Input: Side Profile View -->
                    <div class="flex flex-col space-y-1">
                        <label for="side_view_img" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">
                            1. Side View Image <span id="side-required-label">(Required)</span>
                        </label>
                        <div id="side-preview-container" class="hidden mb-2 px-2">
                            <span class="text-[8px] text-coffee-latte block mb-1">Current Side Image:</span>
                            <img id="side-preview-img" src="" class="h-16 w-14 object-cover rounded-lg border border-[#dfba6b]/20">
                        </div>
                        <input 
                            type="file" 
                            name="side_view_img" 
                            id="side_view_img" 
                            accept="image/*" 
                            required 
                            class="w-full text-xs font-light text-coffee-latte file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-[#b58c3d] file:to-[#dfba6b] file:text-[#130b07] file:text-[10px] file:uppercase file:tracking-widest file:font-bold hover:file:opacity-90 transition-all cursor-pointer shadow-sm"
                        >
                    </div>
                    
                    <!-- File Input: Top Profile View -->
                    <div class="flex flex-col space-y-1">
                        <label for="top_view_img" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">
                            2. Top View Image (Optional)
                        </label>
                        <div id="top-preview-container" class="hidden mb-2 px-2">
                            <span class="text-[8px] text-coffee-latte block mb-1">Current Top Image:</span>
                            <img id="top-preview-img" src="" class="h-16 w-14 object-cover rounded-lg border border-[#dfba6b]/20">
                        </div>
                        <input 
                            type="file" 
                            name="top_view_img" 
                            id="top_view_img" 
                            accept="image/*" 
                            class="w-full text-xs font-light text-coffee-latte file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-[#b58c3d] file:to-[#dfba6b] file:text-[#130b07] file:text-[10px] file:uppercase file:tracking-widest file:font-bold hover:file:opacity-90 transition-all cursor-pointer shadow-sm"
                        >
                    </div>
                    
                    <!-- File Input: Under-Sole Detail View -->
                    <div class="flex flex-col space-y-1">
                        <label for="sole_view_img" class="text-[10px] uppercase tracking-wider text-[#dfba6b] font-bold px-2">
                            3. Under-Sole Image (Optional)
                        </label>
                        <div id="sole-preview-container" class="hidden mb-2 px-2">
                            <span class="text-[8px] text-coffee-latte block mb-1">Current Sole Image:</span>
                            <img id="sole-preview-img" src="" class="h-16 w-14 object-cover rounded-lg border border-[#dfba6b]/20">
                        </div>
                        <input 
                            type="file" 
                            name="sole_view_img" 
                            id="sole_view_img" 
                            accept="image/*" 
                            class="w-full text-xs font-light text-coffee-latte file:mr-4 file:py-2.5 file:px-4 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-[#b58c3d] file:to-[#dfba6b] file:text-[#130b07] file:text-[10px] file:uppercase file:tracking-widest file:font-bold hover:file:opacity-90 transition-all cursor-pointer shadow-sm"
                        >
                    </div>
                    
                    <!-- Submit & Cancel Buttons -->
                    <div class="flex flex-col space-y-3 mt-6">
                        <button 
                            type="submit" 
                            id="submit-btn"
                            class="w-full btn-gold-gradient text-[#130b07] text-[11px] tracking-widest uppercase font-bold py-4 rounded-full shadow-lg focus:outline-none"
                        >
                            Publish Shoe
                        </button>
                        <button 
                            type="button" 
                            id="cancel-edit-btn"
                            class="hidden w-full bg-transparent text-[#dfba6b] border border-[#dfba6b]/30 hover:border-[#dfba6b]/60 text-[11px] tracking-widest uppercase font-bold py-4 rounded-full hover:bg-[#dfba6b]/10 transition-all duration-300 focus:outline-none"
                        >
                            Cancel Edit
                        </button>
                    </div>
                </form>
            </div>
            
            <!-- Right: Current Inventory List (Takes 7 cols on Desktop) -->
            <div class="lg:col-span-7 flex flex-col space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="font-serif text-2xl font-bold text-[#fcfaf7] tracking-wide">Active Shoe List</h2>
                    <span class="text-[10px] text-[#dfba6b] bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-3.5 py-1.5 rounded-full font-bold uppercase tracking-wider">
                        Total: <span id="total-count"><?= $total_shoes ?></span> shoes
                    </span>
                </div>
                
                <!-- Table Container (Mobile Card Display and Desktop Table Harmonized) -->
                <div class="w-full bg-transparent md:bg-[#1c110a]/70 backdrop-blur-xl border-0 md:border md:border-[#dfba6b]/15 rounded-none md:rounded-3xl shadow-none md:shadow-xl md:shadow-black/40 overflow-hidden scene-3d">
                    <div class="w-full overflow-x-auto no-scrollbar">
                        <table class="min-w-full block md:table divide-y divide-[#dfba6b]/15 text-left">
                        <thead class="bg-[#130b07]/70 hidden md:table-header-group">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-[9px] uppercase tracking-widest text-[#dfba6b] font-bold">Shoe</th>
                                <th scope="col" class="px-6 py-4 text-[9px] uppercase tracking-widest text-[#dfba6b] font-bold">Price</th>
                                <th scope="col" class="px-6 py-4 text-[9px] uppercase tracking-widest text-[#dfba6b] font-bold">Status</th>
                                <th scope="col" class="px-6 py-4 text-[9px] uppercase tracking-widest text-[#dfba6b] font-bold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="inventory-list" class="block md:table-row-group space-y-4 md:space-y-0 divide-y divide-[#dfba6b]/10 md:divide-y">
                            <?php if (empty($shoes)): ?>
                                <tr id="empty-row" class="block md:table-row">
                                    <td colspan="4" class="px-6 py-12 text-center text-xs text-coffee-latte font-light block md:table-cell">
                                        No custom designs added yet. Use the form to upload.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($shoes as $shoe): ?>
                                    <tr 
                                        id="shoe-row-<?= $shoe['id'] ?>" 
                                        data-shoe-id="<?= $shoe['id'] ?>"
                                        class="flex flex-col md:table-row p-4 md:p-0 mb-4 md:mb-0 bg-[#1c110a]/70 md:bg-transparent border border-[#dfba6b]/10 md:border-0 rounded-3xl md:rounded-none shadow-xl md:shadow-none transition-all duration-500 ease-out transform scale-100 opacity-100"
                                    >
                                        <!-- Design column with primary thumbnail -->
                                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap block md:table-cell">
                                            <div class="flex items-center space-x-4">
                                                <div class="h-12 w-10 flex-shrink-0 bg-[#130b07] overflow-hidden rounded-lg border border-[#dfba6b]/10 shadow-inner">
                                                    <img 
                                                        src="<?= htmlspecialchars($shoe['side_view_img']) ?>" 
                                                        alt="<?= htmlspecialchars($shoe['name']) ?>" 
                                                        class="h-full w-full object-cover object-center"
                                                    >
                                                </div>
                                                <div>
                                                    <div class="text-xs font-semibold text-[#fcfaf7]">
                                                        <?= htmlspecialchars($shoe['name']) ?>
                                                        <span class="ml-1.5 inline-block text-[8px] tracking-wider uppercase font-semibold text-[#dfba6b] bg-[#dfba6b]/10 border border-[#dfba6b]/20 px-2.5 py-0.5 rounded-full">
                                                            <?= htmlspecialchars($shoe['type']) ?>
                                                        </span>
                                                    </div>
                                                    <div class="text-[9px] text-[#dfba6b] tracking-wider font-light">slug: <?= htmlspecialchars($shoe['slug']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <!-- Price column -->
                                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs font-bold text-[#dfba6b] flex justify-between items-center md:table-cell border-t border-[#dfba6b]/10 md:border-0 pt-3 md:pt-4">
                                            <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Price</span>
                                            <span>₦<?= number_format($shoe['price'], 2) ?></span>
                                        </td>
                                        
                                        <!-- Status column -->
                                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-xs flex justify-between items-center md:table-cell border-b border-[#dfba6b]/10 md:border-0 pb-3 md:pb-4">
                                            <span class="md:hidden text-[9px] uppercase tracking-wider text-[#dfba6b] font-semibold">Status</span>
                                            <?php if ($shoe['status'] === 'published'): ?>
                                                <span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-emerald-950/40 text-emerald-400 border border-emerald-900/50 rounded-full">
                                                    Published
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex px-3 py-1 text-[9px] font-semibold uppercase tracking-wider bg-[#dfba6b]/10 text-coffee-latte border border-[#dfba6b]/20 rounded-full">
                                                    Draft
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        
                                        <!-- Action Column -->
                                        <td class="px-4 py-3 md:px-6 md:py-4 whitespace-nowrap text-right text-xs block md:table-cell">
                                            <div class="flex flex-col sm:flex-row sm:justify-end gap-2">
                                                <button 
                                                    onclick='startEditShoe(<?= htmlspecialchars(json_encode($shoe), ENT_QUOTES, 'UTF-8') ?>)' 
                                                    class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] hover:border-[#dfba6b] transition-all duration-300 focus:outline-none"
                                                >
                                                    Edit
                                                </button>
                                                <button 
                                                    onclick="dropDesign(<?= $shoe['id'] ?>)" 
                                                    class="w-full sm:w-auto inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-red-950/40 hover:text-red-400 hover:border-red-900/50 transition-all duration-300 focus:outline-none"
                                                >
                                                    Drop
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div> <!-- Closes overflow-x-auto -->
                
                <!-- Pagination Bar -->
                <?php if ($total_pages > 1): ?>
                <div class="flex items-center justify-between border-t border-[#dfba6b]/15 px-6 py-4 bg-[#130b07]/30">
                    <div class="text-[10px] text-coffee-latte font-light uppercase tracking-wider">
                        Page <span class="text-[#dfba6b] font-semibold"><?= $page ?></span> of <span class="text-[#dfba6b] font-semibold"><?= $total_pages ?></span> 
                        (Showing <span class="text-[#dfba6b] font-semibold"><?= min($total_shoes, $offset + 1) ?></span>-<span class="text-[#dfba6b] font-semibold"><?= min($total_shoes, $offset + count($shoes)) ?></span> of <span class="text-[#dfba6b] font-semibold"><?= $total_shoes ?></span>)
                    </div>
                    <div class="flex items-center space-x-2">
                        <?php if ($page > 1): ?>
                            <a href="dashboard.php?page=1" class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/10 text-[#dfba6b] px-3 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] transition-all duration-300">First</a>
                            <a href="dashboard.php?page=<?= $page - 1 ?>" class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] transition-all duration-300">Prev</a>
                        <?php else: ?>
                            <span class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/5 text-coffee-latte/30 px-3.5 py-1.5 rounded-full cursor-not-allowed">Prev</span>
                        <?php endif; ?>

                        <?php if ($page < $total_pages): ?>
                            <a href="dashboard.php?page=<?= $page + 1 ?>" class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/20 text-[#dfba6b] px-3.5 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] transition-all duration-300">Next</a>
                            <a href="dashboard.php?page=<?= $total_pages ?>" class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/10 text-[#dfba6b] px-3 py-1.5 rounded-full hover:bg-[#dfba6b] hover:text-[#130b07] transition-all duration-300">Last</a>
                        <?php else: ?>
                            <span class="inline-block text-[9px] tracking-widest uppercase font-semibold border border-[#dfba6b]/5 text-coffee-latte/30 px-3.5 py-1.5 rounded-full cursor-not-allowed">Next</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div> <!-- Closes table container -->
        </div> <!-- Closes Current Inventory List container -->
            
        </div>
    </div>
</div>

<!-- Dynamic Seeding of CSRF token to JS variables -->
<script>
    const CSRF_TOKEN = '<?= $csrf_token ?>';
</script>

<!-- Load Client Controller -->
<script src="public/js/admin-upload.js"></script>

<?php
require_once 'templates/footer.php';
?>
