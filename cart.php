<?php 
session_start(); 
require_once 'includes/db_connect.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/header.php'; 
include 'includes/navbar.php'; 

$u_id = $_SESSION['user_id'];

// FIXED QUERY: Joining categories to get the actual name
$stmt = $pdo->prepare("
    SELECT p.*, c.name AS category_name, cr.id AS cart_id 
    FROM products p 
    JOIN cart cr ON p.id = cr.product_id 
    JOIN categories c ON p.category_id = c.id 
    WHERE cr.user_id = ?
");
$stmt->execute([$u_id]);
$items = $stmt->fetchAll();

$total = 0;
foreach($items as $i) { $total += $i['resale_price']; }
?>

<div class="max-w-6xl mx-auto py-16 px-6 min-h-screen relative z-10">
    <div class="flex items-center gap-4 mb-12">
        <h1 class="font-futuristic text-4xl font-black text-emerald-500 italic uppercase tracking-tighter">Neural <span class="text-slate-900 dark:text-white">Bag</span></h1>
        <span class="px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-500 text-[10px] font-black uppercase tracking-widest animate-pulse">
            Active Session
        </span>
    </div>

    <?php if(empty($items)): ?>
        <div class="text-center py-40 border-2 border-dashed border-emerald-500/10 rounded-[4rem] opacity-30 italic">
            <i data-lucide="shopping-cart" class="w-20 h-20 mx-auto mb-6"></i>
            <h3 class="font-futuristic text-2xl font-black uppercase tracking-[0.5em]">Inventory Empty</h3>
            <a href="products.php" class="text-emerald-500 font-black mt-6 inline-block border-b border-emerald-500 pb-1 text-xs">Connect to Market →</a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
            <!-- Left: Items List -->
            <div class="lg:col-span-2 space-y-6">
                <?php foreach($items as $i): ?>
                    <div class="product-card p-6 flex flex-col md:flex-row items-center gap-8 animate-in slide-in-from-left-5 duration-500">
                        <!-- Image -->
                        <div class="w-32 h-32 rounded-[2.5rem] overflow-hidden border border-white/5 bg-slate-100 dark:bg-black/20">
                            <img src="uploads/<?php echo $i['image_path']; ?>" class="w-full h-full object-cover">
                        </div>
                        <!-- Info -->
                        <div class="flex-1 text-center md:text-left italic">
                            <p class="text-[9px] font-black text-emerald-500 uppercase tracking-widest mb-1"><?php echo $i['category_name']; ?></p>
                            <h3 class="font-black text-2xl uppercase tracking-tighter mb-2"><?php echo $i['title']; ?></h3>
                            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-widest">AI ACCURACY: <?php echo $i['ai_score']; ?>/10</p>
                        </div>
                        <!-- Price & Action -->
                        <div class="text-center md:text-right">
                            <p class="text-3xl font-black text-emerald-500 mb-4 tracking-tighter italic">$<?php echo number_format($i['resale_price'], 2); ?></p>
                            <a href="remove_item.php?id=<?php echo $i['cart_id']; ?>" class="text-[9px] font-black text-red-500 border border-red-500/20 px-4 py-2 rounded-full uppercase tracking-widest hover:bg-red-500 hover:text-white transition-all">Remove Node</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Right: Checkout Sidebar -->
            <div class="lg:col-span-1 italic">
                <div class="bg-white dark:bg-[#020617]/60 backdrop-blur-3xl border border-emerald-500/20 rounded-[3.5rem] p-10 sticky top-32 shadow-2xl">
                    <h3 class="font-futuristic text-xl font-black mb-8 text-emerald-500 uppercase border-b border-white/5 pb-4">Authorization</h3>
                    
                    <div class="space-y-4 text-sm font-bold opacity-80">
                        <div class="flex justify-between"><span>Subtotal</span><span>$<?php echo number_format($total, 2); ?></span></div>
                        <div class="flex justify-between text-emerald-500"><span>Neural Shipping</span><span>FREE</span></div>
                        <div class="flex justify-between text-gray-500"><span>Sustainability Credit</span><span>-$0.00</span></div>
                    </div>

                    <div class="mt-10 pt-10 border-t border-emerald-500/20 flex justify-between items-end">
                        <span class="text-[10px] uppercase font-black opacity-40">Final Amount</span>
                        <span class="text-5xl font-black text-emerald-500 leading-none tracking-tighter">$<?php echo number_format($total, 2); ?></span>
                    </div>

                    <!-- ORDER NOW BUTTON -->
                    <a href="process_order.php" class="join-btn w-full mt-10 block py-5 text-center font-black tracking-[0.2em] shadow-[0_20px_40px_rgba(16,185,129,0.3)]">
                        AUTHORIZE TRANSACTION <i data-lucide="zap" class="inline-block ml-2 w-4 h-4 fill-white"></i>
                    </a>
                    
                    <p class="text-center mt-6 text-[8px] text-gray-500 uppercase font-bold tracking-widest">Encrypted neural transfer protocol active.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>