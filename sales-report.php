<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 

// Security: Only Merchant Access
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$u_stmt = $pdo->prepare("SELECT user_type FROM users WHERE id = ?");
$u_stmt->execute([$u_id]);
$role = $u_stmt->fetchColumn();

if(strtolower($role) !== 'seller') { 
    header("Location: dashboard.php");
    exit; 
}

/** 
 * BUG FIX: $0.00 Payment Issue
 * Hum Directly Products table se price uthayenge agar orders mein zero hai.
 */

// 1. Total Revenue (Confirmed)
$rev_stmt = $pdo->prepare("SELECT SUM(p.resale_price) FROM orders o JOIN products p ON o.product_id = p.id WHERE o.seller_id = ? AND o.status = 'Delivered'");
$rev_stmt->execute([$u_id]);
$total_revenue = $rev_stmt->fetchColumn() ?? 0;

// 2. Pending Capital
$pend_stmt = $pdo->prepare("SELECT SUM(p.resale_price) FROM orders o JOIN products p ON o.product_id = p.id WHERE o.seller_id = ? AND o.status IN ('Processing', 'In Transit')");
$pend_stmt->execute([$u_id]);
$pending_revenue = $pend_stmt->fetchColumn() ?? 0;

// 3. Successful Protocols Count
$count_stmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE seller_id = ? AND status != 'Cancelled'");
$count_stmt->execute([$u_id]);
$total_sales = $count_stmt->fetchColumn();

