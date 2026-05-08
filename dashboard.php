<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php';

// 1. SECURITY & AUTHENTICATION
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];

// 2. PROFILE SYNC LOGIC (Handle Identity Update & Image)
if(isset($_POST['update_identity'])){
    $name = htmlspecialchars($_POST['name']);
    $bio = htmlspecialchars($_POST['bio']);
    $wallet = htmlspecialchars($_POST['wallet_id']);
    $billing = htmlspecialchars($_POST['billing']);
    $payment = $_POST['payment_method'];
    $interest = $_POST['interest'];

    // Identity Image Handler
    if(!empty($_FILES['new_profile_img']['name'])){
        $img = $_FILES['new_profile_img'];
        $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
        $new_img_name = "NODE_AUTH_" . $u_id . "_" . time() . "." . $ext;
        if(move_uploaded_file($img['tmp_name'], "uploads/" . $new_img_name)){
            $pdo->prepare("UPDATE users SET profile_img = ? WHERE id = ?")->execute([$new_img_name, $u_id]);
        }
    }

    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, bio = ?, wallet_id = ?, billing_address = ?, payment_method = ?, interest = ? WHERE id = ?");
    $stmt->execute([$name, $bio, $wallet, $billing, $payment, $interest, $u_id]);
    header("Location: dashboard.php?sync=success"); exit();
}

// 3. FETCH PRIMARY USER DATA
$u = $pdo->query("SELECT * FROM users WHERE id = $u_id")->fetch();
$isMerchant = (strtolower($u['user_type']) === 'seller');

// 4. NEURAL STATS CALCULATION
if($isMerchant) {
    // MERCHANT: Confirmed Revenue from Delivered Nodes
    $rev = $pdo->prepare("SELECT SUM(total_price) FROM orders WHERE seller_id = ? AND status = 'Delivered'");
    $rev->execute([$u_id]); $stat_val = $rev->fetchColumn() ?? 0;
    // MERCHANT: Active Inventory Count
    $nodes = $pdo->prepare("SELECT COUNT(*) FROM products WHERE seller_id = ? AND status = 'Available'");
    $nodes->execute([$u_id]); $nodes_active = $nodes->fetchColumn();
    $trust_score = "V-9.8"; 
} else {
    // EXPLORER: Total Spent on Mainframe
    $rev = $pdo->prepare("SELECT SUM(total_price) FROM orders WHERE buyer_id = ?");
    $rev->execute([$u_id]); $stat_val = $rev->fetchColumn() ?? 0;
    // EXPLORER: Nodes Acquired (Delivered)
    $nodes = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND status = 'Delivered'");
    $nodes->execute([$u_id]); $nodes_active = $nodes->fetchColumn();
    $trust_score = "A-v1.8";
}

// 5. DATA FOR TABS
$my_products = $pdo->query("SELECT p.*, c.name as cat_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.seller_id = $u_id ORDER BY p.created_at DESC")->fetchAll();
$my_orders = $pdo->query("SELECT o.*, p.title, p.image_path FROM orders o JOIN products p ON o.product_id = p.id WHERE o.buyer_id = $u_id ORDER BY o.created_at DESC")->fetchAll();
$my_watchlist = $pdo->query("SELECT p.*, c.name as cat_name FROM products p JOIN watchlist w ON p.id = w.product_id JOIN categories c ON p.category_id = c.id WHERE w.user_id = $u_id")->fetchAll();
$all_cats = $pdo->query("SELECT name FROM categories ORDER BY name ASC")->fetchAll();

$display_img = (!empty($u['profile_img']) && file_exists('uploads/'.$u['profile_img'])) ? 'uploads/'.$u['profile_img'] : 'assets/img/default_user.png';

include 'includes/header.php'; include 'includes/navbar.php'; 
?>

