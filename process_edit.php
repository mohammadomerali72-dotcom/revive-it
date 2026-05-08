<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Security Check: Login confirm karein
if(!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['product_id'])) {
    
    $u_id = $_SESSION['user_id'];
    $p_id = $_POST['product_id'];
    
    // 2. Data Collect karein
    $title = htmlspecialchars($_POST['title']);
    $price = $_POST['price'];
    $category = $_POST['category'];
    $status = $_POST['status'];
    $description = htmlspecialchars($_POST['description']);

    try {
        // 3. SECURE UPDATE: Check karein ki ye product isi merchant ka hai
        $stmt = $pdo->prepare("UPDATE products 
                               SET title = ?, resale_price = ?, category_id = ?, status = ?, description = ? 
                               WHERE id = ? AND seller_id = ?");
        
        $result = $stmt->execute([$title, $price, $category, $status, $description, $p_id, $u_id]);

        if ($result) {
            // Success: Dashboard par bhej dein success message ke sath
            header("Location: dashboard.php?update=success#portfolio");
            exit();
        } else {
            // Error handling
            header("Location: edit-product.php?id=$p_id&error=failed");
            exit();
        }

    } catch (PDOException $e) {
        die("Neural Engine Error: " . $e->getMessage());
    }

} else {
    // Agar direct access karne ki koshish ki jaye
    header("Location: dashboard.php");
    exit();
}