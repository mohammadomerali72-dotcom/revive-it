<?php
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $sender_id = $_SESSION['user_id'];
    $receiver_id = $_POST['receiver_id'];
    $message_text = trim($_POST['message_text'] ?? '');
    $message_type = 'text';
    $file_path = null;

    $upload_dir = 'uploads/messages/';
    if (!is_dir($upload_dir)) { mkdir($upload_dir, 0777, true); }

    // 1. Handle Image
    if (isset($_FILES['attachment']) && $_FILES['attachment']['error'] == 0) {
        $file_name = "IMG_" . time() . "_" . $_FILES['attachment']['name'];
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $upload_dir . $file_name)) {
            $file_path = $file_name;
            $message_type = 'image';
        }
    } 
    // 2. Handle Voice Note
    elseif (isset($_FILES['voice_note']) && $_FILES['voice_note']['error'] == 0) {
        $file_name = "VOICE_" . time() . ".webm";
        if (move_uploaded_file($_FILES['voice_note']['tmp_name'], $upload_dir . $file_name)) {
            $file_path = $file_name;
            $message_type = 'audio';
        }
    }

    if (!empty($message_text) || !empty($file_path)) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message_type, message_text, file_path) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$sender_id, $receiver_id, $message_type, $message_text, $file_path]);
    }

    header("Location: messages.php?receiver_id=" . $receiver_id);
    exit();
}