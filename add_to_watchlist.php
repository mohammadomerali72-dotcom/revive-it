<?php
session_start();
require_once 'includes/db_connect.php';

// Protocol: Check if identity is authorized
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Identity not authorized. Please login.']);
    exit;
}

if (isset($_POST['product_id'])) {
    $p_id = (int)$_POST['product_id'];
    $u_id = $_SESSION['user_id'];

    try {
        // 1. Check if the product node is already tracked in watchlist
        $check = $pdo->prepare("SELECT id FROM watchlist WHERE user_id = ? AND product_id = ?");
        $check->execute([$u_id, $p_id]);

        if ($check->rowCount() == 0) {
            // 2. ACTION: ADD TO WATCHLIST
            $stmt = $pdo->prepare("INSERT INTO watchlist (user_id, product_id) VALUES (?, ?)");
            if ($stmt->execute([$u_id, $p_id])) {
                echo json_encode(['status' => 'added', 'message' => 'Node linked to watchlist.']);
            }
        } else {
            // 3. ACTION: REMOVE FROM WATCHLIST (Toggle)
            $stmt = $pdo->prepare("DELETE FROM watchlist WHERE user_id = ? AND product_id = ?");
            if ($stmt->execute([$u_id, $p_id])) {
                echo json_encode(['status' => 'removed', 'message' => 'Node de-linked from watchlist.']);
            }
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Neural Link Failure: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'No Product ID detected.']);
}