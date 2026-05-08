<?php
session_start();
require_once 'includes/db_connect.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])){
    $m_id = $_POST['message_id'];
    $u_id = $_SESSION['user_id'];
    $emoji = $_POST['emoji'];

    $stmt = $pdo->prepare("SELECT id FROM message_reactions WHERE message_id = ? AND user_id = ?");
    $stmt->execute([$m_id, $u_id]);
    
    if($stmt->fetch()){
        $pdo->prepare("DELETE FROM message_reactions WHERE message_id = ? AND user_id = ?")->execute([$m_id, $u_id]);
    } else {
        $pdo->prepare("INSERT INTO message_reactions (message_id, user_id, emoji) VALUES (?, ?, ?)")->execute([$m_id, $u_id, $emoji]);
    }
    echo json_encode(['status' => 'ok']);
}