<?php
session_start();
require_once 'includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Please login first']);
    exit;
}

if (isset($_POST['product_id'])) {
    $p_id = $_POST['product_id'];
    $u_id = $_SESSION['user_id'];

    // Check if item already in cart
    $check = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND product_id = ?");
    $check->execute([$u_id, $p_id]);

    if ($check->rowCount() == 0) {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
        if ($stmt->execute([$u_id, $p_id])) {
            echo json_encode(['status' => 'success']);
        }
    } else {
        echo json_encode(['status' => 'exists']);
    }
}
?>