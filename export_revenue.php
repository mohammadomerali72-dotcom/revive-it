<?php
session_start();
require_once 'includes/db_connect.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized Access');
}

$u_id = $_SESSION['user_id'];

// 2. Fetch Data (Same logic as sales-report.php)
$stmt = $pdo->prepare("SELECT o.order_number, p.title, u.full_name as buyer_name, o.total_price, o.status, o.created_at 
                       FROM orders o 
                       JOIN products p ON o.product_id = p.id 
                       JOIN users u ON o.buyer_id = u.id 
                       WHERE o.seller_id = ? 
                       ORDER BY o.created_at DESC");
$stmt->execute([$u_id]);
$transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 3. Set Headers for Download
$filename = "Neural_Revenue_Report_" . date('Y-m-d_H-i') . ".csv";
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=' . $filename);

// 4. Create File Pointer
$output = fopen('php://output', 'w');

// 5. Add CSV Column Headers
fputcsv($output, ['Protocol ID', 'Hardware Node', 'Explorer Identity', 'Value ($)', 'Status', 'Timestamp']);

// 6. Add Data Rows
if (count($transactions) > 0) {
    foreach ($transactions as $row) {
        // Clean formatting for CSV
        $data = [
            '#' . ($row['order_number'] ?? 'N/A'),
            strtoupper($row['title']),
            strtoupper($row['buyer_name']),
            number_format($row['total_price'], 2),
            strtoupper($row['status']),
            date('M d, Y H:i', strtotime($row['created_at']))
        ];
        fputcsv($output, $data);
    }
}

fclose($output);
exit;