<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
include 'includes/header.php'; 
include 'includes/navbar.php'; 
?>

<main class="max-w-7xl mx-auto py-20 px-6 relative z-10 italic">
    
    <!-- Hero Header -->
    <div class="text-center mb-24 animate-in fade-in zoom-in duration-700">
        <div class="inline-flex items-center gap-2 px-4 py-1 border border-emerald-500/20 bg-emerald-500/5 rounded-full mb-6">
            <i data-lucide="shield-check" class="w-3 h-3 text-emerald-500"></i>
            <span class="text-[9px] font-black text-emerald-500 uppercase tracking-[0.3em]">Operational Directive v4.0</span>
        </div>
        <h1 class="font-futuristic text-6xl md:text-8xl font-black text-white uppercase tracking-tighter leading-none mb-6">
            APP <span class="text-emerald-500">PROTOCOL</span>
        </h1>
        <p class="text-gray-500 max-w-2xl mx-auto uppercase text-xs tracking-[0.2em] font-bold leading-relaxed">
            The fundamental logic governing the Revive-It neural ecosystem. Transparency, Authenticity, and Ethical Re-commerce.
        </p>
    </div>

    <!-- Protocol Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
        
        <!-- 1. AI Analysis -->
        <div class="bg-white/5 border border-white/10 p-10 rounded-[3rem] hover:border-emerald-500/30 transition-all group">
            <div class="w-14 h-14 bg-emerald-500/10 rounded-2xl flex items-center justify-center mb-8 border border-emerald-500/20 group-hover:scale-110 transition-transform">
                <i data-lucide="cpu" class="text-emerald-500 w-8 h-8"></i>
            </div>
            <h3 class="text-white font-black uppercase text-xl mb-4 tracking-tight italic">01. Neural Verification</h3>
            <p class="text-gray-400 text-xs leading-loose uppercase tracking-widest font-medium">
                Every node (product) must pass through our high-precision AI scanning protocol. If the neural score falls below 7.0, the node is automatically de-listed to maintain hardware integrity across the mainframe.
            </p>
        </div>

        <!-- 2. Secure Acquisition -->
        <div class="bg-white/5 border border-white/10 p-10 rounded-[3rem] hover:border-blue-500/30 transition-all group">
            <div class="w-14 h-14 bg-blue-500/10 rounded-2xl flex items-center justify-center mb-8 border border-blue-500/20 group-hover:scale-110 transition-transform">
                <i data-lucide="lock" class="text-blue-500 w-8 h-8"></i>
            </div>
            <h3 class="text-white font-black uppercase text-xl mb-4 tracking-tight italic">02. Escrow Protection</h3>
            <p class="text-gray-400 text-xs leading-loose uppercase tracking-widest font-medium">
                Payments are held in a secure neural vault. Funds are only released to the merchant once the buyer confirms successful synchronization and physical receipt of the acquisition node.
            </p>
        </div>

        <!-- 3. Ethical Re-commerce -->
        <div class="bg-white/5 border border-white/10 p-10 rounded-[3rem] hover:border-pink-500/30 transition-all group">
            <div class="w-14 h-14 bg-pink-500/10 rounded-2xl flex items-center justify-center mb-8 border border-pink-500/20 group-hover:scale-110 transition-transform">
                <i data-lucide="leaf" class="text-pink-500 w-8 h-8"></i>
            </div>
            <h3 class="text-white font-black uppercase text-xl mb-4 tracking-tight italic">03. Circular Ethics</h3>
            <p class="text-gray-400 text-xs leading-loose uppercase tracking-widest font-medium">
                Our mission is to extend hardware life-cycles. For every successful transaction, we calculate and log carbon offset data, rewarding users who prioritize sustainable consumption over new-node manufacturing.
            </p>
        </div>

        <!-- 4. Communication Protocol -->
        <div class="bg-white/5 border border-white/10 p-10 rounded-[3rem] hover:border-amber-500/30 transition-all group">
            <div class="w-14 h-14 bg-amber-500/10 rounded-2xl flex items-center justify-center mb-8 border border-amber-500/20 group-hover:scale-110 transition-transform">
                <i data-lucide="message-square" class="text-amber-500 w-8 h-8"></i>
            </div>
            <h3 class="text-white font-black uppercase text-xl mb-4 tracking-tight italic">04. Encrypted Connect</h3>
            <p class="text-gray-400 text-xs leading-loose uppercase tracking-widest font-medium">
                Direct peer-to-peer neural communication is fully encrypted. Merchants and Explorers can utilize voice notes and video feeds to verify hardware condition in real-time before finalizing price points.
            </p>
        </div>

    </div>

    <!-- Bottom CTA -->
    <div class="bg-emerald-500 text-black p-12 rounded-[4rem] text-center shadow-[0_0_80px_rgba(16,185,129,0.2)]">
        <h2 class="font-futuristic text-4xl font-black uppercase italic mb-4">Accept the Logic?</h2>
        <p class="font-black uppercase tracking-widest text-[10px] mb-10 opacity-70">By utilizing this mainframe, you agree to abide by the above-stated neural directives.</p>
        <div class="flex justify-center gap-6">
            <a href="index.php" class="bg-black text-white px-10 py-4 rounded-2xl font-black uppercase italic text-xs hover:scale-105 transition-transform">I Accept</a>
            <button onclick="history.back()" class="bg-transparent border-2 border-black px-10 py-4 rounded-2xl font-black uppercase italic text-xs">Decline Access</button>
        </div>
    </div>

</main>

<style>
    /* Laser Scan Animation for Protocol Page */
    .protocol-card:hover {
        background: radial-gradient(circle at center, rgba(16, 185, 129, 0.05), transparent);
    }
</style>

<?php include 'includes/footer.php'; ?>