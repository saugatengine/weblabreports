<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['employee','admin']);
$orderId = (int)($_GET['id'] ?? 0);
$order = fetch_order($orderId);
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }
update_order_status($orderId, 'in_kitchen');
redirect('/orders/order_status.php?id=' . $orderId);
