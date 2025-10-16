<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['admin']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo 'Method not allowed'; exit; }

$id = (int)($_POST['id'] ?? 0);
if (!$id) { http_response_code(400); echo 'Missing id'; exit; }

db()->prepare('DELETE FROM orders WHERE id = ?')->execute([$id]);
redirect('/employee/view_orders.php');
