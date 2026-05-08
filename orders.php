<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 

if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$u_type = $pdo->prepare("SELECT user_type FROM users WHERE id = ?");
$u_type->execute([$u_id]);
$user_role = $u_type->fetchColumn();

// --- 1. MARK NOTIFICATIONS AS SEEN ---
if($user_role == 'Seller') {
    // Merchant visits: Clear merchant notifications
    $pdo->prepare("UPDATE orders SET is_seen = 1 WHERE seller_id = ? AND is_seen = 0")->execute([$u_id]);
} else {
    // Explorer visits: Clear buyer notifications
    $pdo->prepare("UPDATE orders SET is_seen_buyer = 1 WHERE buyer_id = ? AND is_seen_buyer = 0")->execute([$u_id]);
}

// --- 2. FETCH ORDERS WITH COUNTER-PARTY DETAILS ---
if ($user_role == 'Seller') {
    $sql = "SELECT o.*, p.title, p.image_path, u.full_name as counter_party FROM orders o 
            JOIN products p ON o.product_id = p.id 
            JOIN users u ON o.buyer_id = u.id 
            WHERE o.seller_id = ? ORDER BY o.created_at DESC";
} else {
    $sql = "SELECT o.*, p.title, p.image_path, u.full_name as counter_party FROM orders o 
            JOIN products p ON o.product_id = p.id 
            JOIN users u ON o.seller_id = u.id 
            WHERE o.buyer_id = ? ORDER BY o.created_at DESC";
}
$stmt = $pdo->prepare($sql); 
$stmt->execute([$u_id]); 
$orders = $stmt->fetchAll();

include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<div class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    <div class="flex items-center justify-between mb-12">
        <h1 class="font-futuristic text-4xl font-black text-emerald-500 uppercase tracking-tighter">
            Neural <span class="text-white">Acquisitions</span>
        </h1>
        <div class="text-[10px] bg-white/5 border border-white/10 px-4 py-2 rounded-full uppercase tracking-widest text-gray-400">
            Current Node: <span class="text-emerald-500">#<?php echo ($user_role == 'Seller') ? 'MER-01' : 'EXP-03'; ?></span>
        </div>
    </div>

    <?php if(empty($orders)): ?>
        <div class="text-center py-20 bg-white/5 rounded-3xl border border-dashed border-white/10">
            <i data-lucide="package-search" class="w-12 h-12 text-gray-600 mx-auto mb-4"></i>
            <p class="text-gray-500 uppercase text-xs tracking-widest font-black">No Active Protocols Found</p>
        </div>
    <?php else: ?>
        <?php foreach($orders as $o): ?>
            <?php 
                // Dynamic Status Colors
                $status_color = 'text-gray-400';
                if($o['status'] == 'Processing') $status_color = 'text-amber-500';
                if($o['status'] == 'In Transit') $status_color = 'text-blue-500';
                if($o['status'] == 'Delivered') $status_color = 'text-emerald-500';
                if($o['status'] == 'Cancelled') $status_color = 'text-red-500';
            ?>
            <div class="product-card p-8 mb-8 flex flex-col md:flex-row items-center gap-10 border border-white/5 bg-slate-900/50 backdrop-blur-xl rounded-[40px] hover:border-emerald-500/30 transition-all group">
                
                <!-- Product Image -->
                <div class="w-32 h-32 rounded-3xl overflow-hidden bg-white border border-white/10 p-2 shadow-2xl group-hover:scale-105 transition-transform">
                    <img src="uploads/<?php echo $o['image_path'] ? $o['image_path'] : 'default.jpg'; ?>" class="w-full h-full object-contain">
                </div>

                <!-- Product Details -->
                <div class="flex-1 text-center md:text-left">
                    <span class="text-[9px] font-black text-emerald-500 uppercase bg-emerald-500/10 px-3 py-1 rounded-full mb-3 inline-block tracking-tighter">
                        ORDER ID: #<?php echo $o['order_number']; ?>
                    </span>
                    <h3 class="text-2xl font-black uppercase text-white mb-2"><?php echo $o['title']; ?></h3>
                    <p class="text-[10px] text-gray-500 uppercase tracking-widest font-bold">
                        <?php echo ($user_role == 'Seller') ? 'Buyer Identity' : 'Authorized Merchant'; ?>: 
                        <span class="text-slate-300"><?php echo $o['counter_party']; ?></span>
                    </p>
                </div>

                <!-- Command / Status Section -->
                <div class="text-right space-y-4 min-w-[250px]">
                    <div class="text-[10px] font-black uppercase text-gray-500 mb-2 tracking-widest">
                        Protocol Status: <span class="<?php echo $status_color; ?>"><?php echo strtoupper($o['status']); ?></span>
                    </div>
                    
                    <?php if($user_role == 'Seller' && !in_array($o['status'], ['Delivered', 'Cancelled'])): ?>
                        <!-- MERCHANT CONTROLS -->
                        <form action="update_protocol.php" method="POST" class="flex flex-col gap-3">
                            <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                            
                            <div class="flex gap-2">
                                <input type="text" name="eta" placeholder="ETA (e.g. 3 Days)" 
                                       class="bg-black/40 border border-white/10 rounded-xl px-4 py-2 text-[10px] text-white focus:outline-none focus:border-emerald-500 w-full" required>
                                <button type="submit" name="action" value="ship" 
                                        class="bg-emerald-500 text-black px-4 py-2 rounded-xl text-[9px] font-black uppercase shadow-[0_0_15px_rgba(16,185,129,0.4)] hover:bg-emerald-400">
                                    Dispatch
                                </button>
                            </div>

                            <div class="flex gap-2">
                                <button type="submit" name="action" value="cancel" 
                                        class="flex-1 bg-red-500/10 text-red-500 border border-red-500/20 px-3 py-2 rounded-xl text-[9px] font-black uppercase hover:bg-red-500 hover:text-white transition-all">
                                    Abort
                                </button>
                                <button type="submit" name="action" value="complete" 
                                        class="flex-1 bg-blue-600 text-white px-3 py-2 rounded-xl text-[9px] font-black uppercase hover:bg-blue-500 transition-all">
                                    Mark Delivered
                                </button>
                            </div>
                        </form>
                    <?php else: ?>
                        <!-- BUYER / STATIC VIEW -->
                        <div class="bg-white/5 border border-white/10 p-5 rounded-3xl backdrop-blur-md">
                            <p class="text-[9px] text-gray-500 uppercase tracking-widest mb-1 font-black">Neural ETA Protocol</p>
                            <p class="text-lg text-emerald-500 font-black italic">
                                <?php echo ($o['status'] == 'Delivered') ? 'ARRIVED' : ($o['delivery_eta'] ? $o['delivery_eta'] : 'Awaiting Protocol'); ?>
                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>