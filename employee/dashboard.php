<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['employee','admin']);
$title = 'Employee Dashboard';
$pending = db()->query("SELECT o.*, u.name AS customer_name, t.table_number FROM orders o
LEFT JOIN users u ON u.id=o.customer_id
LEFT JOIN restaurant_tables t ON t.id=o.table_id
WHERE o.status IN ('pending','in_kitchen','ready') ORDER BY o.created_at DESC LIMIT 20")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Employee Dashboard</h1>
<div class="card">
  <h3>Active Orders</h3>
  <table class="table">
    <tr><th>ID</th><th>Customer</th><th>Table</th><th>Status</th><th>Total</th><th>Actions</th></tr>
    <?php foreach ($pending as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><?= htmlspecialchars($o['customer_name'] ?? 'Walk-in') ?></td>
        <td><?= $o['table_number'] ? 'T' . (int)$o['table_number'] : '-' ?></td>
        <td><span class="badge status-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
        <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
        <td>
          <a class="btn link" href="/employee/view_orders.php?id=<?= (int)$o['id'] ?>">View</a>
          <?php if ($o['status'] === 'pending'): ?>
          <a class="btn link" href="/employee/forward_to_kitchen.php?id=<?= (int)$o['id'] ?>">Send to kitchen</a>
          <?php elseif ($o['status'] === 'ready'): ?>
          <a class="btn link" href="/employee/notify_waiter.php?id=<?= (int)$o['id'] ?>">Notify waiter</a>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
