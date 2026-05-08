<?php
session_start(); require_once 'includes/db_connect.php';
if(isset($_POST['order_id']) && isset($_SESSION['user_id'])){
    $stmt = $pdo->prepare("UPDATE orders SET delivery_eta = ?, status = 'In Transit' WHERE id = ?");
    $stmt->execute([$_POST['eta'], $_POST['order_id']]);
    header("Location: dashboard.php?protocol=synced");
}