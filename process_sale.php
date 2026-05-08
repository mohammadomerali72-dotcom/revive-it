<?php
session_start();
require_once 'includes/db_connect.php';

// Protocol: Only authorized sessions can execute liquidation
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['activate_sale'])){
    $u_id = $_SESSION['user_id'];
    $p_id = $_POST['product_id'];
    $discount_percent = floatval($_POST['discount']);

    // 1. First, fetch the current price to calculate the discount correctly
    $stmt = $pdo->prepare("SELECT resale_price FROM products WHERE id = ? AND seller_id = ?");
    $stmt->execute([$p_id, $u_id]);
    $product = $stmt->fetch();

    if($product){
        $base_price = $product['resale_price'];
        
        // 2. Calculate New Price
        // Note: We update the resale_price to the discounted value 
        // but we keep track of the discount % to show original price in UI
        $discount_amount = ($base_price * $discount_percent) / 100;
        $new_price = $base_price - $discount_amount;

        // 3. Update Database Protocol
        // We set is_on_sale = 1, save the discount percent, and update the current price
        $update = $pdo->prepare("UPDATE products SET 
                                 is_on_sale = 1, 
                                 discount_percentage = ?, 
                                 resale_price = ? 
                                 WHERE id = ? AND seller_id = ?");
        
        if($update->execute([$discount_percent, $new_price, $p_id, $u_id])){
            // Success: Redirect to Dashboard with neural confirmation
            header("Location: dashboard.php?msg=liquidation_complete");
            exit();
        } else {
            die("Neural Link Error: Update Failed.");
        }
    } else {
        die("Unauthorized Access: Node not found in your inventory.");
    }
} else {
    // If accessed directly without POST
    header("Location: dashboard.php");
    exit();
}
?>