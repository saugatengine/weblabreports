<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role('admin');
$title = 'Admin Dashboard';
$stats = [
    'users' => db()->query('SELECT COUNT(*) AS c FROM users')->fetch()['c'] ?? 0,
    'menu_items' => db()->query('SELECT COUNT(*) AS c FROM menu_items')->fetch()['c'] ?? 0,
    'tables' => db()->query('SELECT COUNT(*) AS c FROM restaurant_tables')->fetch()['c'] ?? 0,
    'pending_orders' => db()->query("SELECT COUNT(*) AS c FROM orders WHERE status='pending'")->fetch()['c'] ?? 0,
];
include __DIR__ . '/../includes/header.php';
?>
<h1>Admin Dashboard</h1>
<div class="grid">
  <div class="card"><h3>Total Users</h3><p><?= (int)$stats['users'] ?></p></div>
  <div class="card"><h3>Menu Items</h3><p><?= (int)$stats['menu_items'] ?></p></div>
  <div class="card"><h3>Tables</h3><p><?= (int)$stats['tables'] ?></p></div>
  <div class="card"><h3>Pending Orders</h3><p><?= (int)$stats['pending_orders'] ?></p></div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
