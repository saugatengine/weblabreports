<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['employee','admin','customer']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo 'Method not allowed'; exit; }

$data = $_POST;
$customerId = isset($data['customer_id']) ? (int)$data['customer_id'] : (current_user()['role'] === 'customer' ? (int)current_user()['id'] : null);
$tableId = isset($data['table_id']) ? (int)$data['table_id'] : null;
$items = json_decode($data['items'] ?? '[]', true);

try {
    $orderId = create_order($customerId, $tableId, current_user()['id'], $items);
    redirect('/orders/order_status.php?id=' . $orderId);
} catch (Throwable $e) {
    http_response_code(400);
    echo 'Error: ' . $e->getMessage();
}
