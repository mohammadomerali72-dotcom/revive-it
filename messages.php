<?php 
if (session_status() === PHP_SESSION_NONE) { session_start(); } 
require_once 'includes/db_connect.php'; 
if(!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }
$u_id = $_SESSION['user_id'];
$receiver_id = isset($_GET['receiver_id']) ? (int)$_GET['receiver_id'] : 0;

if($receiver_id > 0) { $pdo->prepare("UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND sender_id = ?")->execute([$u_id, $receiver_id]); }

$contacts = $pdo->prepare("SELECT DISTINCT u.* FROM users u LEFT JOIN messages m ON (u.id = m.sender_id OR u.id = m.receiver_id) WHERE (m.sender_id = ? OR m.receiver_id = ? OR u.user_type = 'Seller') AND u.id != ? GROUP BY u.id");
$contacts->execute([$u_id, $u_id, $u_id]); $contacts = $contacts->fetchAll();

$messages = []; $active_contact = null;
if($receiver_id > 0) {
    $msg_stmt = $pdo->prepare("SELECT m.*, (SELECT GROUP_CONCAT(emoji) FROM message_reactions WHERE message_id = m.id) as reacts FROM messages m WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at ASC");
    $msg_stmt->execute([$u_id, $receiver_id, $receiver_id, $u_id]); $messages = $msg_stmt->fetchAll();
    $active_contact = $pdo->query("SELECT * FROM users WHERE id = $receiver_id")->fetch();
}
include 'includes/header.php'; include 'includes/navbar.php'; 
?>

