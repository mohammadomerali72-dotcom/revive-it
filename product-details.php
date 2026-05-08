<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

$p_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch Product with Merchant and Category details
$stmt = $pdo->prepare("SELECT p.*, c.name AS cat_name, u.full_name AS merchant_name, u.id AS merchant_id, u.profile_img AS merchant_img 
                       FROM products p 
                       JOIN categories c ON p.category_id = c.id 
                       JOIN users u ON p.seller_id = u.id 
                       WHERE p.id = ?");
$stmt->execute([$p_id]);
$p = $stmt->fetch();

if(!$p) { 
    echo "<div class='text-center py-40 font-futuristic text-white opacity-30 uppercase italic'>Node Offline. Data not found.</div>"; 
    exit; 
}

$is_fav = false;
if(isset($_SESSION['user_id'])) {
    $f_check = $pdo->prepare("SELECT id FROM watchlist WHERE user_id = ? AND product_id = ?");
    $f_check->execute([$_SESSION['user_id'], $p_id]);
    if($f_check->fetch()) $is_fav = true;
}
?>

<div class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    
    <!-- Breadcrumb -->
    <div class="flex items-center gap-3 text-[10px] uppercase tracking-[0.3em] text-gray-500 mb-12 font-black">
        <a href="products.php" class="hover:text-emerald-500 transition-colors">Nodes</a>
        <i data-lucide="chevron-right" class="w-3 h-3"></i>
        <span class="text-emerald-500"><?php echo $p['cat_name']; ?></span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
        
        <!-- --- LEFT SIDE: IMAGE (5 Columns) --- -->
        <div class="lg:col-span-5 sticky top-32">
            <div class="relative group">
                <!-- Glowing Background Effect -->
                <div class="absolute -inset-4 bg-emerald-500/10 rounded-[4rem] blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-1000"></div>
                
                <div class="product-card p-6 bg-slate-900/40 backdrop-blur-3xl border border-white/10 rounded-[3rem] overflow-hidden relative shadow-2xl">
                    <div class="absolute top-8 left-8 z-30 bg-emerald-500 text-black text-[9px] font-black px-5 py-2 rounded-full shadow-[0_0_20px_rgba(16,185,129,0.4)]">
                        NEURAL VERIFIED
                    </div>
                    <div class="rounded-[2rem] overflow-hidden bg-black/20 aspect-square flex items-center justify-center p-8">
                        <img src="uploads/<?php echo $p['image_path']; ?>" class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-1000">
                    </div>
                </div>
            </div>
        </div>

        <!-- --- RIGHT SIDE: DETAILS & ICONS (7 Columns) --- -->
        <div class="lg:col-span-7 space-y-10">
            
            <!-- Title & Price Section -->
            <div>
                <h1 class="font-futuristic text-5xl md:text-7xl font-black text-white leading-none uppercase tracking-tighter mb-4">
                    <?php echo $p['title']; ?>
                </h1>
                <div class="flex items-center gap-6">
                    <p class="text-5xl font-black text-emerald-500 tracking-tighter">
                        $<?php echo number_format($p['resale_price'], 2); ?>
                    </p>
                    <span class="px-4 py-1 bg-white/5 border border-white/10 rounded-full text-[10px] text-gray-500 font-black">
                        PROTOCOL: #<?php echo $p['id']; ?>
                    </span>
                </div>
            </div>

            <!-- AI Condition & Merchant Card -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- AI Score -->
                <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-[2rem] p-8">
                    <div class="flex justify-between items-end mb-4">
                        <h3 class="text-[10px] font-black text-emerald-500 uppercase tracking-widest flex items-center gap-2">
                            <i data-lucide="cpu" class="w-4 h-4"></i> AI ANALYSIS
                        </h3>
                        <span class="text-2xl font-black text-white"><?php echo $p['ai_score']; ?><span class="text-xs text-gray-600">/10</span></span>
                    </div>
                    <div class="w-full bg-white/5 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-emerald-500 h-full shadow-[0_0_15px_#10b981]" style="width: <?php echo ($p['ai_score']*10); ?>%"></div>
                    </div>
                </div>

                <!-- Merchant Profile -->
                <div class="bg-white/5 border border-white/10 rounded-[2rem] p-8 flex items-center gap-5 group hover:bg-white/10 transition-all">
                    <img src="uploads/<?php echo $p['merchant_img'] ?? 'default_user.png'; ?>" class="w-14 h-14 rounded-full border-2 border-white/10 object-cover">
                    <div>
                        <p class="text-[9px] text-gray-500 uppercase font-black tracking-widest">Merchant Node</p>
                        <p class="text-lg text-white font-black uppercase"><?php echo $p['merchant_name']; ?></p>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white/5 border border-white/5 rounded-[2rem] p-8">
                <p class="text-xs text-gray-400 uppercase leading-loose tracking-widest font-bold">
                    <?php echo !empty($p['description']) ? $p['description'] : "Neural transmission secure. This node has been verified through our AI scanner protocol. All components functional."; ?>
                </p>
            </div>

            <!-- ACTION HUB (Buttons & Icons) -->
            <div class="space-y-4">
                <!-- ORDER NOW -->
                <button onclick="window.location.href='process_order.php?direct_id=<?php echo $p['id']; ?>'" 
                        class="join-btn w-full py-7 text-2xl flex items-center justify-center gap-4 group uppercase font-black italic shadow-2xl">
                    INITIALIZE ORDER <i data-lucide="zap" class="w-6 h-6 group-hover:scale-125 transition-transform"></i>
                </button>

                <div class="flex gap-4">
                    <!-- NEGOTIATE / MESSAGE -->
                    <a href="messages.php?receiver_id=<?php echo $p['merchant_id']; ?>" 
                       class="flex-1 bg-blue-600 hover:bg-blue-500 text-white py-5 rounded-[2rem] flex items-center justify-center gap-3 transition-all font-black shadow-lg shadow-blue-900/20 group">
                        <i data-lucide="message-square" class="w-5 h-5 group-hover:rotate-12 transition-transform"></i>
                        <span class="text-[11px] uppercase tracking-widest">Negotiate</span>
                    </a>

                    <!-- ADD TO BAG -->
                    <button onclick="addToBag(<?php echo $p['id']; ?>)" 
                            class="flex-1 bg-white/5 border border-white/10 hover:border-emerald-500/50 text-white py-5 rounded-[2rem] flex items-center justify-center gap-3 transition-all group font-black">
                        <i data-lucide="shopping-bag" class="w-5 h-5 group-hover:text-emerald-500"></i>
                        <span class="text-[11px] uppercase tracking-widest">Add to Bag</span>
                    </button>

                    <!-- WATCHLIST (HEART) -->
                    <button onclick="toggleWatchlist(<?php echo $p['id']; ?>, this)" 
                            class="px-8 rounded-[2rem] transition-all <?php echo $is_fav ? 'bg-pink-500 text-white' : 'bg-white/5 border border-white/10 text-gray-400 hover:text-pink-500'; ?>">
                        <i data-lucide="heart" class="w-6 h-6 <?php echo $is_fav ? 'fill-white' : ''; ?>"></i>
                    </button>
                </div>
            </div>

            <p class="text-center text-[8px] font-black text-gray-600 uppercase tracking-[0.6em] opacity-40">Secure Neural Protocol End-to-End Encrypted</p>
        </div>
    </div>
</div>

<!-- Feedback Toast -->
<div id="toast" class="fixed bottom-10 left-1/2 -translate-x-1/2 z-[100] translate-y-32 opacity-0 transition-all duration-700 pointer-events-none font-black italic">
    <div class="bg-slate-900 text-white px-10 py-5 rounded-[2.5rem] border border-emerald-500 shadow-[0_0_50px_rgba(16,185,129,0.3)] flex items-center gap-4 backdrop-blur-xl">
        <i data-lucide="zap" class="text-emerald-500 w-5 h-5 fill-emerald-500"></i>
        <span class="text-[10px] uppercase tracking-widest">PROTOCOL ACTIVE</span>
    </div>
</div>

<script>
function addToBag(id) {
    const formData = new FormData();
    formData.append('product_id', id);
    fetch('add_to_cart.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'success') showNeuralToast("BAG_LINKED: NODE_ADDED");
        else window.location.href = 'login.php';
    });
}

function toggleWatchlist(id, btn) {
    fetch(`add_to_watchlist.php?id=${id}`)
    .then(res => res.json())
    .then(data => {
        if(data.status === 'added') {
            btn.classList.add('bg-pink-500', 'text-white');
            btn.querySelector('i').classList.add('fill-white');
            showNeuralToast("WATCHLIST: NODE_SECURED");
        } else if(data.status === 'removed') {
            btn.classList.remove('bg-pink-500', 'text-white');
            btn.querySelector('i').classList.remove('fill-white');
            showNeuralToast("WATCHLIST: NODE_RELEASED");
        }
    });
}

function showNeuralToast(msg) {
    const toast = document.getElementById('toast');
    toast.querySelector('span').innerText = msg;
    toast.classList.remove('translate-y-32', 'opacity-0');
    toast.classList.add('translate-y-0', 'opacity-100');
    setTimeout(() => { 
        toast.classList.add('translate-y-32', 'opacity-0'); 
        toast.classList.remove('translate-y-0', 'opacity-100');
    }, 3000);
}
</script>

<?php include 'includes/footer.php'; ?>