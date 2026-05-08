<?php 
session_start(); 
require_once 'includes/db_connect.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/header.php'; 
include 'includes/navbar.php'; 

$u_id = $_SESSION['user_id'];

// Query to get items from watchlist JOINED with products and categories
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS cat_name 
    FROM products p 
    JOIN watchlist w ON p.id = w.product_id 
    JOIN categories c ON p.category_id = c.id 
    WHERE w.user_id = ?
");
$stmt->execute([$u_id]);
$wishlist_items = $stmt->fetchAll();
?>

<div class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10">
    <div class="flex items-center gap-4 mb-12 italic">
        <h1 class="font-futuristic text-4xl font-black text-emerald-500 uppercase tracking-tighter">Neural <span class="text-slate-900 dark:text-white">Watchlist</span></h1>
        <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 text-[9px] font-black uppercase tracking-[0.3em]">Monitoring Active</span>
    </div>

    <?php if(empty($wishlist_items)): ?>
        <!-- Empty State -->
        <div class="text-center py-40 border-2 border-dashed border-emerald-500/10 rounded-[4rem] opacity-30 italic">
            <i data-lucide="heart" class="w-20 h-20 mx-auto mb-6"></i>
            <h3 class="font-futuristic text-2xl font-black uppercase tracking-[0.5em]">No Nodes Tracked</h3>
            <a href="products.php" class="text-emerald-500 font-black mt-6 inline-block border-b border-emerald-500 pb-1 text-xs uppercase italic tracking-widest">Connect to Market →</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-10">
            <?php foreach($wishlist_items as $p): ?>
                <div class="product-card group relative p-5 animate-in zoom-in duration-500">
                    <!-- Image -->
                    <div class="product-img-box rounded-[2.5rem] mb-6 overflow-hidden bg-white">
                        <img src="uploads/<?php echo $p['image_path']; ?>" class="group-hover:scale-110 transition-all duration-700 w-full h-full object-contain p-4">
                    </div>
                    <!-- Info -->
                    <div class="text-center italic px-2">
                        <p class="text-[9px] text-emerald-500 font-black uppercase mb-1"><?php echo $p['cat_name']; ?></p>
                        <h3 class="font-bold text-sm truncate uppercase"><?php echo $p['title']; ?></h3>
                        <p class="text-xl font-black mt-2 text-emerald-500">$<?php echo number_format($p['resale_price'], 2); ?></p>
                        
                        <div class="flex gap-2 mt-6">
                            <a href="product-details.php?id=<?php echo $p['id']; ?>" class="flex-1 bg-white/5 border border-white/10 py-3 rounded-xl text-[9px] font-black uppercase hover:text-emerald-500 transition-all text-center">Inspect</a>
                            <!-- Remove Button -->
                            <button onclick="removeFromWatchlist(<?php echo $p['id']; ?>)" class="p-3 bg-red-500/10 text-red-500 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<script>
// Function to handle removal via AJAX
function removeFromWatchlist(id) {
    const formData = new FormData();
    formData.append('product_id', id);

    fetch('add_to_watchlist.php', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if(data.status === 'removed') {
            location.reload(); // Refresh page to update list
        }
    });
}
</script>

<?php include 'includes/footer.php'; ?>