<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 

// Data fetch: Featured products for the feed (Logged-in only)
$featured = $pdo->query("SELECT * FROM products WHERE ai_score >= 8.0 ORDER BY created_at DESC LIMIT 8")->fetchAll();
$total_revived = 1243; 
?>

<main class="min-h-screen transition-all duration-700 italic overflow-hidden">

    <?php if(!isset($_SESSION['user_id'])): ?>
    <!-- ==========================================
         GUEST VIEW: THE MANIFESTO (CINEMATIC HERO)
         ========================================== -->
    <section class="relative min-h-screen flex flex-col items-center justify-center text-center px-6 pt-20">
        <!-- Background Decorative Orbs -->
        <div class="absolute top-1/4 left-1/2 -translate-x-1/2 w-[600px] h-[600px] bg-emerald-500/5 rounded-full blur-[120px] animate-pulse pointer-events-none"></div>

        <div class="z-10 animate-in fade-in zoom-in duration-1000 flex flex-col items-center">
            <!-- Neural Badge -->
            <div class="inline-flex items-center gap-3 px-5 py-2 border border-emerald-500/20 bg-emerald-500/5 rounded-full mb-12 shadow-2xl">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                </span>
                <span class="text-emerald-500 text-[10px] font-black tracking-[0.4em] uppercase">Neural Protocol v4.2 Active</span>
            </div>

            <!-- MAIN HEADING (Fixed Spacing & Size) -->
            <h1 class="font-futuristic leading-[0.8] tracking-tighter mb-12">
                <span class="block text-slate-400 dark:text-white/10 text-6xl md:text-[9rem] lg:text-[11rem] font-black uppercase">RE-THINK</span>
                <span class="block text-emerald-500 text-6xl md:text-[9rem] lg:text-[11rem] font-black uppercase -mt-4 md:-mt-8 drop-shadow-[0_0_50px_rgba(16,185,129,0.3)]">RE-COMMERCE.</span>
            </h1>

            <p class="max-w-2xl mx-auto text-slate-500 dark:text-gray-400 text-lg md:text-xl mb-16 font-bold uppercase tracking-widest leading-relaxed">
                The world's first AI-powered ecosystem for <br class="hidden md:block">
                <span class="text-slate-900 dark:text-white border-b-2 border-emerald-500/30">luxury hardware</span> and <span class="text-slate-900 dark:text-white border-b-2 border-emerald-500/30">verified fashion nodes.</span>
            </p>

            <div class="flex flex-col sm:flex-row gap-10 justify-center items-center">
                <a href="signup.php" class="join-btn text-xl px-16 py-7 flex items-center gap-4 group shadow-[0_20px_50px_rgba(16,185,129,0.3)] hover:scale-105 transition-all">
                    JOIN THE MAINFRAME <i data-lucide="arrow-right" class="group-hover:translate-x-2 transition-transform"></i>
                </a>
                <a href="login.php" class="text-slate-400 hover:text-emerald-500 transition-colors uppercase font-black text-xs tracking-widest border-b border-transparent hover:border-emerald-500 pb-1">
                    Authorization Login
                </a>
            </div>
        </div>

        <!-- Mouse Scroll Icon -->
        <div class="mt-24 opacity-20 animate-bounce">
            <i data-lucide="mouse" class="w-6 h-6"></i>
        </div>
    </section>

    <?php else: ?>
    <!-- ==========================================
         APP VIEW: THE FEED (LOGGED IN INTERFACE)
         ========================================== -->
    <section class="max-w-[1500px] mx-auto py-12 px-6 lg:px-10 animate-in fade-in duration-1000">
        
        <!-- STATUS TICKER -->
        <div class="bg-white/50 dark:bg-slate-900/40 backdrop-blur-3xl border border-slate-200 dark:border-white/5 p-8 rounded-[3.5rem] mb-20 flex flex-wrap justify-between items-center gap-8 shadow-2xl">
            <div class="flex gap-16">
                <div class="border-l-2 border-emerald-500 pl-6">
                    <p class="text-[9px] text-gray-500 font-black uppercase tracking-widest mb-1">Total Nodes Revived</p>
                    <p class="text-4xl text-slate-900 dark:text-white font-black"><?php echo number_format($total_revived); ?><span class="text-emerald-500 text-sm ml-1">+</span></p>
                </div>
                <div class="border-l-2 border-blue-500 pl-6">
                    <p class="text-[9px] text-gray-500 font-black uppercase tracking-widest mb-1">Carbon Saved</p>
                    <p class="text-4xl text-slate-900 dark:text-white font-black">42.8 <span class="text-xs text-blue-500">TONS</span></p>
                </div>
            </div>

            <div class="hidden lg:flex items-center gap-6 bg-emerald-500/5 px-6 py-4 rounded-3xl border border-emerald-500/10">
                <div class="text-right">
                    <p class="text-[10px] text-slate-900 dark:text-white font-black uppercase">Neural Link: <span class="text-emerald-500">Active</span></p>
                    <p class="text-[8px] text-gray-500 font-bold uppercase tracking-tighter">Mainframe Synced 100%</p>
                </div>
                <div class="w-12 h-12 rounded-full bg-emerald-500/10 flex items-center justify-center animate-spin-slow">
                    <i data-lucide="aperture" class="w-6 h-6 text-emerald-500"></i>
                </div>
            </div>
        </div>

        <!-- SECTION HEADER -->
        <div class="flex flex-col md:flex-row justify-between items-center md:items-end mb-16 gap-6">
            <div class="text-center md:text-left">
                <h2 class="font-futuristic text-5xl font-black uppercase text-slate-900 dark:text-white tracking-tighter leading-none">Neural <span class="text-emerald-500">Drops</span></h2>
                <p class="text-[10px] text-gray-500 font-black uppercase tracking-[0.5em] mt-3 italic">Real-time Authenticated Hardware Feed</p>
            </div>
            <a href="products.php" class="group flex items-center gap-3 text-xs font-black uppercase text-emerald-500 hover:tracking-[0.2em] transition-all italic">
                Initialize Search <i data-lucide="arrow-right" class="w-5 h-5 group-hover:translate-x-2 transition-transform"></i>
            </a>
        </div>

        <!-- PRODUCT GRID (Fixed Alignment) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10 mb-32">
            <?php foreach($featured as $p): ?>
                <div class="product-card group bg-white dark:bg-slate-900/50 border border-slate-200 dark:border-white/5 rounded-[3rem] p-6 transition-all duration-500 hover:border-emerald-500/40 relative overflow-hidden shadow-xl">
                    <!-- AI Badge -->
                    <div class="absolute top-6 right-6 z-20 text-right">
                        <span class="text-[8px] text-emerald-500 font-black uppercase bg-black/80 px-2 py-1.5 rounded-lg border border-emerald-500/20 block mb-1">AI Score</span>
                        <span class="text-2xl font-black text-slate-900 dark:text-white"><?php echo $p['ai_score']; ?></span>
                    </div>

                    <!-- Image Container (Locked Aspect Ratio) -->
                    <div class="aspect-square rounded-[2.5rem] bg-slate-100 dark:bg-black/30 mb-8 flex items-center justify-center p-10 overflow-hidden relative">
                        <img src="uploads/<?php echo $p['image_path']; ?>" class="max-w-full max-h-full object-contain group-hover:scale-110 transition-transform duration-1000">
                    </div>

                    <!-- Details -->
                    <div class="px-2">
                        <h3 class="text-slate-900 dark:text-white font-black uppercase text-lg mb-2 truncate group-hover:text-emerald-500 transition-colors"><?php echo $p['title']; ?></h3>
                        <div class="flex justify-between items-center mb-8">
                            <p class="text-3xl text-emerald-500 font-black tracking-tighter leading-none">$<?php echo number_format($p['resale_price'], 2); ?></p>
                            <span class="text-[8px] text-gray-500 font-black uppercase tracking-widest">Secured</span>
                        </div>
                        <a href="product-details.php?id=<?php echo $p['id']; ?>" class="block w-full py-5 bg-slate-900 dark:bg-white text-white dark:text-black rounded-2xl text-[10px] font-black uppercase text-center hover:bg-emerald-500 dark:hover:bg-emerald-500 dark:hover:text-white transition-all shadow-xl">
                            Verify Acquisition
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- SUSTAINABILITY TERMINAL (Proper Alignment) -->
        <section class="mt-32 p-12 md:p-24 bg-slate-900 dark:bg-emerald-500/5 border border-emerald-500/20 rounded-[5rem] relative overflow-hidden group shadow-2xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 items-center gap-24 relative z-10">
                <div class="text-center lg:text-left">
                    <h2 class="font-futuristic text-5xl md:text-8xl font-black uppercase mb-10 leading-[0.9] text-white">
                        THE <span class="text-emerald-500">ETHICAL</span> LOGIC.
                    </h2>
                    <p class="text-gray-400 text-lg md:text-xl italic leading-relaxed mb-16 uppercase tracking-widest font-bold">
                        Our AI models calculate the exact carbon offset for every node revived. <br class="hidden md:block"> Join the circular economy mainframe.
                    </p>
                    <button onclick="openImpactCalculator()" class="bg-emerald-500 text-black px-16 py-7 rounded-2xl font-black uppercase italic text-sm hover:scale-105 transition-transform flex items-center gap-5 shadow-[0_20px_60px_rgba(16,185,129,0.4)] mx-auto lg:mx-0">
                        Calculate Neural Impact <i data-lucide="calculator" class="w-7 h-7"></i>
                    </button>
                </div>
                <!-- Interactive Leaf Icon -->
                <div class="hidden lg:flex justify-center relative">
                    <div class="absolute -inset-20 bg-emerald-500/10 rounded-full blur-[120px] animate-pulse"></div>
                    <i data-lucide="leaf" class="w-80 h-80 text-emerald-500/5 relative z-10"></i>
                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center">
                        <p class="text-7xl font-black text-white italic">94<span class="text-emerald-500 text-3xl">%</span></p>
                        <p class="text-[10px] font-black uppercase text-gray-600 tracking-[0.5em] mt-4">Waste Reduction</p>
                    </div>
                </div>
            </div>
        </section>

    </section>
    <?php endif; ?>