<main class="max-w-7xl mx-auto py-10 px-6 min-h-screen relative z-10 italic">
    
    <!-- --- SECTION A: IDENTITY HUB --- -->
    <div class="relative bg-white dark:bg-slate-900/40 backdrop-blur-3xl border <?php echo $isMerchant ? 'border-emerald-500/20' : 'border-blue-500/20'; ?> rounded-[4rem] p-10 mb-12 shadow-2xl overflow-hidden group">
        <div class="absolute -top-20 -right-20 w-96 h-96 <?php echo $isMerchant ? 'bg-emerald-500/10' : 'bg-blue-500/10'; ?> rounded-full blur-[120px] animate-pulse"></div>

        <div class="flex flex-col lg:flex-row items-center gap-12 relative z-10">
            <!-- AVATAR UNIT -->
            <div class="relative group/dp" onclick="toggleModal('identity-modal')">
                <div class="absolute -inset-3 bg-gradient-to-tr <?php echo $isMerchant ? 'from-emerald-500 to-blue-500' : 'from-blue-500 to-purple-600'; ?> rounded-full opacity-20 group-hover/dp:opacity-100 animate-spin-slow transition duration-1000"></div>
                <div class="relative w-44 h-44 md:w-56 md:h-56 rounded-full border-4 border-slate-900 dark:border-black overflow-hidden bg-white shadow-2xl cursor-pointer">
                    <img src="<?php echo $display_img; ?>" class="w-full h-full object-contain p-2 group-hover/dp:scale-110 transition-transform">
                </div>
            </div>

            <!-- IDENTITY INFO -->
            <div class="flex-1 text-center lg:text-left">
                <div class="flex flex-col md:flex-row items-center gap-4 mb-4">
                    <h1 class="font-futuristic text-5xl font-black <?php echo $isMerchant ? 'text-emerald-500' : 'text-blue-500'; ?> uppercase tracking-tighter leading-none"><?php echo $isMerchant ? 'Merchant' : 'Explorer'; ?> Hub</h1>
                    <span class="px-4 py-1 rounded-full bg-slate-100 dark:bg-white/5 border border-white/10 text-gray-500 text-[9px] font-black uppercase tracking-[0.3em]">NODE: #REV-<?php echo str_pad($u['id'], 3, '0', STR_PAD_LEFT); ?></span>
                </div>
                <h3 class="text-2xl font-black uppercase text-slate-800 dark:text-white mb-6"><?php echo $u['full_name']; ?></h3>
                <div class="bg-slate-100 dark:bg-black/30 border border-white/5 p-6 rounded-[2.5rem] max-w-2xl text-xs text-gray-500 uppercase tracking-widest leading-loose shadow-inner">
                    "<?php echo $u['bio'] ?: 'Neural bio not initialized. Authorize reconfiguration to update identity node.'; ?>"
                </div>
            </div>

            <!-- SYSTEM COMMANDS -->
            <div class="flex flex-col gap-4">
                <button onclick="toggleModal('settings-modal')" class="bg-white/5 border border-white/10 p-6 rounded-[2rem] hover:bg-emerald-500/10 transition-all font-black text-[10px] uppercase tracking-widest text-slate-700 dark:text-white"><i data-lucide="settings" class="w-5 h-5 text-emerald-500 mb-1 mx-auto"></i> SYNC_CONFIG</button>
                <button onclick="toggleModal('identity-modal')" class="bg-white/5 border border-white/10 p-6 rounded-[2rem] hover:bg-blue-500/10 transition-all font-black text-[10px] uppercase tracking-widest text-slate-700 dark:text-white"><i data-lucide="user" class="w-5 h-5 text-blue-500 mb-1 mx-auto"></i> VIEW_ID</button>
            </div>
        </div>
    </div>

    <!-- --- SECTION B: TAB CONSOLE --- -->
    <div class="flex gap-12 border-b border-white/5 mb-12 px-8 overflow-x-auto no-scrollbar italic font-black uppercase text-[10px] tracking-widest">
        <button onclick="showTab('analysis')" class="tab-btn active" id="btn-analysis">Neural Analysis</button>
        <?php if($isMerchant): ?>
            <button onclick="showTab('inventory')" class="tab-btn" id="btn-inventory">Inventory Lab</button>
            <button onclick="showTab('sales')" class="tab-btn" id="btn-sales">Sales Protocol</button>
        <?php else: ?>
            <button onclick="showTab('acquisitions')" class="tab-btn" id="btn-acquisitions">Acquisitions</button>
            <button onclick="showTab('watchlist')" class="tab-btn" id="btn-watchlist">Watchlist Nodes</button>
        <?php endif; ?>
        <button onclick="showTab('wallet')" class="tab-btn" id="btn-wallet">Neural Wallet</button>
    </div>

    <!-- --- SECTION C: CONTENT MAINFRAME --- -->

    <!-- 1. NEURAL ANALYSIS (Linked) -->
    <div id="pane-analysis" class="tab-pane animate-in fade-in duration-500 font-bold">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="bg-white dark:bg-slate-900/40 p-12 rounded-[3.5rem] border border-white/5 shadow-xl">
                <p class="text-[9px] uppercase font-black text-gray-500 mb-4 tracking-widest"><?php echo $isMerchant ? 'Revenue Flow' : 'Net Expenditure'; ?></p>
                <p class="text-5xl font-black text-slate-900 dark:text-white tracking-tighter italic">$<?php echo number_format($stat_val, 2); ?></p>
            </div>
            <div class="bg-white dark:bg-slate-900/40 p-12 rounded-[3.5rem] border border-emerald-500/20 shadow-2xl relative">
                <p class="text-[9px] uppercase font-black text-gray-500 mb-4 tracking-widest">Trust Index</p>
                <p class="text-5xl font-black text-emerald-500 tracking-tighter"><?php echo $trust_score; ?></p>
            </div>
            <div class="bg-white dark:bg-slate-900/40 p-12 rounded-[3.5rem] border border-white/5 shadow-xl">
                <p class="text-[9px] uppercase font-black text-gray-500 mb-4 tracking-widest"><?php echo $isMerchant ? 'Active Nodes' : 'Nodes Acquired'; ?></p>
                <p class="text-5xl font-black text-blue-500 tracking-tighter italic"><?php echo $nodes_active; ?></p>
            </div>
        </div>
    </div>

    <!-- 2. MERCHANT: INVENTORY LAB -->
    <?php if($isMerchant): ?>
    <div id="pane-inventory" class="tab-pane hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($my_products as $p): ?>
                <div class="product-card group p-5 bg-white dark:bg-slate-900/40 border border-white/5 rounded-[3rem]">
                    <div class="aspect-square bg-slate-50 rounded-[2.5rem] overflow-hidden mb-6 p-4">
                        <img src="uploads/<?php echo $p['image_path']; ?>" class="w-full h-full object-contain group-hover:scale-110 transition-all">
                    </div>
                    <h3 class="text-slate-800 dark:text-white font-black uppercase text-xs truncate mb-5"><?php echo $p['title']; ?></h3>
                    <a href="edit-product.php?id=<?php echo $p['id']; ?>" class="block w-full py-3 bg-emerald-500 text-black text-center rounded-xl text-[9px] font-black uppercase">Reconfig Node</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 3. MERCHANT: SALES PROTOCOL -->
    <div id="pane-sales" class="tab-pane hidden">
        <div class="bg-slate-900/60 border border-red-500/20 rounded-[3rem] p-12 shadow-2xl">
            <h2 class="text-red-500 font-futuristic text-2xl mb-10 italic uppercase">Liquidation Terminal</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <?php foreach($my_products as $p): ?>
                    <div class="flex items-center gap-6 p-6 bg-white/5 rounded-3xl border border-white/5 group hover:border-red-500/30 transition-all">
                        <img src="uploads/<?php echo $p['image_path']; ?>" class="w-20 h-20 rounded-xl object-contain bg-white">
                        <div class="flex-1"><h5 class="text-white uppercase text-xs font-black"><?php echo $p['title']; ?></h5><p class="text-emerald-500">$<?php echo $p['resale_price']; ?></p></div>
                        <button onclick="location.href='edit-product.php?id=<?php echo $p['id']; ?>'" class="bg-red-500/10 text-red-500 p-4 rounded-2xl"><i data-lucide="tag" class="w-5 h-5"></i></button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- 4. EXPLORER: ACQUISITIONS -->
    <?php if(!$isMerchant): ?>
    <div id="pane-acquisitions" class="tab-pane hidden">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <?php foreach($my_orders as $o): ?>
                <div class="product-card p-6 border-blue-500/20 bg-blue-500/5 rounded-[3.5rem] shadow-xl">
                    <div class="aspect-square rounded-[2rem] overflow-hidden mb-5 bg-white p-4">
                        <img src="uploads/<?php echo $o['image_path']; ?>" class="w-full h-full object-contain">
                    </div>
                    <p class="text-[8px] font-black text-blue-500 mb-2 uppercase">ID: <?php echo $o['order_number']; ?></p>
                    <h3 class="text-slate-800 dark:text-white font-black uppercase text-sm mb-4 truncate"><?php echo $o['title']; ?></h3>
                    <div class="flex justify-between items-center"><span class="text-emerald-500 font-black">$<?php echo number_format($o['total_price'], 2); ?></span><span class="text-[9px] font-black uppercase italic py-1 px-3 bg-black/40 text-white rounded-full"><?php echo $o['status']; ?></span></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- 5. EXPLORER: WATCHLIST -->
    <div id="pane-watchlist" class="tab-pane hidden">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
            <?php foreach($my_watchlist as $w): ?>
                <div class="product-card p-5 group cursor-pointer border-pink-500/20 bg-pink-500/5 rounded-[3rem]" onclick="location.href='product-details.php?id=<?php echo $w['id']; ?>'">
                    <div class="aspect-square rounded-[2rem] mb-4 overflow-hidden bg-white p-4"><img src="uploads/<?php echo $w['image_path']; ?>" class="w-full h-full object-contain group-hover:scale-110 transition-all"></div>
                    <p class="text-[8px] text-pink-500 font-black uppercase mb-1"><?php echo $w['cat_name']; ?></p>
                    <h3 class="text-slate-800 dark:text-white font-black uppercase text-xs truncate"><?php echo $w['title']; ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- 6. NEURAL WALLET -->
    <div id="pane-wallet" class="tab-pane hidden">
        <div class="max-w-4xl mx-auto">
            <div class="bg-gradient-to-br from-slate-900 via-emerald-950 to-black border-2 border-emerald-500/30 rounded-[4.5rem] p-12 shadow-2xl relative overflow-hidden h-[380px] flex flex-col justify-between italic">
                <div class="absolute -top-20 -right-20 w-96 h-96 bg-emerald-500/5 rounded-full blur-[150px]"></div>
                <div class="flex justify-between items-start relative z-10"><div class="bg-white/10 p-4 rounded-2xl backdrop-blur-md"><i data-lucide="zap" class="w-8 h-8 text-emerald-500 fill-emerald-500"></i></div><p class="text-[10px] font-black uppercase tracking-[0.5em] text-gray-500 text-right">Secured Neural Card<br>v4.2 Mainframe</p></div>
                <p class="text-center text-4xl md:text-5xl font-black tracking-[0.4em] text-white">
                    <?php echo !empty($u['wallet_id']) ? "•••• •••• •••• ".substr($u['wallet_id'], -4) : "UNLINKED_NODE"; ?>
                </p>
                <div class="flex justify-between items-end relative z-10 border-t border-white/5 pt-8">
                    <div><p class="text-[8px] uppercase text-gray-600 mb-1 font-black">Authorized Operator</p><p class="uppercase text-2xl font-black tracking-tighter text-white"><?php echo $u['full_name']; ?></p></div>
                    <img src="assets/img/logo.png" class="h-10 opacity-30 invert">
                </div>
            </div>
        </div>
    </div>

