<?php
session_start();
require_once 'includes/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    
    $u_id = $_SESSION['user_id'];
    $title = htmlspecialchars($_POST['title']);
    $cat_id = $_POST['category_id'];
    $price = $_POST['price'];
    $score = $_POST['ai_score'];
    $brand = $_POST['brand'] ?? 'GENERIC';
    $orig_price = $_POST['original_price'] ?? 0;
    $desc = htmlspecialchars($_POST['description']);

    // Handle Image
    $img = $_FILES['product_image'];
    $ext = pathinfo($img['name'], PATHINFO_EXTENSION);
    $new_name = "REV_" . uniqid() . "." . $ext;
    $target = "uploads/" . $new_name;

    if (move_uploaded_file($img['tmp_name'], $target)) {
        try {
            $pdo->beginTransaction();

            // 1. Insert Product
            $stmt = $pdo->prepare("INSERT INTO products (seller_id, category_id, title, brand, description, original_price, resale_price, ai_score, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Available')");
            $stmt->execute([$u_id, $cat_id, $title, $brand, $desc, $orig_price, $price, $score, $new_name]);
            
            $p_id = $pdo->lastInsertId();

            // 2. Insert AI Log
            $log_stmt = $pdo->prepare("INSERT INTO ai_logs (product_id, scan_details, detected_brand, confidence_level) VALUES (?, ?, ?, ?)");
            $log_stmt->execute([$p_id, "Neural scan completed. Hardware node synchronized.", $brand, ($score / 10)]);

            $pdo->commit();
            header("Location: dashboard.php?upload=success");

        } catch (Exception $e) {
            $pdo->rollBack();
            die("Neural Error: " . $e->getMessage());
        }
    } else {
        die("Upload Failed: Could not write to storage.");
    }
}