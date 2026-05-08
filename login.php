<?php 
// 1. Sabse pehle Session aur DB shuru karein (Koi HTML yahan nahi honi chahiye)
session_start(); 
require_once 'includes/db_connect.php';

$error = "";

// 2. Login Logic handling (POST request)
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['full_name'];
        
        // REDIRECT (Ye ab kaam karega kyunki HTML abhi niche hai)
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Neural ID or Access Key mismatch.";
    }
}

// 3. AB HTML INCLUDES SHURU KAREIN
include 'includes/header.php';
include 'includes/navbar.php';
?>

<!-- Yahan se aapka UI shuru hota hai -->
<div class="min-h-[85vh] flex items-center justify-center p-6 relative overflow-hidden">
    <!-- ... aapka purana login UI code ... -->
    
    <div class="bg-white dark:bg-[#020617]/40 backdrop-blur-3xl border border-slate-200 dark:border-white/10 p-10 md:p-14 rounded-[3.5rem] max-w-lg w-full shadow-2xl relative text-center">
        
        <div class="mb-10 group">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-500/10 rounded-[2rem] border border-emerald-500/20 mb-6 transition-all duration-500 group-hover:rotate-[360deg]">
                <i data-lucide="shield-check" class="text-emerald-500 w-10 h-10"></i>
            </div>
            <h2 class="font-futuristic text-3xl font-black text-emerald-500 uppercase tracking-tighter mb-2 italic">Verify Identity</h2>
        </div>

        <?php if($error): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-500 text-xs font-bold animate-bounce italic flex items-center justify-center gap-2">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <input type="email" name="email" placeholder="Neural ID (Email)" required class="search-input w-full !py-4">
            <input type="password" name="password" placeholder="Access Key" required class="search-input w-full !py-4">
            
            <!-- Save Credentials & Lost Key Section -->
            <div class="flex items-center justify-between px-2 py-2">
                <label class="flex items-center gap-3 cursor-pointer group">
                    <input type="checkbox" class="h-4 w-4 rounded border-emerald-500/30 bg-white/5 text-emerald-500">
                    <span class="text-[9px] font-black uppercase tracking-widest text-gray-500 group-hover:text-emerald-500 transition-colors italic">Save Credentials</span>
                </label>
                <a href="reset-password.php" class="text-[9px] font-black uppercase tracking-widest text-emerald-500 border-b border-emerald-500/30 pb-1">Lost Key?</a>
            </div>

            <button type="submit" class="join-btn w-full py-5 text-lg font-black tracking-widest uppercase italic">Authorize Entry</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>