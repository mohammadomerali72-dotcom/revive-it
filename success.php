<?php 
session_start(); 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<main class="min-h-[80vh] flex items-center justify-center text-center px-6">
    <div class="max-w-2xl animate-in zoom-in duration-1000">
        <div class="w-32 h-32 bg-emerald-500 rounded-full flex items-center justify-center mx-auto mb-10 shadow-[0_0_50px_rgba(16,185,129,0.5)]">
            <i data-lucide="check" class="text-white w-16 h-16 stroke-[4px]"></i>
        </div>
        
        <h1 class="font-futuristic text-5xl font-black text-emerald-500 uppercase tracking-tighter mb-4 italic italic">Authorization Success</h1>
        <p class="text-gray-500 font-bold uppercase tracking-[0.4em] text-xs mb-10">Order Identity: <span class="text-slate-900 dark:text-white"><?php echo $_GET['order']; ?></span></p>
        
        <p class="text-slate-500 dark:text-gray-400 text-lg italic mb-12">Your neural transaction is complete. The circular loop has been strengthened. Check your Buyer Hub for transit updates.</p>
        
        <div class="flex gap-6 justify-center">
            <a href="dashboard.php" class="join-btn px-10 py-4 text-xs italic tracking-widest">Go to Hub</a>
            <a href="products.php" class="bg-white/5 border border-white/10 px-10 py-4 rounded-2xl font-bold text-xs uppercase tracking-widest hover:bg-emerald-500/10 transition-all">Continue Exploring</a>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>