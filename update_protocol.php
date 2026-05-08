<?php
session_start();
require_once 'includes/db_connect.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['order_id'])) {
    $o_id = $_POST['order_id'];
    $u_id = $_SESSION['user_id']; // Current logged-in user (Merchant)
    $action = $_POST['action'];
    $eta = htmlspecialchars($_POST['eta'] ?? '');

    // --- SECURITY CHECK ---
    // Pehle check karein ki kya ye order sach mein isi Merchant ka hai?
    $check_stmt = $pdo->prepare("SELECT seller_id, product_id FROM orders WHERE id = ?");
    $check_stmt->execute([$o_id]);
    $order_data = $check_stmt->fetch();

    if (!$order_data || $order_data['seller_id'] != $u_id) {
        // Agar order nahi mila ya seller ID match nahi hui
        header("Location: orders.php?error=unauthorized");
        exit();
    }

    $p_id = $order_data['product_id'];

    // --- LOGIC BASED ON ACTION ---
    if ($action == 'ship') {
        // Status: In Transit | Reset notification for Buyer
        $stmt = $pdo->prepare("UPDATE orders SET status = 'In Transit', delivery_eta = ?, is_seen_buyer = 0 WHERE id = ?");
        $stmt->execute([$eta, $o_id]);
    } 
    elseif ($action == 'complete') {
        // Status: Delivered | Reset notification for Buyer
        $stmt = $pdo->prepare("UPDATE orders SET status = 'Delivered', delivery_eta = 'Node Received', is_seen_buyer = 0 WHERE id = ?");
        $stmt->execute([$o_id]);
    }
    elseif ($action == 'cancel') {
        // Status: Cancelled | Reset notification for Buyer | Make Product Available
        $stmt = $pdo->prepare("UPDATE orders SET status = 'Cancelled', delivery_eta = 'Protocol Aborted', is_seen_buyer = 0 WHERE id = ?");
        $stmt->execute([$o_id]);
        
        // Product ko wapas "Available" karein taaki dusra koi kharid sake
        $pdo->prepare("UPDATE products SET status = 'Available' WHERE id = ?")->execute([$p_id]);
    }

    // Redirect back with success message
    header("Location: orders.php?protocol_update=success");
    exit();
} else {
    // Agar direct access karne ki koshish ki jaye
    header("Location: orders.php");
    exit();
}