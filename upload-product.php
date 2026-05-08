<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php';
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();

include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<style>
    /* --- THEME RESPONSIVE BACKGROUND --- */
    body {
        background-color: var(--bg-main) !important;
        background-image: 
            radial-gradient(circle at top left, var(--accent-glow) 0%, transparent 40%),
            radial-gradient(circle at bottom right, rgba(0, 229, 255, 0.05) 0%, transparent 40%) !important;
        color: var(--text-primary);
        transition: all 0.5s ease;
    }

    /* Grid Overlay (Responsive) */
    body::before {
        content: "";
        position: fixed;
        inset: 0;
        background-image: 
            linear-gradient(var(--glass-border) 1px, transparent 1px),
            linear-gradient(90deg, var(--glass-border) 1px, transparent 1px);
        background-size: 40px 40px;
        z-index: -2;
        mask-image: radial-gradient(circle at center, black 30%, transparent 100%);
        opacity: 0.5;
    }

    /* Input & Select Protocol (Theme Responsive) */
    input, select, textarea {
        width: 100%;
        background: var(--card-bg) !important;
        border: 1px solid var(--glass-border) !important;
        color: var(--text-primary) !important;
        border-radius: 20px !important;
        padding: 1.2rem 1.5rem !important;
        font-weight: 700;
        outline: none !important;
        backdrop-filter: blur(10px);
        transition: 0.3s ease;
    }

    input:focus, select:focus, textarea:focus {
        border-color: var(--accent) !important;
        box-shadow: 0 0 20px var(--accent-glow);
    }

    /* Dropdown Options Visibility */
    select option {
        background-color: var(--bg-deep) !important;
        color: var(--text-primary) !important;
    }

    /* Laser Scanning Effect */
    .laser-scan {
        position: absolute;
        width: 100%;
        height: 3px;
        background: var(--accent);
        box-shadow: 0 0 25px var(--accent);
        z-index: 10;
        animation: scanLine 2.5s linear infinite;
    }
    @keyframes scanLine { 0% { top: 0%; } 100% { top: 100%; } }

    .image-node-box {
        background: #000; /* Hardware always looks better on black */
        border: 1px solid var(--glass-border);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        position: relative;
    }

    /* Counter Ring Styling */
    .score-ring {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 2px solid var(--accent-glow);
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: inset 0 0 20px var(--accent-glow);
    }
</style>

<main class="max-w-7xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">

    <!-- HEADER SECTION -->
    <div class="mb-16 animate-in fade-in slide-in-from-top-4 duration-700">
        <h1 class="text-5xl md:text-8xl font-black uppercase tracking-tighter text-slate-900 dark:text-white leading-none">
            NODE <span class="text-emerald-500">PROBE</span>
        </h1>
        <p class="mt-4 text-[10px] uppercase tracking-[0.5em] text-slate-500 dark:text-gray-500 font-black">
            Neural Hardware Deployment // Mainframe v4.2
        </p>
    </div>

    <!-- MAIN TERMINAL FORM -->
    <form action="process_upload.php" method="POST" enctype="multipart/form-data">
        
        <!-- STEP 1: INITIALIZE SCAN -->
        <div id="upload-box" class="bg-white/50 dark:bg-slate-900/40 backdrop-blur-3xl border border-slate-200 dark:border-white/5 rounded-[4rem] p-24 text-center cursor-pointer hover:border-emerald-500/30 transition-all group shadow-2xl">
            <input type="file" name="product_image" id="ai-file" class="hidden" accept="image/*" onchange="runNeuralAnalysis(this)" required>
            <label for="ai-file" class="cursor-pointer block">
                <div class="w-32 h-32 mx-auto rounded-[2.5rem] bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center mb-10 group-hover:scale-110 transition-transform duration-700">
                    <i data-lucide="aperture" class="w-16 h-16 text-emerald-500"></i>
                </div>
                <h2 class="text-3xl font-black text-slate-800 dark:text-white uppercase mb-4 tracking-widest">Initialize Probe</h2>
                <p class="text-slate-500 dark:text-gray-400 uppercase tracking-[0.4em] text-[10px]">Drop Product DNA (High-Res Image)</p>
            </label>
        </div>

        <!-- STEP 2: SCANNING VIEW -->
        <div id="scanning-view" class="hidden text-center py-20">
            <div class="relative inline-block rounded-[3.5rem] overflow-hidden border border-emerald-500/30 shadow-2xl bg-black">
                <div class="laser-scan"></div>
                <img id="preview-img-scan" class="max-h-[500px] opacity-60 grayscale brightness-125">
            </div>
            <p class="mt-12 text-emerald-500 uppercase text-sm tracking-[1em] animate-pulse font-black">Analyzing Neural Architecture...</p>
        </div>

        <!-- STEP 3: DEPLOYMENT HUB -->
        <div id="deployment-area" class="hidden mt-12 grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Hidden Data -->
            <input type="hidden" name="ai_score" id="hidden-score">
            <input type="hidden" name="brand" id="hidden-brand">
            <input type="hidden" name="original_price" id="hidden-orig-price">

            <!-- LEFT: VISUAL FEED -->
            <div class="lg:col-span-5">
                <div class="bg-white/80 dark:bg-slate-900/60 border border-slate-200 dark:border-white/10 rounded-[4rem] p-10 shadow-2xl">
                    <div class="image-node-box aspect-square rounded-[2.5rem] p-4">
                        <img id="final-preview-node" class="max-w-full max-h-full object-contain">
                    </div>
                    <div class="mt-10 flex items-center justify-between font-black uppercase">
                        <div>
                            <p class="text-slate-500 text-[10px] tracking-widest mb-4">Neural Status</p>
                            <div class="score-ring">
                                <h4 id="score-display-text" class="text-6xl font-black text-emerald-500 tracking-tighter">0.0</h4>
                            </div>
                        </div>
                        <div class="text-right">
                            <i data-lucide="shield-check" class="w-16 h-16 text-emerald-500 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIGHT: CONFIGURATION -->
            <div class="lg:col-span-7 bg-white/80 dark:bg-slate-900/50 border border-slate-200 dark:border-white/5 rounded-[4rem] p-12 space-y-10">
                <div>
                    <label class="text-[10px] uppercase tracking-[0.4em] text-slate-500 dark:text-gray-500 ml-4 block mb-4">Node Identity</label>
                    <input type="text" name="title" id="res-title" required>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    <div>
                        <label class="text-[10px] uppercase tracking-[0.4em] text-slate-500 dark:text-gray-500 ml-4 block mb-4">Target Category</label>
                        <select name="category_id" id="res-category" required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>"><?php echo strtoupper($cat['name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase tracking-[0.4em] text-slate-500 dark:text-gray-500 ml-4 block mb-4">Market Price ($)</label>
                        <input type="number" step="0.01" name="price" id="res-price" required>
                    </div>
                </div>

                <div>
                    <label class="text-[10px] uppercase tracking-[0.4em] text-slate-500 dark:text-gray-500 ml-4 block mb-4">Neural Description</label>
                    <textarea name="description" id="res-desc" rows="5"></textarea>
                </div>

                <button type="submit" name="deploy" class="join-btn w-full py-8 text-2xl font-black uppercase tracking-[0.5em] shadow-2xl hover:scale-[1.02] transition-all">
                    DEPLOY NODE
                </button>
            </div>
        </div>
    </form>
