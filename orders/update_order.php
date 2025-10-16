<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['employee','admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo 'Method not allowed'; exit; }

$orderId = (int)($_POST['id'] ?? 0);
$status = $_POST['status'] ?? '';
if (!$orderId || !$status) { http_response_code(400); echo 'Missing parameters'; exit; }

try {
    update_order_status($orderId, $status);
    redirect('/orders/order_status.php?id=' . $orderId);
} catch (Throwable $e) {
    http_response_code(400);
    echo 'Error: ' . $e->getMessage();
}
