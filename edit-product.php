<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 

// 1. Security Check: Login confirm karein
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit(); 
}

$p_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$u_id = $_SESSION['user_id'];

// 2. Fetch Product: Check karein ki ye product isi merchant ka hai
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND seller_id = ?");
$stmt->execute([$p_id, $u_id]);
$p = $stmt->fetch();

if(!$p) { 
    die("<div style='background:#000; color:#10b981; padding:50px; text-align:center; font-family:sans-serif;'>
            <h2>ACCESS DENIED</h2>
            <p>Node not found or unauthorized access.</p>
            <a href='my-products.php' style='color:white;'>Back to Inventory</a>
         </div>"); 
}

// 3. Fetch Categories
$cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<style>
    /* CRITICAL FIX: Ensure dropdown options are ALWAYS visible */
    select option {
        background-color: #0f172a !important; 
        color: #ffffff !important;           
        padding: 15px !important;
    }
    
    .reconfig-card {
        background: radial-gradient(circle at top right, rgba(16, 185, 129, 0.03), transparent);
    }
</style>

<main class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    
    <!-- HEADER -->
    <div class="flex items-center gap-6 mb-16 animate-in fade-in slide-in-from-left-4 duration-700">
        <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center border border-emerald-500/20 shadow-[0_0_20px_rgba(16,185,129,0.1)]">
            <i data-lucide="settings-2" class="text-emerald-500 w-7 h-7 animate-spin-slow"></i>
        </div>
        <div>
            <h1 class="font-futuristic text-5xl font-black text-slate-900 dark:text-white uppercase tracking-tighter leading-none">NODE <span class="text-emerald-500">RECONFIG</span></h1>
            <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.4em] mt-2">Hardware Protocol // System Update</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- --- LEFT SIDE: HARDWARE VISUAL --- -->
        <div class="lg:col-span-5 sticky top-32">
            <div class="bg-white dark:bg-slate-900/40 backdrop-blur-3xl border border-slate-200 dark:border-white/10 rounded-[3.5rem] p-8 shadow-2xl relative overflow-hidden group">
                <div class="absolute top-8 left-8 z-20">
                    <span class="px-4 py-1.5 bg-emerald-500 text-black text-[9px] font-black uppercase rounded-full shadow-lg italic">
                        Visual Data Locked
                    </span>
                </div>
                
                <div class="aspect-square bg-slate-50 dark:bg-black/40 rounded-[2.5rem] flex items-center justify-center p-12 overflow-hidden relative">
                    <img src="uploads/<?php echo $p['image_path']; ?>" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-1000">
                </div>

                <div class="mt-8 space-y-2 text-center">
                    <p class="text-[10px] text-slate-400 dark:text-gray-500 font-black uppercase tracking-widest italic">Hardware ID: #<?php echo $p['id']; ?></p>
                    <p class="text-[8px] text-emerald-500/50 font-bold uppercase">To modify imagery, initiate a new deployment protocol.</p>
                </div>
            </div>
        </div>

        <!-- --- RIGHT SIDE: CONFIGURATION INTERFACE --- -->
        <div class="lg:col-span-7">
            <form action="process_edit.php" method="POST" class="space-y-8 bg-white dark:bg-slate-900/40 border border-slate-200 dark:border-white/5 p-10 md:p-14 rounded-[4rem] shadow-2xl reconfig-card">
                <input type="hidden" name="product_id" value="<?php echo $p['id']; ?>">

                <!-- Node Title -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-500 dark:text-gray-500 uppercase tracking-widest ml-2">Node Identity (Title)</label>
                    <input type="text" name="title" value="<?php echo $p['title']; ?>" required
                           class="w-full bg-slate-50 dark:bg-black/40 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-5 text-slate-900 dark:text-white font-bold italic focus:border-emerald-500 outline-none transition-all shadow-inner">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Price -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-500 dark:text-gray-500 uppercase tracking-widest ml-2">Market Value ($)</label>
                        <input type="number" name="price" value="<?php echo $p['resale_price']; ?>" step="0.01" required
                               class="w-full bg-slate-50 dark:bg-black/40 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-5 text-emerald-500 font-black italic text-2xl focus:border-emerald-500 outline-none transition-all shadow-inner">
                    </div>

                    <!-- Category -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-slate-500 dark:text-gray-500 uppercase tracking-widest ml-2">Neural Link (Category)</label>
                        <select name="category" required
                                class="w-full bg-slate-50 dark:bg-black/40 border border-slate-200 dark:border-white/10 rounded-2xl px-6 py-5 text-slate-900 dark:text-white font-black uppercase text-[11px] focus:border-emerald-500 outline-none cursor-pointer shadow-inner">
                            <?php foreach($cats as $c): ?>
                                <option value="<?php echo $c['id']; ?>" <?php echo ($c['id'] == $p['category_id']) ? 'selected' : ''; ?>>
                                    <?php echo strtoupper($c['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Status -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-500 dark:text-gray-500 uppercase tracking-widest ml-2">Availability Protocol</label>
                    <select name="status" required
                            class="w-full bg-emerald-500/5 border border-emerald-500/20 rounded-2xl px-6 py-5 text-emerald-500 font-black uppercase text-[11px] focus:border-emerald-500 outline-none cursor-pointer shadow-inner">
                        <option value="Available" <?php echo ($p['status'] == 'Available') ? 'selected' : ''; ?>>Active (Synchronized)</option>
                        <option value="Sold" <?php echo ($p['status'] == 'Sold') ? 'selected' : ''; ?>>Acquired (Terminated)</option>
                        <option value="Out of Stock" <?php echo ($p['status'] == 'Out of Stock') ? 'selected' : ''; ?>>Maintenance (Hidden)</option>
                    </select>
                </div>

                <!-- Description -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-slate-500 dark:text-gray-500 uppercase tracking-widest ml-2">Neural Description</label>
                    <textarea name="description" rows="5" 
                              class="w-full bg-slate-50 dark:bg-black/40 border border-slate-200 dark:border-white/10 rounded-3xl px-6 py-5 text-slate-600 dark:text-gray-400 text-xs font-bold leading-relaxed focus:border-emerald-500 outline-none transition-all shadow-inner"><?php echo $p['description']; ?></textarea>
                </div>

                <!-- Actions -->
                <div class="flex flex-col sm:flex-row gap-5 pt-8 border-t border-slate-100 dark:border-white/5">
                    <button type="submit" class="join-btn flex-1 py-6 flex items-center justify-center gap-4 shadow-2xl hover:scale-[1.02] transition-transform">
                        AUTHORIZE SYNC <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    </button>
                    <a href="my-products.php" class="px-10 py-6 border border-slate-300 dark:border-white/10 rounded-2xl text-slate-500 hover:text-red-500 transition-all flex items-center justify-center font-black uppercase text-[10px]">
                        Decline
                    </a>
                </div>
            </form>
        </div>
    </div>

</main>

<?php include 'includes/footer.php'; ?>