<div class="max-w-7xl mx-auto h-[85vh] flex flex-col md:flex-row gap-4 py-4 px-4 relative z-10 italic">
    <!-- SIDEBAR -->
    <div class="<?php echo $receiver_id > 0 ? 'hidden md:flex' : 'flex'; ?> w-full md:w-1/3 bg-slate-900/40 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] flex-col overflow-hidden">
        <div class="p-8 border-b border-white/5"><h2 class="text-emerald-500 font-black uppercase text-xl">Neural <span class="text-white">Inbox</span></h2></div>
        <div class="flex-1 overflow-y-auto p-4 space-y-2 no-scrollbar">
            <?php foreach($contacts as $c): ?>
                <a href="messages.php?receiver_id=<?php echo $c['id']; ?>" class="flex items-center gap-4 p-4 rounded-3xl border <?php echo $receiver_id == $c['id'] ? 'bg-emerald-500/20 border-emerald-500/30' : 'border-transparent hover:bg-white/5'; ?>">
                    <img src="uploads/<?php echo $c['profile_img'] ?? 'default_user.png'; ?>" class="w-12 h-12 rounded-full object-cover">
                    <div class="overflow-hidden"><h4 class="text-xs font-black text-white truncate"><?php echo $c['full_name']; ?></h4><p class="text-[8px] text-gray-500 uppercase"><?php echo $c['user_type']; ?> Node</p></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- MAIN CHAT -->
    <div class="<?php echo $receiver_id == 0 ? 'hidden md:flex' : 'flex'; ?> flex-1 bg-slate-900/40 backdrop-blur-3xl border border-white/10 rounded-[2.5rem] flex flex-col relative overflow-hidden shadow-2xl">
        <?php if($receiver_id > 0): ?>
            <!-- Header -->
            <div class="p-6 border-b border-white/5 flex justify-between items-center bg-white/5">
                <div class="flex items-center gap-4">
                    <a href="messages.php" class="md:hidden text-white"><i data-lucide="chevron-left"></i></a>
                    <h3 class="text-white font-black uppercase text-sm"><?php echo $active_contact['full_name']; ?></h3>
                </div>
                <div class="flex gap-4">
                    <button onclick="manageCall('start', 'audio')" class="p-3 bg-white/5 rounded-2xl text-emerald-500 hover:scale-110 transition-all"><i data-lucide="phone"></i></button>
                    <button onclick="manageCall('start', 'video')" class="p-3 bg-white/5 rounded-2xl text-blue-400 hover:scale-110 transition-all"><i data-lucide="video"></i></button>
                </div>
            </div>

            <!-- Messages Area -->
            <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-10 no-scrollbar flex flex-col font-bold">
                <?php foreach($messages as $m): ?>
                    <?php $is_me = ($m['sender_id'] == $u_id); ?>
                    <div class="flex <?php echo $is_me ? 'ml-auto flex-row-reverse' : ''; ?> max-w-[85%] gap-4 group relative">
                        <div class="p-4 rounded-[2rem] relative <?php echo $is_me ? 'bg-emerald-600 text-white rounded-tr-none' : 'bg-white/5 border border-white/10 text-gray-300 rounded-tl-none'; ?>">
                            <?php if($m['message_text']): ?><p class="text-xs"><?php echo htmlspecialchars($m['message_text']); ?></p><?php endif; ?>
                            <?php if($m['message_type'] == 'image'): ?>
                                <img src="uploads/messages/<?php echo $m['file_path']; ?>" class="mt-2 rounded-2xl max-w-xs block border border-white/10">
                            <?php endif; ?>
                            <?php if($m['message_type'] == 'audio'): ?>
                                <audio controls class="mt-2 h-8 w-44 brightness-150"><source src="uploads/messages/<?php echo $m['file_path']; ?>"></audio>
                            <?php endif; ?>
                            <?php if($m['message_type'] == 'call'): ?>
                                <div class="flex items-center gap-2 text-[8px] uppercase text-emerald-400"><i data-lucide="info" class="w-3 h-3"></i> <?php echo $m['message_text']; ?></div>
                            <?php endif; ?>

                            <!-- Reactions -->
                            <?php if($m['reacts']): ?>
                            <div class="absolute -bottom-3 <?php echo $is_me ? 'left-2' : 'right-2'; ?> flex gap-1 bg-slate-800 rounded-full px-2 py-0.5 border border-white/10 shadow-lg">
                                <?php foreach(explode(',', $m['reacts']) as $r) echo "<span class='text-[10px]'>$r</span>"; ?>
                            </div>
                            <?php endif; ?>
                        </div>

                        <!-- Hover Emoji Menu -->
                        <div class="hidden group-hover:flex absolute -top-8 <?php echo $is_me ? 'right-0' : 'left-0'; ?> bg-slate-800 rounded-full px-4 py-1 border border-white/10 gap-3 z-50 animate-in zoom-in duration-200">
                            <button onclick="doReact(<?php echo $m['id']; ?>, '❤️')">❤️</button>
                            <button onclick="doReact(<?php echo $m['id']; ?>, '🔥')">🔥</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Voice Panel -->
            <div id="v-ui" class="hidden mx-6 mb-4 bg-black/60 p-5 rounded-[2rem] border border-red-500/30 flex justify-between items-center animate-pulse">
                <div class="flex items-center gap-3 text-red-500 font-black text-xs"><i data-lucide="mic"></i> <span id="v-time">00:00</span></div>
                <div class="flex gap-4">
                    <button onclick="stopV(false)" class="text-gray-500 hover:text-white"><i data-lucide="trash-2"></i></button>
                    <button onclick="stopV(true)" class="bg-emerald-500 text-black px-5 py-1.5 rounded-full text-[10px] font-black uppercase">Send</button>
                </div>
            </div>

            <!-- Input Hub -->
            <div class="p-6 bg-white/5 border-t border-white/10 relative">
                <div id="e-grid" class="hidden absolute bottom-24 left-10 p-4 bg-slate-900 border border-white/10 rounded-[2rem] grid grid-cols-5 gap-3 z-50 shadow-2xl">
                    <button onclick="addE('😊')">😊</button><button onclick="addE('😂')">😂</button><button onclick="addE('🔥')">🔥</button><button onclick="addE('❤️')">❤️</button><button onclick="addE('👍')">👍</button>
                </div>

                <form id="msgForm" action="process_msg.php" method="POST" enctype="multipart/form-data" class="flex items-center gap-4 bg-black/40 p-2 rounded-[2rem] border border-white/10">
                    <input type="hidden" name="receiver_id" value="<?php echo $receiver_id; ?>">
                    <button type="button" onclick="document.getElementById('e-grid').classList.toggle('hidden')" class="p-3 text-gray-500 hover:text-yellow-400 transition-all"><i data-lucide="smile"></i></button>
                    <label class="p-3 text-gray-500 cursor-pointer hover:text-white"><i data-lucide="paperclip"></i><input type="file" name="attachment" class="hidden"></label>
                    <input type="text" id="m-inp" name="message_text" placeholder="Type neural message..." class="flex-1 bg-transparent outline-none text-xs text-white font-bold">
                    <button type="button" onclick="startV()" class="p-3 text-blue-400 hover:scale-125 transition-all"><i data-lucide="mic"></i></button>
                    <button type="submit" class="p-4 bg-emerald-500 text-black rounded-full shadow-[0_0_20px_#10b981]"><i data-lucide="send"></i></button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- CALL OVERLAY -->
