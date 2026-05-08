<?php
session_start();
require_once 'includes/db_connect.php';
if(isset($_GET['id']) && isset($_SESSION['user_id'])){
    $stmt = $pdo->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
    $stmt->execute([$_GET['id'], $_SESSION['user_id']]);
}
header("Location: cart.php");
exit;
?>