<?php
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $data = json_decode(file_get_contents('php://input'), true);
    $product = $data['product'] ?? '';
    $name = $data['name'] ?? '';
    $phone = $data['phone'] ?? '';
    file_put_contents('orders.txt', "Product: $product, Name: $name, Phone: $phone\n", FILE_APPEND);
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>