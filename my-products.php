<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 

// Security Check: Only Seller can access
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];
$u_stmt = $pdo->prepare("SELECT user_type FROM users WHERE id = ?");
$u_stmt->execute([$u_id]);
$role = $u_stmt->fetchColumn();

if($role !== 'Seller') { echo "Access Denied: Only Merchants can access this portal."; exit; }

// Fetch Merchant's Products
$stmt = $pdo->prepare("SELECT p.*, c.name as cat_name FROM products p JOIN categories c ON p.category_id = c.id WHERE p.seller_id = ? ORDER BY p.created_at DESC");
$stmt->execute([$u_id]);
$my_nodes = $stmt->fetchAll();

include 'includes/header.php'; include 'includes/navbar.php'; 
?>

<main class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-16 gap-8 animate-in fade-in slide-in-from-top-5 duration-700">
        <div>
            <h1 class="font-futuristic text-5xl font-black text-slate-900 dark:text-white uppercase tracking-tighter">
                NEURAL <span class="text-emerald-500">INVENTORY</span>
            </h1>
            <p class="text-[10px] text-gray-500 uppercase font-black tracking-[0.4em] mt-2 italic">Global Node Mainframe // Merchant Access</p>
        </div>
        <a href="upload-product.php" class="bg-emerald-500 text-black px-10 py-4 rounded-2xl font-black uppercase italic text-xs flex items-center gap-3 shadow-2xl hover:scale-105 transition-all">
            <i data-lucide="plus-circle" class="w-4 h-4"></i> Deploy New Node
        </a>
    </div>

    <!-- Inventory Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
        <?php if(empty($my_nodes)): ?>
            <div class="col-span-full text-center py-40 border-2 border-dashed border-white/10 rounded-[4rem]">
                <i data-lucide="package-search" class="w-16 h-16 text-gray-700 mx-auto mb-6"></i>
                <p class="text-gray-500 uppercase font-black tracking-widest text-xs">No active nodes detected in your terminal.</p>
            </div>
        <?php else: foreach($my_nodes as $node): ?>
            <div class="bg-white dark:bg-slate-900/40 backdrop-blur-2xl border border-slate-200 dark:border-white/5 p-6 rounded-[3rem] shadow-xl hover:border-emerald-500/30 transition-all group">
                <div class="flex items-start justify-between mb-6">
                    <span class="px-3 py-1 bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 text-[8px] font-black uppercase rounded-lg italic">
                        AI Score: <?php echo $node['ai_score']; ?>
                    </span>
                    <div class="flex gap-2">
                        <button onclick="deleteNode(<?php echo $node['id']; ?>)" class="p-2 text-gray-400 hover:text-red-500 transition-colors">
                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="aspect-square bg-slate-100 dark:bg-black/20 rounded-[2.5rem] mb-8 flex items-center justify-center p-8 overflow-hidden">
                    <img src="uploads/<?php echo $node['image_path']; ?>" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-700">
                </div>

                <div class="space-y-4">
                    <h3 class="text-slate-900 dark:text-white font-black uppercase text-xl truncate"><?php echo $node['title']; ?></h3>
                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-[9px] text-gray-500 uppercase font-bold"><?php echo $node['cat_name']; ?></p>
                            <p class="text-2xl text-emerald-500 font-black tracking-tighter">$<?php echo number_format($node['resale_price'], 2); ?></p>
                        </div>
                        <div class="text-right">
                            <p class="text-[8px] text-gray-500 uppercase font-black mb-1">Status Protocol</p>
                            <span class="px-3 py-1 rounded-full text-[8px] font-black uppercase italic <?php echo ($node['status'] == 'Available') ? 'bg-blue-500/10 text-blue-500 border border-blue-500/20' : 'bg-amber-500/10 text-amber-500 border border-amber-500/20'; ?>">
                                <?php echo $node['status']; ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="pt-6 border-t border-white/5 flex gap-3">
                        <a href="product-details.php?id=<?php echo $node['id']; ?>" class="flex-1 py-3 bg-slate-900 dark:bg-white text-white dark:text-black rounded-xl text-[9px] font-black uppercase text-center hover:bg-emerald-500 dark:hover:bg-emerald-500 transition-all">
                            View Live Node
                        </a>
                        <a href="edit-product.php?id=<?php echo $node['id']; ?>" class="px-5 py-3 border border-slate-300 dark:border-white/10 text-slate-700 dark:text-white rounded-xl text-[9px] font-black uppercase hover:bg-white/10 transition-all">
                            Edit
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>

</main>

<script>
function deleteNode(id) {
    if(confirm("Are you sure you want to terminate this neural node?")) {
        window.location.href = `process_delete.php?id=${id}`;
    }
}
</script>

<?php include 'includes/footer.php'; ?>