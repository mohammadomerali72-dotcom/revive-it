<?php
session_start();
require_once 'includes/db_connect.php';

// Check user authentication
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_FILES['new_dp']) && $_FILES['new_dp']['error'] == 0){
    $u_id = $_SESSION['user_id'];
    
    // 1. Get file extension (jpg, png, etc.)
    $file_name = $_FILES['new_dp']['name'];
    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
    
    // 2. Create a unique filename to avoid overwriting
    $new_filename = "neural_avatar_" . $u_id . "_" . time() . "." . $ext;
    
    // 3. Set upload path
    $upload_path = 'uploads/' . $new_filename;

    // 4. Move file to 'uploads' folder
    if(move_uploaded_file($_FILES['new_dp']['tmp_name'], $upload_path)){
        
        // 5. Update Database
        $stmt = $pdo->prepare("UPDATE users SET profile_img = ? WHERE id = ?");
        if($stmt->execute([$new_filename, $u_id])){
            // Success: Redirect back to dashboard
            header("Location: dashboard.php?msg=sync_complete");
            exit();
        }
    } else {
        header("Location: dashboard.php?err=upload_failed");
        exit();
    }
} else {
    header("Location: dashboard.php?err=no_file");
    exit();
}