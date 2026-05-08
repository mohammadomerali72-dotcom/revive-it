<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php';

$cart_count = 0;
$wishlist_count = 0;
$unread_msg_count = 0;
$unseen_notif_count = 0;
$user_role = '';

if(isset($_SESSION['user_id'])) {
    $u_id = $_SESSION['user_id'];
    
    // 1. Fetch Role
    $u_stmt = $pdo->prepare("SELECT user_type FROM users WHERE id = ?");
    $u_stmt->execute([$u_id]);
    $user_role = $u_stmt->fetchColumn(); 

    // 2. COMMON: UNREAD MESSAGES
    $m_stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
    $m_stmt->execute([$u_id]);
    $unread_msg_count = $m_stmt->fetchColumn();

    // 3. ROLE-BASED LOGIC
    if($user_role == 'Seller') {
        $n_stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE seller_id = ? AND is_seen = 0");
        $n_stmt->execute([$u_id]);
        $unseen_notif_count = $n_stmt->fetchColumn();
    } else {
        $c_stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
        $c_stmt->execute([$u_id]);
        $cart_count = $c_stmt->fetchColumn();

        $w_stmt = $pdo->prepare("SELECT COUNT(*) FROM watchlist WHERE user_id = ?");
        $w_stmt->execute([$u_id]);
        $wishlist_count = $w_stmt->fetchColumn();

        $n_stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE buyer_id = ? AND is_seen_buyer = 0 AND status != 'Processing'");
        $n_stmt->execute([$u_id]);
        $unseen_notif_count = $n_stmt->fetchColumn();
    }
}
?>

