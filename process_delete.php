<?php
session_start();
require_once 'includes/db_connect.php';

if(isset($_GET['id']) && isset($_SESSION['user_id'])) {
    $p_id = $_GET['id'];
    $u_id = $_SESSION['user_id'];

    // Secure delete: Only delete if product belongs to this merchant
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$p_id, $u_id]);

    header("Location: my-products.php?status=deleted");
}