<div id="call-ui" class="fixed inset-0 z-[999] hidden items-center justify-center bg-black/95 backdrop-blur-3xl italic">
    <div class="text-center animate-in zoom-in duration-300">
        <div class="w-32 h-32 rounded-full border-4 border-emerald-500 mx-auto mb-8 shadow-[0_0_60px_#10b981] animate-pulse overflow-hidden">
            <img src="uploads/<?php echo $active_contact['profile_img'] ?? 'default_user.png'; ?>" class="w-full h-full object-cover">
        </div>
        <h2 id="call-stat" class="text-white text-3xl font-black uppercase mb-2">Incoming...</h2>
        <p id="call-n" class="text-emerald-500 uppercase tracking-widest text-[10px] font-black">NODE</p>
        <div class="mt-16 flex gap-12 justify-center">
            <button onclick="manageCall('update', 'declined')" class="p-8 bg-red-600 rounded-full text-white"><i data-lucide="phone-off"></i></button>
            <button id="call-acc" onclick="manageCall('update', 'accepted')" class="hidden p-8 bg-emerald-600 rounded-full text-white"><i data-lucide="phone"></i></button>
        </div>
    </div>
</div>

<script>
let curCallId = null; let rec; let chks = [];

// POLLING
setInterval(() => {
    fetch('process_call.php', { method: 'POST', headers: {'Content-Type': 'application/x-www-form-urlencoded'}, body: 'action=check' })
    .then(res => res.json()).then(data => {
        if(data.incoming && !curCallId) {
            curCallId = data.incoming.id;
            document.getElementById('call-ui').classList.replace('hidden', 'flex');
            document.getElementById('call-n').innerText = data.incoming.full_name;
            document.getElementById('call-acc').classList.remove('hidden');
            lucide.createIcons();
        }
        if(data.outgoing && data.outgoing.status == 'accepted') document.getElementById('call-stat').innerText = "CONNECTED";
        if(data.outgoing && data.outgoing.status == 'declined') location.reload();
    });
}, 3000);

function manageCall(act, val) {
    let fd = new FormData(); fd.append('action', act);
    if(act == 'start') { fd.append('r_id', '<?php echo $receiver_id; ?>'); fd.append('type', val); }
    else { fd.append('status', val); fd.append('call_id', curCallId); }

    fetch('process_call.php', { method: 'POST', body: fd }).then(res => res.json()).then(d => {
        if(act == 'start') { curCallId = d.id; document.getElementById('call-ui').classList.replace('hidden', 'flex'); document.getElementById('call-stat').innerText = "RINGING..."; }
        else { if(val == 'accepted') document.getElementById('call-stat').innerText = "CONNECTED"; else location.reload(); }
    });
}

async function startV() {
    const s = await navigator.mediaDevices.getUserMedia({ audio: true });
    rec = new MediaRecorder(s); rec.start();
    document.getElementById('v-ui').classList.remove('hidden');
    rec.ondataavailable = e => chks.push(e.data);
}
function stopV(send) {
    rec.onstop = () => {
        if(send) {
            let fd = new FormData(document.getElementById('msgForm'));
            fd.append('voice_note', new File([new Blob(chks)], "v.webm"));
            fetch('process_msg.php', { method: 'POST', body: fd }).then(() => location.reload());
        } else { chks = []; document.getElementById('v-ui').classList.add('hidden'); }
    };
    rec.stop();
}

function addE(e) { document.getElementById('m-inp').value += e; document.getElementById('e-grid').classList.add('hidden'); }
function doReact(mid, emo) {
    let fd = new FormData(); fd.append('message_id', mid); fd.append('emoji', emo);
    fetch('process_reaction.php', { method: 'POST', body: fd }).then(() => location.reload());
}
const box = document.getElementById('chat-box'); if(box) box.scrollTop = box.scrollHeight;
</script>
<?php include 'includes/footer.php'; ?>