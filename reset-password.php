<?php 
session_start(); 
require_once 'includes/db_connect.php'; 
include 'includes/header.php';
include 'includes/navbar.php';

// STEP LOGIC (For UI Simulation)
$step = isset($_GET['step']) ? $_GET['step'] : 1;
$msg = "";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($step == 1){
        // Step 1: Verify Email
        $email = $_POST['email'];
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->fetch()){
            header("Location: reset-password.php?step=2&email=" . urlencode($email));
            exit();
        } else {
            $msg = "Neural ID not found in database.";
        }
    } elseif($step == 2) {
        // Step 2: In reality, here you verify OTP. For now, we move to final step.
        header("Location: reset-password.php?step=3&email=" . urlencode($_GET['email']));
        exit();
    } elseif($step == 3) {
        // Step 3: Update Password
        $new_pass = password_hash($_POST['password'], PASSWORD_BCRYPT);
        $email = $_GET['email'];
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        if($stmt->execute([$new_pass, $email])){
            header("Location: login.php?msg=key_updated");
            exit();
        }
    }
}
?>

<div class="min-h-[85vh] flex items-center justify-center p-6 relative overflow-hidden">
    <!-- Background Aura -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-emerald-500/5 rounded-full blur-[120px] -z-10 animate-pulse"></div>

    <div class="bg-white dark:bg-[#020617]/50 backdrop-blur-3xl border border-slate-200 dark:border-white/10 p-10 md:p-14 rounded-[3.5rem] max-w-lg w-full shadow-2xl relative text-center">
        
        <!-- HEADER SECTION -->
        <div class="mb-12">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-emerald-500/10 rounded-[2rem] border border-emerald-500/20 mb-6 animate-spin-slow">
                <i data-lucide="refresh-cw" class="text-emerald-500 w-10 h-10"></i>
            </div>
            <h2 class="font-futuristic text-3xl font-black text-emerald-500 uppercase tracking-tighter mb-2 italic">
                Key <span class="text-slate-900 dark:text-white">Recovery</span>
            </h2>
            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.4em]">Protocol: Re-initialize Access</p>
        </div>

        <?php if($msg): ?>
            <div class="mb-6 p-4 bg-red-500/10 border border-red-500/20 rounded-2xl text-red-500 text-xs font-bold animate-bounce italic">
                <i data-lucide="alert-circle" class="inline-block w-4 h-4 mr-2"></i> <?php echo $msg; ?>
            </div>
        <?php endif; ?>

        <!-- STEP 1: ENTER EMAIL -->
        <?php if($step == 1): ?>
            <form action="" method="POST" class="space-y-8 animate-in fade-in duration-700">
                <div class="relative group">
                    <i data-lucide="mail" class="absolute left-4 top-4 w-5 h-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                    <input type="email" name="email" placeholder="Enter Neural ID (Email)" required 
                           class="search-input pl-12 w-full">
                </div>
                <button type="submit" class="join-btn w-full py-5 text-lg font-black tracking-widest uppercase italic">
                    Request Protocol <i data-lucide="send" class="inline-block ml-2 w-5 h-5"></i>
                </button>
            </form>

        <!-- STEP 2: VERIFICATION SIMULATION -->
        <?php elseif($step == 2): ?>
            <form action="" method="POST" class="space-y-8 animate-in slide-in-from-right-5 duration-700">
                <p class="text-gray-500 text-xs font-medium italic mb-4">Neural verification code sent to: <br> <span class="text-emerald-500 font-bold"><?php echo $_GET['email']; ?></span></p>
                <div class="grid grid-cols-4 gap-4">
                    <input type="text" maxlength="1" class="search-input text-center text-2xl font-black !px-0 h-16 border-emerald-500/30" required>
                    <input type="text" maxlength="1" class="search-input text-center text-2xl font-black !px-0 h-16 border-emerald-500/30" required>
                    <input type="text" maxlength="1" class="search-input text-center text-2xl font-black !px-0 h-16 border-emerald-500/30" required>
                    <input type="text" maxlength="1" class="search-input text-center text-2xl font-black !px-0 h-16 border-emerald-500/30" required>
                </div>
                <button type="submit" class="join-btn w-full py-5 text-lg font-black tracking-widest uppercase italic">
                    Verify Node <i data-lucide="shield-check" class="inline-block ml-2 w-5 h-5"></i>
                </button>
            </form>

        <!-- STEP 3: NEW PASSWORD -->
        <?php elseif($step == 3): ?>
            <form action="" method="POST" class="space-y-8 animate-in zoom-in-95 duration-700">
                <div class="relative group">
                    <i data-lucide="key-round" class="absolute left-4 top-4 w-5 h-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                    <input type="password" name="password" placeholder="New Access Key" required 
                           class="search-input pl-12 w-full">
                </div>
                <div class="relative group">
                    <i data-lucide="lock" class="absolute left-4 top-4 w-5 h-5 text-gray-400 group-focus-within:text-emerald-500 transition-colors"></i>
                    <input type="password" placeholder="Confirm Access Key" required 
                           class="search-input pl-12 w-full">
                </div>
                <button type="submit" class="join-btn w-full py-5 text-lg font-black tracking-widest uppercase italic">
                    Finalize Genesis <i data-lucide="zap" class="inline-block ml-2 w-5 h-5 fill-white"></i>
                </button>
            </form>
        <?php endif; ?>

        <p class="text-center text-gray-500 mt-12 text-[10px] font-black uppercase tracking-[0.3em]">
            Abort Protocol? <a href="login.php" class="text-emerald-500 hover:text-emerald-400 transition-all border-b border-emerald-500/30">Return to Entry</a>
        </p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>