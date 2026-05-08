<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// 1. NEURAL FILTER LOGIC
$active_cat = isset($_GET['cat']) ? (int)$_GET['cat'] : 'all';
$is_sale_view = isset($_GET['sale']) && $_GET['sale'] == 1;
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// 2. FETCH CATEGORIES
$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

// 3. BUILD QUERY
$sql = "SELECT p.*, c.name AS cat_name FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.status = 'Available'";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND (p.title LIKE ? OR p.brand LIKE ?)";
    $params[] = "%$search_query%"; $params[] = "%$search_query%";
}
if ($is_sale_view) {
    $sql .= " AND p.is_on_sale = 1";
} elseif ($active_cat !== 'all') {
    $sql .= " AND p.category_id = ?";
    $params[] = $active_cat;
}

$sql .= " ORDER BY p.created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<main class="min-h-screen transition-colors duration-500 italic overflow-hidden">
    
    <!-- --- 1. HERO SECTION: THE VAULT --- -->
    <section class="max-w-7xl mx-auto pt-24 pb-12 px-6">
        <div class="flex flex-col lg:flex-row justify-between items-center lg:items-end gap-12">
            <div class="animate-in fade-in slide-in-from-left-6 duration-1000">
                <div class="inline-flex items-center gap-3 px-4 py-1.5 bg-emerald-500/10 border border-emerald-500/20 rounded-full mb-8">
                    <i data-lucide="zap" class="w-4 h-4 text-emerald-500 animate-pulse"></i>
                    <span class="text-[10px] font-black text-emerald-500 uppercase tracking-[0.4em]">Neural Interface Synchronized</span>
                </div>
                <h1 class="font-futuristic text-7xl md:text-9xl font-black italic leading-[0.8] tracking-tighter uppercase text-slate-900 dark:text-white mb-6">
                    THE <br><span class="text-emerald-500 drop-shadow-[0_0_50px_rgba(16,185,129,0.3)]">VAULT</span>
                </h1>
                <p class="max-w-xl text-[11px] font-black text-slate-500 dark:text-gray-400 uppercase tracking-[0.6em] leading-relaxed">
                    Access high-fidelity assets verified by neural condition protocols.
                </p>
            </div>

            <!-- CATEGORY FILTER BAR (Responsive) -->
            <div class="flex items-center gap-2 bg-slate-200/50 dark:bg-white/5 p-2 rounded-[2rem] border border-slate-300 dark:border-white/10 backdrop-blur-3xl overflow-x-auto no-scrollbar max-w-full shadow-2xl">
                <a href="products.php" class="filter-pill <?php echo ($active_cat == 'all' && !$is_sale_view) ? 'active' : ''; ?>">ALL_NODES</a>
                <?php foreach($categories as $cat): ?>
                    <a href="products.php?cat=<?php echo $cat['id']; ?>" 
                       class="filter-pill <?php echo ($active_cat == $cat['id']) ? 'active' : ''; ?>">
                        <?php echo strtoupper(explode(' ', $cat['name'])[0]); ?>
                    </a>
                <?php endforeach; ?>
                <a href="products.php?sale=1" 
                   class="filter-pill <?php echo $is_sale_view ? 'active !bg-red-600 !text-white' : 'text-red-500 hover:bg-red-500/10'; ?>">
                    SALES_%
                </a>
            </div>
        </div>
    </section>

    <!-- --- 2. PRODUCT MAINFRAME GRID --- -->
    <section class="max-w-7xl mx-auto py-12 px-6 pb-32">
        <?php if(empty($products)): ?>
            <div class="text-center py-40 border-2 border-dashed border-white/10 rounded-[4rem] opacity-20">
                <i data-lucide="refresh-cw" class="w-20 h-20 mx-auto mb-6 animate-spin-slow"></i>
                <h3 class="text-2xl font-black uppercase tracking-widest">Sector Offline // No Data Found</h3>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
                <?php foreach($products as $p): 
                    $is_fav = false;
                    if(isset($_SESSION['user_id'])) {
                        $f_stmt = $pdo->prepare("SELECT id FROM watchlist WHERE user_id = ? AND product_id = ?");
                        $f_stmt->execute([$_SESSION['user_id'], $p['id']]);
                        if($f_stmt->fetch()) $is_fav = true;
                    }
                ?>
                    <div class="product-card group bg-white dark:bg-slate-900/40 backdrop-blur-md border border-slate-200 dark:border-white/5 rounded-[3.5rem] p-7 transition-all duration-700 hover:border-emerald-500/40 relative overflow-hidden shadow-2xl animate-in zoom-in duration-700">
                        
                        <!-- AI INTEGRITY BADGE -->
                        <div class="absolute top-7 left-7 z-30">
                            <div class="bg-black/80 backdrop-blur-md px-3 py-2 rounded-xl border border-emerald-500/20">
                                <p class="text-[7px] text-emerald-500 font-black uppercase mb-0.5 tracking-tighter">AI Integrity</p>
                                <p class="text-lg font-black text-white leading-none italic"><?php echo $p['ai_score']; ?></p>
                            </div>
                        </div>

                        <!-- VISUAL NODE (IMAGE) -->
                        <div class="aspect-square bg-slate-50 dark:bg-black/40 rounded-[2.8rem] mb-10 flex items-center justify-center p-10 overflow-hidden relative group/img">
                            <img src="uploads/<?php echo $p['image_path']; ?>" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-1000 group-hover:blur-sm">
                            
                            <!-- HOVER: INSPECT ACTION (FIXED CLICK) -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover/img:opacity-100 transition-all duration-500 bg-black/10 z-20">
                                <a href="product-details.php?id=<?php echo $p['id']; ?>" class="bg-white/90 text-black px-8 py-3.5 rounded-2xl font-black uppercase text-[10px] tracking-widest shadow-2xl hover:bg-emerald-500 hover:text-white transition-all transform translate-y-4 group-hover/img:translate-y-0">
                                    Inspect Node
                                </a>
                            </div>
                        </div>

                        <!-- DATA INFO -->
                        <div class="px-2 relative z-30">
                            <p class="text-[9px] text-gray-500 uppercase font-black mb-2 opacity-60 tracking-[0.2em]"><?php echo $p['cat_name']; ?></p>
                            <h3 class="text-slate-900 dark:text-white font-black uppercase text-lg truncate mb-5 group-hover:text-emerald-500 transition-colors"><?php echo htmlspecialchars($p['title']); ?></h3>
                            
                            <div class="flex justify-between items-center mb-8 border-b border-white/5 pb-6">
                                <p class="text-4xl text-emerald-500 font-black tracking-tighter leading-none italic">$<?php echo number_format($p['resale_price'], 2); ?></p>
                                <span class="text-[8px] text-gray-400 font-black uppercase border border-slate-200 dark:border-white/10 px-3 py-1.5 rounded-full italic tracking-tighter shadow-inner">Secured</span>
                            </div>

                            <!-- TRIPLE ACTION HUB (FULLY FUNCTIONAL) -->
                            <div class="flex gap-3">
                                <a href="product-details.php?id=<?php echo $p['id']; ?>" class="flex-1 py-4 bg-slate-900 dark:bg-white text-white dark:text-black rounded-2xl text-[10px] font-black uppercase text-center hover:bg-emerald-500 dark:hover:bg-emerald-500 dark:hover:text-white transition-all shadow-xl">
                                    Specs
                                </a>
                                
                                <button onclick="addToBag(<?php echo $p['id']; ?>)" class="p-4 bg-white/5 border border-slate-300 dark:border-white/10 text-slate-700 dark:text-white rounded-2xl hover:text-emerald-500 hover:border-emerald-500/40 transition-all shadow-lg active:scale-90">
                                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                                </button>

                                <button onclick="toggleWatchlist(<?php echo $p['id']; ?>, this)" class="p-4 bg-white/5 border border-slate-300 dark:border-white/10 rounded-2xl transition-all shadow-lg active:scale-90 <?php echo $is_fav ? 'text-red-500 bg-red-500/10 border-red-500/20' : 'text-slate-700 dark:text-white hover:text-red-500'; ?>">
                                    <i data-lucide="heart" class="w-5 h-5 <?php echo $is_fav ? 'fill-red-500' : ''; ?>"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</main>

<style>
    /* Professional Consoles Styling */
    .filter-pill {
        @apply px-7 py-3.5 rounded-2xl text-[10px] font-black uppercase tracking-widest transition-all whitespace-nowrap border border-transparent;
        color: var(--text-secondary);
    }
    .filter-pill.active {
        background: #10b981;
        color: white !important;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.4);
        font-style: italic;
    }
    .filter-pill:not(.active):hover {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }
    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>

<!-- TOAST HTML (Required by main.js) -->
<div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] translate-y-32 opacity-0 transition-all duration-700 pointer-events-none">
    <div class="bg-slate-900 text-white px-10 py-5 rounded-[2.5rem] border border-emerald-500 shadow-2xl flex items-center gap-4 backdrop-blur-xl">
        <i data-lucide="zap" class="text-emerald-500 w-5 h-5 fill-emerald-500"></i>
        <span class="text-[10px] font-black uppercase tracking-widest italic">Neural Protocol Sync</span>
    </div>
</div>

<?php include 'includes/footer.php'; ?>