</main>

<!-- IMPACT MODAL (Functional) -->
<div id="impactModal" class="fixed inset-0 z-[1000] hidden items-center justify-center bg-black/95 backdrop-blur-3xl p-6">
    <div class="bg-slate-900 border border-emerald-500/30 rounded-[4rem] p-12 max-w-lg w-full relative shadow-[0_0_150px_rgba(16,185,129,0.2)] text-center italic">
        <button onclick="closeImpactModal()" class="absolute top-10 right-10 text-gray-500 hover:text-white"><i data-lucide="x"></i></button>
        <h2 class="font-futuristic text-3xl font-black text-white uppercase mb-10 tracking-tighter">Neural <span class="text-emerald-500">Impact Logic</span></h2>
        
        <div class="space-y-8 mb-12">
            <select id="calc-cat" class="w-full bg-black/50 border border-white/10 rounded-2xl px-6 py-5 text-white font-black uppercase text-xs outline-none focus:border-emerald-500 transition-all">
                <option value="45">Cyber Tech Node (45kg CO2)</option>
                <option value="12">Elite Apparel Node (12kg CO2)</option>
                <option value="28">Footwear Architecture (28kg CO2)</option>
                <option value="22">Timepiece Component (22kg CO2)</option>
            </select>
            <input type="number" id="calc-qty" value="1" min="1" class="w-full bg-black/50 border border-white/10 rounded-2xl px-6 py-5 text-white font-black uppercase text-center text-2xl outline-none focus:border-emerald-500">
            <p class="text-[9px] text-gray-600 font-black uppercase tracking-widest -mt-4">Enter Node Quantity</p>
        </div>

        <div id="calc-res" class="hidden bg-emerald-500/10 border border-emerald-500/20 p-10 rounded-[2.5rem] mb-10 animate-in zoom-in-95">
            <p class="text-[10px] text-emerald-500 font-black uppercase tracking-[0.5em] mb-4">Carbon Offset Confirmed</p>
            <h3 class="text-7xl font-black text-white italic tracking-tighter leading-none"><span id="co2-val">0</span> <span class="text-lg opacity-40 uppercase font-black">KG</span></h3>
        </div>

        <button onclick="runImpactLogic()" class="w-full py-6 bg-emerald-500 text-black font-black uppercase italic text-xs rounded-2xl shadow-2xl hover:bg-emerald-400 transition-all">Run Impact Protocol</button>
    </div>
</div>

<script>
function openImpactCalculator() { document.getElementById('impactModal').classList.replace('hidden', 'flex'); }
function closeImpactModal() { document.getElementById('impactModal').classList.replace('flex', 'hidden'); }
function runImpactLogic() {
    const res = document.getElementById('calc-cat').value * document.getElementById('calc-qty').value;
    const box = document.getElementById('calc-res');
    const val = document.getElementById('co2-val');
    box.classList.remove('hidden');
    let curr = 0;
    const interval = setInterval(() => {
        if(curr >= res) { val.innerText = res; clearInterval(interval); }
        else { curr += Math.ceil(res/20); val.innerText = curr; }
    }, 30);
}
</script>

<?php include 'includes/footer.php'; ?>