// 4. Transaction Logs
$history_stmt = $pdo->prepare("SELECT o.*, p.title, p.resale_price as item_val, u.full_name as buyer_name 
                               FROM orders o 
                               JOIN products p ON o.product_id = p.id 
                               JOIN users u ON o.buyer_id = u.id 
                               WHERE o.seller_id = ? 
                               ORDER BY o.created_at DESC");
$history_stmt->execute([$u_id]);
$transactions = $history_stmt->fetchAll();

include 'includes/header.php'; include 'includes/navbar.php'; 
?>

<main class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    
    <!-- --- HEADER --- -->
    <div class="flex flex-col md:flex-row justify-between items-end mb-16 gap-8 animate-in fade-in slide-in-from-bottom-4 duration-700">
        <div>
            <h1 class="font-futuristic text-5xl md:text-7xl font-black text-slate-900 dark:text-white uppercase tracking-tighter leading-none">
                NEURAL <span class="text-emerald-500">REVENUE</span>
            </h1>
            <p class="text-[10px] text-gray-500 font-black uppercase tracking-[0.4em] mt-4">Financial Ledger // Sync v4.0</p>
        </div>
        <div class="flex gap-4">
            <button onclick="window.print()" class="text-[10px] font-black uppercase text-slate-500 border border-slate-300 dark:border-white/10 px-6 py-3 rounded-xl hover:bg-emerald-500/10 transition-all flex items-center gap-2">
                <i data-lucide="printer" class="w-3 h-3"></i> Print
            </button>
            <!-- FULLY FUNCTIONAL EXPORT LINK -->
            <a href="export_revenue.php" class="bg-emerald-500 text-black px-8 py-3 rounded-xl font-black uppercase italic text-[10px] shadow-2xl hover:scale-105 transition-all flex items-center gap-2">
                <i data-lucide="download" class="w-3 h-3"></i> Export Data
            </a>
        </div>
    </div>

    <!-- --- STATS GRID --- -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
        <!-- Revenue Card -->
        <div class="bg-emerald-500 text-black p-10 rounded-[3.5rem] shadow-[0_25px_60px_rgba(16,185,129,0.2)] relative overflow-hidden group">
            <i data-lucide="trending-up" class="absolute right-[-10px] bottom-[-10px] w-32 h-32 opacity-10"></i>
            <p class="text-[10px] font-black uppercase tracking-widest mb-4 opacity-70">Total Net Value</p>
            <h2 class="text-6xl font-black tracking-tighter">$<?php echo number_format($total_revenue, 2); ?></h2>
            <div class="mt-8 flex items-center gap-2">
                <span class="bg-black/10 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-tighter">Confirmed Node</span>
            </div>
        </div>

        <!-- Pending Card -->
        <div class="bg-white dark:bg-slate-900/40 backdrop-blur-2xl border border-slate-200 dark:border-white/5 p-10 rounded-[3.5rem] shadow-xl">
            <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-4">Pending Capital</p>
            <h2 class="text-6xl text-slate-900 dark:text-white font-black tracking-tighter">$<?php echo number_format($pending_revenue, 2); ?></h2>
            <div class="mt-8 flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                <span class="text-amber-500 text-[9px] font-black uppercase italic">In Transit</span>
            </div>
        </div>

        <!-- Sales Card -->
        <div class="bg-white dark:bg-slate-900/40 backdrop-blur-2xl border border-slate-200 dark:border-white/5 p-10 rounded-[3.5rem] shadow-xl">
            <p class="text-[10px] text-gray-500 font-black uppercase tracking-widest mb-4">Successful Protocols</p>
            <h2 class="text-6xl text-slate-900 dark:text-white font-black tracking-tighter"><?php echo $total_sales; ?></h2>
            <p class="mt-8 text-[9px] text-emerald-500 font-black uppercase tracking-[0.3em]">Accuracy: 99.9%</p>
        </div>
    </div>

    <!-- --- TRANSACTION TABLE --- -->
    <div class="bg-white dark:bg-slate-900/40 backdrop-blur-2xl border border-slate-200 dark:border-white/5 rounded-[4rem] overflow-hidden shadow-2xl">
        <div class="p-10 border-b border-slate-100 dark:border-white/5 flex justify-between items-center">
            <h3 class="text-slate-900 dark:text-white font-black uppercase tracking-widest text-sm italic">Protocol History Ledger</h3>
            <span class="text-[8px] text-gray-400 font-black uppercase bg-white/5 px-3 py-1 rounded-full border border-white/5">Live Data Feed</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-[10px] text-gray-400 uppercase tracking-[0.2em] border-b border-slate-100 dark:border-white/5">
                        <th class="px-10 py-8">Node ID</th>
                        <th class="px-10 py-8">Description</th>
                        <th class="px-10 py-8">Explorer</th>
                        <th class="px-10 py-8 text-emerald-500">Value</th>
                        <th class="px-10 py-8">Protocol Status</th>
                    </tr>
                </thead>
                <tbody class="text-xs font-bold">
                    <?php if(empty($transactions)): ?>
                        <tr><td colspan="5" class="px-10 py-32 text-center opacity-30 uppercase tracking-[0.4em] text-slate-900 dark:text-white">No nodes synchronized.</td></tr>
                    <?php else: foreach($transactions as $t): ?>
                        <tr class="border-b border-slate-50 dark:border-white/5 hover:bg-emerald-500/5 transition-all group">
                            <td class="px-10 py-8 text-slate-400 group-hover:text-emerald-500 transition-colors">#<?php echo $t['order_number'] ?? $t['id']; ?></td>
                            <td class="px-10 py-8 text-slate-900 dark:text-white uppercase font-black"><?php echo $t['title']; ?></td>
                            <td class="px-10 py-8 text-slate-500 uppercase font-medium"><?php echo $t['buyer_name']; ?></td>
                            <td class="px-10 py-8 text-emerald-500 font-black text-lg tracking-tighter">
                                $<?php echo number_format($t['item_val'], 2); ?>
                            </td>
                            <td class="px-10 py-8">
                                <span class="px-4 py-1.5 rounded-xl text-[9px] font-black uppercase italic 
                                    <?php 
                                        if($t['status'] == 'Delivered') echo 'bg-emerald-500/10 text-emerald-500 border border-emerald-500/20'; 
                                        elseif($t['status'] == 'Cancelled') echo 'bg-red-500/10 text-red-500 border border-red-500/20';
                                        else echo 'bg-amber-500/10 text-amber-500 border border-amber-500/20'; 
                                    ?>">
                                    <?php echo $t['status']; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<?php include 'includes/footer.php'; ?>