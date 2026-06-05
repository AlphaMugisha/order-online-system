<?php
include '../includes/db.php';

$input = json_decode(file_get_contents('php://input'), true);

if ($input) {
    $table = $input['table'] ?? 0;
    $total = $input['total'] ?? 0;
    $method = $input['method'] ?? 'Cash';
    $phone = $input['phone'] ?? '';
    $items = $input['items'] ?? [];

    $stmt = $conn->prepare("INSERT INTO orders (table_number, total_amount, payment_method, momo_number, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("iiss", $table, $total, $method, $phone);
    
    if ($stmt->execute()) {
        $order_id = $conn->insert_id;
        
        $stmt_item = $conn->prepare("INSERT INTO order_details (order_id, item_name, item_price, item_temp) VALUES (?, ?, ?, ?)");
        
        foreach ($items as $item) {
            $name = $item['name'];
            $price = $item['price'];
            $temp = $item['temp'] ?? 'Normal';
            
            // Extract temp from name if it's there (e.g. "Water (Chilled)")
            if (preg_match('/\((.*)\)/', $name, $matches)) {
                $temp = $matches[1];
                $name = trim(preg_replace('/\s*\(.*\)/', '', $name));
            }
            
            $stmt_item->bind_param("isis", $order_id, $name, $price, $temp);
            $stmt_item->execute();
        }
        
        echo json_encode(['success' => true, 'order_id' => $order_id]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'No input received']);
}
?>