<?php 
session_start(); 
require_once 'includes/db_connect.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Fetch total from bag
$u_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT SUM(p.resale_price) as total FROM products p JOIN cart c ON p.id = c.product_id WHERE c.user_id = ?");
$stmt->execute([$u_id]);
$order_total = $stmt->fetchColumn();

if(!$order_total) { header("Location: products.php"); exit(); }
?>

<div class="max-w-5xl mx-auto py-16 px-6 min-h-screen">
    <div class="text-center mb-16">
        <h2 class="font-futuristic text-4xl font-black text-emerald-500 uppercase italic mb-2 tracking-tighter">Secure <span class="text-slate-900 dark:text-white">Authorization</span></h2>
        <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.4em]">Finalize your neural transaction</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
        <!-- A. Delivery Node Details -->
        <div class="space-y-8 animate-in slide-in-from-left-5 duration-700">
            <h3 class="font-futuristic text-sm font-black uppercase tracking-widest text-emerald-500 flex items-center gap-3">
                <i data-lucide="map-pin" class="w-4 h-4"></i> Delivery Protocol
            </h3>
            <div class="space-y-4">
                <input type="text" placeholder="Recipient Identity (Name)" class="search-input">
                <input type="text" placeholder="Neural Node Address (Street)" class="search-input">
                <div class="grid grid-cols-2 gap-4">
                    <input type="text" placeholder="City Node" class="search-input">
                    <input type="text" placeholder="Postal Code" class="search-input">
                </div>
            </div>
        </div>

        <!-- B. Payment Authorization -->
        <div class="space-y-8 animate-in slide-in-from-right-5 duration-700">
            <h3 class="font-futuristic text-sm font-black uppercase tracking-widest text-emerald-500 flex items-center gap-3">
                <i data-lucide="shield-check" class="w-4 h-4"></i> Neural Transfer
            </h3>
            
            <!-- Futuristic Card UI -->
            <div class="bg-emerald-600 p-8 rounded-[2.5rem] text-white shadow-2xl relative overflow-hidden group">
                <div class="absolute -top-10 -right-10 w-40 h-40 bg-white/10 rounded-full blur-3xl group-hover:scale-150 transition-transform duration-1000"></div>
                <div class="flex justify-between items-start mb-10">
                    <i data-lucide="contact-2" class="w-10 h-10 opacity-50"></i>
                    <p class="font-black italic uppercase tracking-widest opacity-50 text-[10px]">Neural Wallet v1</p>
                </div>
                <p class="text-2xl font-black tracking-[0.2em] mb-10 italic text-center">**** **** **** 8821</p>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-[8px] uppercase font-bold opacity-50 mb-1 tracking-widest">Authorized Member</p>
                        <p class="font-black uppercase text-xs"><?php echo $_SESSION['name']; ?></p>
                    </div>
                    <p class="text-[10px] font-black italic">EXP: 04/28</p>
                </div>
            </div>

            <div class="bg-emerald-500/5 border border-emerald-500/10 p-6 rounded-3xl">
                <div class="flex justify-between items-end mb-4">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Total Authorization</span>
                    <span class="text-3xl font-black italic text-emerald-500 leading-none">$<?php echo number_format($order_total, 2); ?></span>
                </div>
                <form action="process_order.php" method="POST">
                    <button type="submit" class="join-btn w-full py-5 text-lg font-black tracking-[0.3em] shadow-xl">
                        AUTHORIZE TRANSFER <i data-lucide="zap" class="inline-block ml-2 fill-white animate-pulse"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>