</main>

<!-- ==========================================
     SYNC MODALS
     ========================================== -->

<!-- 1. SETTINGS MODAL (Edit Profile) -->
<div id="settings-modal" class="fixed inset-0 z-[1100] hidden items-center justify-center p-6 backdrop-blur-3xl">
    <div onclick="toggleModal('settings-modal')" class="absolute inset-0 bg-black/90"></div>
    <div class="relative bg-white dark:bg-slate-900 border border-emerald-500/20 w-full max-w-5xl rounded-[4rem] p-12 shadow-2xl">
        <button onclick="toggleModal('settings-modal')" class="absolute top-10 right-10 text-gray-500 hover:text-red-500 transition-all"><i data-lucide="x"></i></button>
        <h2 class="font-futuristic text-3xl font-black text-emerald-500 uppercase mb-10 italic">System Sync</h2>
        <form action="" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-12 gap-12 font-black uppercase">
            <div class="md:col-span-4 flex flex-col items-center justify-center border-r border-white/5 pr-10">
                <div class="relative group/modal mb-6">
                    <img src="<?php echo $display_img; ?>" id="modal-preview" class="w-48 h-48 rounded-full border-4 border-emerald-500/20 object-contain p-2 bg-white shadow-2xl transition-all">
                    <label for="img-input" class="absolute inset-0 flex items-center justify-center bg-black/60 rounded-full opacity-0 group-hover/modal:opacity-100 cursor-pointer transition-all"><i data-lucide="camera" class="text-white w-8 h-8"></i></label>
                    <input type="file" name="new_profile_img" id="img-input" class="hidden" onchange="previewAvatar(this)">
                </div>
                <p class="text-[9px] text-gray-500 uppercase tracking-widest text-center italic font-bold">Update Neural Avatar Node</p>
            </div>
            <div class="md:col-span-8 grid grid-cols-1 md:grid-cols-2 gap-8 font-bold italic">
                <div><label class="text-[10px] uppercase text-gray-500 mb-2 block">Name Identity</label><input type="text" name="name" value="<?php echo $u['full_name']; ?>" class="search-input"></div>
                <div><label class="text-[10px] uppercase text-gray-500 mb-2 block">Wallet Link</label><input type="text" name="wallet_id" value="<?php echo $u['wallet_id']; ?>" class="search-input"></div>
                <div class="md:col-span-2"><label class="text-[10px] uppercase text-gray-500 mb-2 block">Neural Bio</label><textarea name="bio" rows="2" class="search-input"><?php echo $u['bio']; ?></textarea></div>
                <div class="md:col-span-1"><label class="text-[10px] uppercase text-gray-500 mb-2 block">Asset Interest</label><select name="interest" class="search-input">
                    <option value="All Nodes">All Nodes</option>
                    <?php foreach($all_cats as $c) echo "<option value='{$c['name']}'>{$c['name']}</option>"; ?>
                </select></div>
                <div class="md:col-span-1"><label class="text-[10px] uppercase text-gray-500 mb-2 block">Address Node</label><input type="text" name="billing" value="<?php echo $u['billing_address']; ?>" class="search-input"></div>
                <input type="hidden" name="payment_method" value="Neural Card">
                <button type="submit" name="update_identity" class="join-btn w-full md:col-span-2 py-6 font-black uppercase italic shadow-2xl">Authorize Reconfig</button>
            </div>
        </form>
    </div>
