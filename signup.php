<?php 
session_start(); 
require_once 'includes/db_connect.php'; 
include 'includes/header.php';
include 'includes/navbar.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $name = $_POST['name']; 
    $email = $_POST['email']; 
    $pass = password_hash($_POST['password'], PASSWORD_BCRYPT); 
    $type = $_POST['user_type'];
    $interest = $_POST['interest'];
    
    // Profile Image Upload
    $profile_img = 'default_user.png';
    if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0){
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $filename = 'user_' . time() . '.' . $ext;
        if(move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $filename)){
            $profile_img = $filename;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, user_type, interest, profile_img) VALUES (?,?,?,?,?,?)");
    if($stmt->execute([$name, $email, $pass, $type, $interest, $profile_img])){ 
        header("Location: login.php?msg=success"); 
        exit(); 
    }
}
?>

<div class="max-w-6xl mx-auto py-12 px-6">
    <div class="bg-white dark:bg-[#020617]/40 backdrop-blur-3xl border border-slate-200 dark:border-white/10 p-10 md:p-14 rounded-[4rem] shadow-2xl relative">
        
        <div class="text-center mb-12">
            <h2 class="font-futuristic text-4xl font-black text-emerald-500 uppercase tracking-tighter mb-2 italic">Identity <span class="text-slate-900 dark:text-white">Genesis</span></h2>
            <p class="text-gray-500 text-[10px] font-bold uppercase tracking-[0.4em]">Initialize your neural profile</p>
        </div>

        <form action="" method="POST" enctype="multipart/form-data" class="space-y-12">
            
            <!-- 1. NEURAL AVATAR UPLOAD -->
            <div class="flex flex-col items-center justify-center">
                <div class="relative group cursor-pointer">
                    <div class="absolute -inset-2 bg-gradient-to-tr from-emerald-500 to-blue-500 rounded-full opacity-20 group-hover:opacity-100 animate-spin-slow transition duration-1000"></div>
                    <div class="relative w-32 h-32 rounded-full border-4 border-[#020617] overflow-hidden bg-slate-100 dark:bg-white/5 flex items-center justify-center">
                        <img id="avatar-preview" src="" class="w-full h-full object-cover hidden">
                        <i data-lucide="user" id="avatar-icon" class="w-12 h-12 text-gray-400"></i>
                        <label for="avatar-input" class="absolute inset-0 bg-black/60 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center cursor-pointer">
                            <i data-lucide="camera" class="w-6 h-6 text-white"></i>
                        </label>
                    </div>
                </div>
                <input type="file" name="avatar" id="avatar-input" class="hidden" accept="image/*" onchange="previewAvatar(this)">
            </div>

            <!-- 2. CORE DATA -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <input type="text" name="name" placeholder="Full Name" required class="search-input">
                <input type="email" name="email" placeholder="Neural ID (Email)" required class="search-input">
            </div>
            <input type="password" name="password" placeholder="Create Access Key" required class="search-input">

            <!-- 3. OBJECTIVE & NODE SELECTION -->
            <div class="space-y-10">
                <!-- Role Selection -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-4 ml-2 italic">Define Objective</label>
                    <input type="hidden" name="user_type" id="user_type" value="Buyer">
                    <div class="grid grid-cols-2 gap-6">
                        <div onclick="setVal('user_type', 'Buyer', this)" class="choice-card active" data-group="type">
                            <i data-lucide="shopping-bag"></i><span>Explorer</span>
                        </div>
                        <div onclick="setVal('user_type', 'Seller', this)" class="choice-card" data-group="type">
                            <i data-lucide="store"></i><span>Merchant</span>
                        </div>
                    </div>
                </div>

                <!-- Expanded Categories Selection -->
                <div>
                    <label class="block text-[10px] font-black uppercase tracking-widest text-gray-500 mb-4 ml-2 italic">Primary Neural Node</label>
                    <input type="hidden" name="interest" id="interest" value="All">
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-7 gap-4">
                        <div onclick="setVal('interest', 'Tech', this)" class="mini-card" data-group="interest"><i data-lucide="cpu"></i><p>Tech</p></div>
                        <div onclick="setVal('interest', 'Fashion', this)" class="mini-card" data-group="interest"><i data-lucide="shirt"></i><p>Fashion</p></div>
                        <div onclick="setVal('interest', 'Sneakers', this)" class="mini-card" data-group="interest"><i data-lucide="footprints"></i><p>Foot Wear</p></div>
                        <div onclick="setVal('interest', 'Watches', this)" class="mini-card" data-group="interest"><i data-lucide="watch"></i><p>Watches</p></div>
                        <div onclick="setVal('interest', 'Accessories', this)" class="mini-card" data-group="interest"><i data-lucide="glasses"></i><p>Artifacts</p></div>
                        <div onclick="setVal('interest', 'Home', this)" class="mini-card" data-group="interest"><i data-lucide="home"></i><p>Living</p></div>
                        <!-- ALL OPTION -->
                        <div onclick="setVal('interest', 'All', this)" class="mini-card active border-emerald-500 bg-emerald-500/10" data-group="interest">
                            <i data-lucide="layers" class="text-emerald-500"></i><p class="text-emerald-500">ALL</p>
                        </div>
                    </div>
                </div>
            </div>

            <button type="submit" class="join-btn w-full py-6 text-xl font-black tracking-[0.4em] italic uppercase">
                Initialize Genesis <i data-lucide="zap" class="inline-block ml-2 fill-white"></i>
            </button>
        </form>
    </div>
</div>

<style>
    .choice-card {
        padding: 1.5rem; border-radius: 1.5rem; border: 1px solid rgba(16, 185, 129, 0.1);
        text-align: center; cursor: pointer; transition: 0.4s; background: rgba(255,255,255,0.02);
    }
    .choice-card.active { border-color: #10b981; background: rgba(16, 185, 129, 0.1); transform: scale(1.05); }
    .choice-card i { width: 24px; height: 24px; margin: 0 auto 0.5rem; color: #64748b; }
    .choice-card.active i { color: #10b981; }
    .choice-card span { font-size: 10px; font-weight: 800; text-transform: uppercase; color: #64748b; }
    .choice-card.active span { color: #10b981; }

    .mini-card {
        padding: 1.2rem 0.5rem; border-radius: 1.25rem; border: 1px solid rgba(16, 185, 129, 0.1);
        text-align: center; cursor: pointer; transition: 0.3s; background: rgba(255,255,255,0.02);
    }
    .mini-card.active { border-color: #10b981; background: rgba(16, 185, 129, 0.15); }
    .mini-card i { width: 20px; height: 20px; margin: 0 auto 0.4rem; color: #64748b; }
    .mini-card p { font-size: 8px; font-weight: 900; uppercase; color: #64748b; letter-spacing: 0.1em; }
    .mini-card.active i, .mini-card.active p { color: #10b981; }
</style>

<script>
    function previewAvatar(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => {
                const img = document.getElementById('avatar-preview');
                img.src = e.target.result;
                img.classList.remove('hidden');
                document.getElementById('avatar-icon').classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    function setVal(id, val, el) {
        document.getElementById(id).value = val;
        const group = el.getAttribute('data-group');
        document.querySelectorAll(`[data-group="${group}"]`).forEach(c => c.classList.remove('active'));
        el.classList.add('active');
    }
</script>

<?php include 'includes/footer.php'; ?>