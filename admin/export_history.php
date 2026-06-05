<?php
session_start();
// Security check: must be admin and history-authorized
if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['history_authorized'])) {
    exit("Unauthorized Access");
}

include '../includes/db.php';

// Set headers to force download
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=Marriott_Kigali_History_'.date('Y-m-d').'.csv');

// Create a file pointer connected to the output stream
$output = fopen('php://output', 'w');

// Set the column headers for Excel
fputcsv($output, array('Order ID', 'Table #', 'Items Ordered', 'Total Amount (RWF)', 'Payment Method', 'Date'));

// Fetch the data
$query = "SELECT o.id, o.table_number, GROUP_CONCAT(d.item_name SEPARATOR ' | ') as items, 
          o.total_amount, o.payment_method, o.created_at 
          FROM orders o 
          JOIN order_details d ON o.id = d.order_id 
          GROUP BY o.id 
          ORDER BY o.id DESC";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
exit();
?>