</main>

<script>
// IDs matching your functional JS logic
function runNeuralAnalysis(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        document.getElementById('upload-box').classList.add('hidden');
        document.getElementById('scanning-view').classList.remove('hidden');

        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img-scan').src = e.target.result;
            document.getElementById('final-preview-node').src = e.target.result;
        };
        reader.readAsDataURL(file);

        // Simulated AI Logic
        const fName = file.name.toLowerCase();
        let cat = "2", brand = "GENERIC", baseP = 250;
        if (fName.match(/(phone|iphone|mobile|pixel|galaxy|laptop|mac)/)) { cat="1"; brand="TECH"; baseP=800; }
        else if (fName.match(/(shoe|kick|sneaker|nike|adidas)/)) { cat="3"; brand="FOOTWEAR"; baseP=180; }
        else if (fName.match(/(watch|rolex|casio)/)) { cat="4"; brand="TIMEPIECE"; baseP=1500; }

        const score = (Math.random() * (9.8 - 7.5) + 7.5).toFixed(1);
        const resale = (baseP * (score / 10) * 0.85).toFixed(2);

        document.getElementById('res-title').value = file.name.split('.')[0].toUpperCase().replace(/[_-]/g, ' ');
        document.getElementById('res-category').value = cat;
        document.getElementById('res-price').value = resale;
        document.getElementById('res-desc').value = `Neural verification complete. Hardware Integrity: ${score}/10. Optimized for eco-market.`;
        document.getElementById('hidden-score').value = score;
        document.getElementById('hidden-brand').value = brand;
        document.getElementById('hidden-orig-price').value = baseP;

        setTimeout(() => {
            document.getElementById('scanning-view').classList.add('hidden');
            const deployArea = document.getElementById('deployment-area');
            deployArea.classList.remove('hidden');
            deployArea.classList.add('grid');
            
            // Animation for rating
            animateNeuralScore("score-display-text", 0, score, 2000);
            if (window.lucide) lucide.createIcons();
        }, 4000);
    }
}

function animateNeuralScore(id, start, end, duration) {
    const obj = document.getElementById(id);
    if (!obj) return;
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const val = (progress * (end - start) + parseFloat(start));
        obj.innerHTML = val.toFixed(1);
        if (progress < 1) window.requestAnimationFrame(step);
    };
    window.requestAnimationFrame(step);
}
</script>

<?php include 'includes/footer.php'; ?>