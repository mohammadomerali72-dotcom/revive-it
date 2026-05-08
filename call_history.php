<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$u_id = $_SESSION['user_id'];

// Fetch all calls related to user
$stmt = $pdo->prepare("SELECT c.*, u.full_name, u.profile_img 
                       FROM calls c 
                       JOIN users u ON (c.caller_id = u.id OR c.receiver_id = u.id) 
                       WHERE (c.caller_id = ? OR c.receiver_id = ?) AND u.id != ? 
                       ORDER BY c.created_at DESC");
$stmt->execute([$u_id, $u_id, $u_id]);
$calls = $stmt->fetchAll();

include 'includes/header.php'; include 'includes/navbar.php'; 
?>

<div class="max-w-5xl mx-auto py-16 px-6 min-h-screen relative z-10 italic">
    <h1 class="font-futuristic text-4xl font-black text-emerald-500 uppercase tracking-tighter mb-12">Neural <span class="text-white">Call Logs</span></h1>

    <div class="space-y-4">
        <?php if(empty($calls)): ?>
            <div class="text-center py-20 bg-white/5 rounded-[3rem] border border-dashed border-white/10">
                <p class="text-gray-500 uppercase text-xs font-black tracking-widest">No communication logs found</p>
            </div>
        <?php else: foreach($calls as $c): ?>
            <?php 
                $is_outgoing = ($c['caller_id'] == $u_id);
                $status_color = ($c['status'] == 'accepted') ? 'text-emerald-500' : 'text-red-500';
            ?>
            <div class="bg-slate-900/40 backdrop-blur-xl border border-white/5 p-6 rounded-[2rem] flex items-center justify-between hover:border-emerald-500/30 transition-all">
                <div class="flex items-center gap-6">
                    <img src="uploads/<?php echo $c['profile_img'] ?? 'default_user.png'; ?>" class="w-14 h-14 rounded-full border border-white/10 object-cover">
                    <div>
                        <h3 class="text-white font-black uppercase text-sm"><?php echo $c['full_name']; ?></h3>
                        <p class="text-[9px] font-black uppercase tracking-widest <?php echo $status_color; ?>">
                            <i data-lucide="<?php echo $is_outgoing ? 'phone-outgoing' : 'phone-incoming'; ?>" class="inline w-3 h-3 mr-1"></i>
                            <?php echo $c['call_type']; ?> Call // <?php echo $c['status']; ?>
                        </p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-[10px] text-gray-500 font-black uppercase"><?php echo date('M d, h:i A', strtotime($c['created_at'])); ?></p>
                    <a href="messages.php?receiver_id=<?php echo $is_outgoing ? $c['receiver_id'] : $c['caller_id']; ?>" class="text-[9px] text-emerald-500 underline uppercase mt-2 block">Connect Node</a>
                </div>
            </div>
        <?php endforeach; endif; ?>
    </div>
</div>

<?php include 'includes/footer.php'; ?>