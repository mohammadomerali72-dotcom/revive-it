<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Security Check
if(!isset($_SESSION['user_id'])) { 
    header("Location: login.php"); 
    exit; 
}

$u_id = $_SESSION['user_id'];

try {
    // Start Transaction (Ensures data integrity)
    $pdo->beginTransaction();

    // --- CASE 1: DIRECT ORDER FROM DETAILS PAGE ---
    if(isset($_GET['direct_id'])) {
        $p_id = (int)$_GET['direct_id'];
        $order_num = "REV-DIR-" . strtoupper(substr(uniqid(), 7));

        // Fetch product details safely
        $p_stmt = $pdo->prepare("SELECT seller_id, resale_price FROM products WHERE id = ? AND status = 'Available'");
        $p_stmt->execute([$p_id]);
        $product = $p_stmt->fetch();

        if($product) {
            // Insert into Orders (Using total_price and is_seen for Merchant)
            $stmt = $pdo->prepare("INSERT INTO orders (order_number, buyer_id, seller_id, product_id, total_price, status, is_seen) VALUES (?, ?, ?, ?, ?, ?, 0)");
            $stmt->execute([
                $order_num, 
                $u_id, 
                $product['seller_id'], 
                $p_id, 
                $product['resale_price'], 
                'Processing'
            ]);
            
            // Mark product as Sold
            $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?")->execute([$p_id]);
            
            $pdo->commit(); // Finalize
            header("Location: success.php?order=" . $order_num);
            exit();
        } else {
            throw new Exception("Product node unavailable or already acquired.");
        }
    } 

    // --- CASE 2: CHECKOUT FROM BAG (CART) ---
    else {
        // Fetch all items from cart with their current prices and seller IDs
        $cart_stmt = $pdo->prepare("SELECT c.product_id, p.resale_price, p.seller_id 
                                    FROM cart c 
                                    JOIN products p ON c.product_id = p.id 
                                    WHERE c.user_id = ? AND p.status = 'Available'");
        $cart_stmt->execute([$u_id]);
        $items = $cart_stmt->fetchAll();

        if(!empty($items)) {
            $batch_order_num = "REV-BAG-" . strtoupper(substr(uniqid(), 7));

            foreach($items as $i) {
                // Insert each item as an individual protocol
                $order = $pdo->prepare("INSERT INTO orders (order_number, buyer_id, seller_id, product_id, total_price, status, is_seen) VALUES (?, ?, ?, ?, ?, ?, 0)");
                $order->execute([
                    $batch_order_num, 
                    $u_id, 
                    $i['seller_id'], 
                    $i['product_id'], 
                    $i['resale_price'], 
                    'Processing'
                ]);
                
                // Mark product as Sold
                $pdo->prepare("UPDATE products SET status = 'Sold' WHERE id = ?")->execute([$i['product_id']]);
            }

            // Clear the Bag
            $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$u_id]);
            
            $pdo->commit(); // Finalize
            header("Location: success.php?order=" . $batch_order_num);
            exit();
        } else {
            throw new Exception("Your Bag is empty or items are no longer available.");
        }
    }

} catch (Exception $e) {
    $pdo->rollBack(); // Cancel everything if there is an error
    header("Location: products.php?error=" . urlencode($e->getMessage()));
    exit();
}