<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['customer','admin','employee']);
$user = current_user();
$orderId = (int)($_GET['id'] ?? 0);
$order = fetch_order($orderId);
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }
if (!is_order_editable($order, $user)) { http_response_code(403); echo 'Not allowed'; exit; }
update_order_status($orderId, 'cancelled');
redirect('/orders/order_status.php?id=' . $orderId);