</div>

<!-- 2. IDENTITY CARD (View ID) -->
<div id="identity-modal" class="fixed inset-0 z-[1110] hidden items-center justify-center p-6 backdrop-blur-2xl italic font-black">
    <div onclick="toggleModal('identity-modal')" class="absolute inset-0 bg-black/95"></div>
    <div class="relative bg-gradient-to-b from-slate-900 to-black border-2 border-emerald-500/40 w-full max-w-sm rounded-[4rem] overflow-hidden shadow-2xl animate-in slide-in-from-bottom-10">
        <div class="h-32 bg-emerald-500/10 relative flex items-center justify-center border-b border-white/5"><div class="laser-scan"></div><img src="assets/img/logo.png" class="h-10 opacity-20 grayscale invert"></div>
        <div class="flex justify-center -mt-16 relative z-10"><div class="w-36 h-36 rounded-full border-4 border-black bg-white overflow-hidden shadow-2xl"><img src="<?php echo $display_img; ?>" class="w-full h-full object-contain p-2"></div></div>
        <div class="p-10 text-center uppercase">
            <h4 class="font-futuristic text-2xl font-black text-white tracking-tighter mb-1 italic"><?php echo $u['full_name']; ?></h4>
            <p class="text-emerald-500 text-[10px] tracking-[0.4em] mb-8">AUTHORIZED <?php echo $u['user_type']; ?></p>
            <div class="grid grid-cols-2 gap-6 text-left border-y border-white/5 py-8 mb-8 text-[9px]">
                <div><p class="text-gray-500 mb-1 tracking-widest">INTEREST</p><p class="text-white"><?php echo $u['interest'] ?: 'Nodes'; ?></p></div>
                <div class="text-right"><p class="text-gray-500 mb-1 tracking-widest">RANK</p><p class="text-emerald-500">AUTHENTIC</p></div>
                <div class="mt-4"><p class="text-gray-500 mb-1 tracking-widest">NODE ID</p><p class="text-white">REV-<?php echo str_pad($u['id'], 4, '0', STR_PAD_LEFT); ?></p></div>
                <div class="text-right mt-4"><p class="text-gray-500 mb-1 tracking-widest">SYNCED</p><p class="text-white"><?php echo date('M.Y', strtotime($u['created_at'])); ?></p></div>
            </div>
            <p class="text-[8px] text-gray-700 tracking-[1em] mb-4">RE-COMMERCE MAINFRAME</p>
            <button onclick="toggleModal('identity-modal')" class="text-[9px] text-gray-500 hover:text-white transition-colors uppercase font-black tracking-widest">Close Authorization</button>
        </div>
    </div>