<header class="sticky top-0 z-50 w-full glass-nav transition-all duration-500 shadow-2xl">
    <!-- --- TOP TIER --- -->
    <div class="max-w-7xl mx-auto px-6 md:px-12 py-3 flex items-center justify-between border-b border-emerald-500/5">
        
        <a href="index.php" class="hover:opacity-80 transition-all">
            <img src="assets/img/logo.png" alt="Logo" class="nav-logo">
        </a>

        <!-- SEARCH BAR -->
        <div class="hidden lg:flex flex-1 max-w-xl mx-12">
            <form action="products.php" method="GET" class="relative w-full group">
                <i data-lucide="search" class="absolute left-4 top-3.5 w-4 h-4 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                <input type="text" name="search" placeholder="Search Node Identity..." 
                       value="<?php echo $_GET['search'] ?? ''; ?>"
                       class="search-input w-full !pl-12 !py-3 font-medium">
            </form>
        </div>

        <div class="flex items-center gap-4">
            <!-- THEME TOGGLE -->
            <button id="themeToggle" class="p-2.5 bg-white dark:bg-white/5 rounded-xl border border-emerald-100 dark:border-white/10 hover:scale-110 transition-all">
                <i data-lucide="moon" class="w-5 h-5 text-emerald-900 dark:hidden"></i>
                <i data-lucide="sun" class="w-5 h-5 hidden dark:block text-yellow-400"></i>
            </button>

            <?php if(isset($_SESSION['user_id'])): ?>
                <div class="flex items-center gap-3 md:gap-5 border-l border-white/10 pl-6">
                    
                    <!-- MESSAGES (Dono Roles ke liye) -->
                    <a href="messages.php" title="Neural Inbox" class="relative p-2 rounded-lg hover:bg-blue-500/5 group transition-all">
                        <i data-lucide="mail" class="w-5 h-5 text-gray-400 group-hover:text-blue-500"></i>
                        <?php if($unread_msg_count > 0): ?>
                            <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-blue-600 text-[7px] font-black text-white items-center justify-center"><?php echo $unread_msg_count; ?></span>
                            </span>
                        <?php endif; ?>
                    </a>

                    <!-- CALL LOGS (Dono Roles ke liye - Naya Icon) -->
                    <a href="call_history.php" title="Call Logs" class="relative p-2 rounded-lg hover:bg-emerald-500/5 group transition-all">
                        <i data-lucide="phone-forwarded" class="w-5 h-5 text-gray-400 group-hover:text-emerald-500"></i>
                    </a>

                    <!-- ORDER BOX (Merchant) / NOTIFICATIONS (Explorer) -->
                    <a href="orders.php" title="Orders" class="relative p-2 rounded-lg hover:bg-amber-500/5 group transition-all">
                        <i data-lucide="<?php echo ($user_role == 'Seller') ? 'package' : 'bell'; ?>" class="w-5 h-5 text-gray-400 group-hover:text-amber-500"></i>
                        <?php if($unseen_notif_count > 0): ?>
                            <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-amber-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-4 w-4 bg-amber-500 text-[7px] font-black text-white items-center justify-center"><?php echo $unseen_notif_count; ?></span>
                            </span>
                        <?php endif; ?>
                    </a>

                    <?php if($user_role != 'Seller'): ?>
                        <!-- BAG (Explorer Only) -->
                        <a href="cart.php" title="Bag" class="relative p-2 rounded-lg hover:bg-emerald-500/5 group transition-all">
                            <i data-lucide="shopping-bag" class="w-5 h-5 text-gray-400 group-hover:text-emerald-500"></i>
                            <?php if($cart_count > 0): ?>
                                <span class="absolute -top-1 -right-1 flex h-4 w-4">
                                    <span class="badge-glow bg-emerald-500 rounded-full h-4 w-4 text-[7px] font-black text-white flex items-center justify-center animate-bounce">
                                        <?php echo $cart_count; ?>
                                    </span>
                                </span>
                            <?php endif; ?>
                        </a>

                        <!-- WISHLIST (Explorer Only) -->
                        <a href="wishlist.php" title="Watchlist" class="relative p-2 rounded-lg hover:bg-pink-500/5 group transition-all">
                            <i data-lucide="heart" class="w-5 h-5 text-gray-400 group-hover:text-pink-500"></i>
                            <?php if($wishlist_count > 0): ?>
                                <span class="absolute -top-1 -right-1 h-4 w-4 bg-pink-500 rounded-full text-[7px] font-black text-white flex items-center justify-center shadow-lg shadow-pink-500/40">
                                    <?php echo $wishlist_count; ?>
                                </span>
                            <?php endif; ?>
                        </a>
                    <?php endif; ?>

                    <!-- PROFILE -->
                    <a href="dashboard.php" title="Profile" class="p-2 hover:bg-white/10 rounded-lg">
                        <i data-lucide="user" class="w-5 h-5 text-gray-400 hover:text-white"></i>
                    </a>

                    <!-- LOGOUT -->
                    <a href="logout.php" title="Logout" class="p-2 hover:text-red-500 opacity-30 hover:opacity-100 transition-all">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                    </a>
                </div>
            <?php else: ?>
                <!-- GUEST VIEW -->
                <div class="flex items-center gap-6 italic">
                    <a href="login.php" class="text-xs font-black uppercase text-slate-500 hover:text-emerald-600 transition-colors">Login</a>
                    <a href="signup.php" class="join-btn text-[10px] py-2.5 px-6 font-black">JOIN NOW</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- --- BOTTOM TIER --- -->
    <div class="max-w-7xl mx-auto px-10 py-3 hidden md:flex justify-center border-t border-white/5 bg-slate-50/10 dark:bg-transparent overflow-x-auto no-scrollbar">
        <nav class="flex items-center gap-10 text-[10px] font-black uppercase tracking-[0.25em] text-gray-500 italic whitespace-nowrap">
            <?php if($user_role == 'Seller'): ?>
                <a href="dashboard.php" class="nav-link text-emerald-500">Merchant Panel</a>
                <a href="my-products.php" class="nav-link">Inventory</a>
                <a href="upload-product.php" class="flex items-center gap-2 text-emerald-600 font-black"><i data-lucide="plus-circle" class="w-4 h-4"></i> Add Product</a>
                <a href="sales-report.php" class="nav-link">Revenue</a>
            <?php else: ?>
                <a href="products.php" class="nav-link">Categories</a>
                <a href="products.php?sale=1" class="nav-link text-red-500">Neural Sale %</a>
                <a href="upload-product.php" class="flex items-center gap-2 text-emerald-600 dark:text-emerald-400 font-black scale-110"><i data-lucide="aperture" class="w-4 h-4 animate-spin-slow"></i> AI SCANNER</a>
                <a href="impact.php" class="nav-link">Sustainability</a>
            <?php endif; ?>

<a href="protocol.php" class="nav-link border border-white/20 px-3 py-1 rounded-md hover:bg-emerald-500 hover:text-black transition-all">App Protocol</a>
        </nav>
    </div>
</header>