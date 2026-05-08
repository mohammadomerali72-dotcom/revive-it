<?php
session_start();
require_once 'includes/db_connect.php';
$u_id = $_SESSION['user_id'];

if (isset($_POST['action'])) {
    $action = $_POST['action'];

    if ($action == 'start') {
        $pdo->prepare("INSERT INTO calls (caller_id, receiver_id, call_type, status) VALUES (?, ?, ?, 'ringing')")
            ->execute([$u_id, $_POST['r_id'], $_POST['type']]);
        echo json_encode(['id' => $pdo->lastInsertId()]);
    } 
    elseif ($action == 'check') {
        // Check incoming
        $stmt = $pdo->prepare("SELECT c.*, u.full_name FROM calls c JOIN users u ON c.caller_id = u.id WHERE c.receiver_id = ? AND c.status = 'ringing' LIMIT 1");
        $stmt->execute([$u_id]);
        $inc = $stmt->fetch();

        // Check if outgoing was accepted
        $stmt2 = $pdo->prepare("SELECT status FROM calls WHERE caller_id = ? AND created_at > (NOW() - INTERVAL 1 MINUTE) ORDER BY id DESC LIMIT 1");
        $stmt2->execute([$u_id]);
        $out = $stmt2->fetch();

        echo json_encode(['incoming' => $inc, 'outgoing' => $out]);
    }
    elseif ($action == 'update') {
        $status = $_POST['status'];
        $call_id = $_POST['call_id'];
        $pdo->prepare("UPDATE calls SET status = ? WHERE id = ?")->execute([$status, $call_id]);
        
        // Add log to messages
        $c = $pdo->query("SELECT * FROM calls WHERE id = $call_id")->fetch();
        $msg = "Neural " . ucfirst($c['call_type']) . " Call: " . ucfirst($status);
        $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_type, message_text) VALUES (?, ?, 'call', ?)")
            ->execute([$c['caller_id'], $c['receiver_id'], $msg]);
            
        echo json_encode(['status' => 'success']);
    }
}