</div>

<script>
    // Tab Sync Controller
    function showTab(id) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.add('hidden'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        
        const target = document.getElementById('pane-' + id);
        const btn = document.getElementById('btn-' + id);
        
        if(target) target.classList.remove('hidden');
        if(btn) btn.classList.add('active');
        
        lucide.createIcons();
    }
    
    // Modal Protocol
    function toggleModal(id) {
        const m = document.getElementById(id);
        const isH = m.classList.toggle('hidden');
        m.classList.toggle('flex', !isH);
        document.body.style.overflow = isH ? 'auto' : 'hidden';
        lucide.createIcons();
    }

    // Avatar Preview Interface
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = e => { document.getElementById('modal-preview').src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Load Default Tab
    window.onload = () => { showTab('analysis'); };
</script>

<style>
    .tab-btn { padding-bottom: 15px; color: #64748b; transition: 0.3s; position: relative; border: none; background: none; cursor: pointer; outline: none !important; }
    .tab-btn:focus { outline: none !important; border: none !important; }
    .tab-btn.active { color: #10b981; }
    .tab-btn.active::after { content: ''; position: absolute; bottom: 0; left: 0; width: 100%; height: 4px; background: #10b981; border-radius: 10px; box-shadow: 0 0 15px #10b981; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
</style>

<?php include 'includes/footer.php'; ?>