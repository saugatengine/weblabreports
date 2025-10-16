<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['employee','admin']);
$title = 'Pending Orders';
$rows = db()->query("SELECT id, status, total_amount, created_at FROM orders WHERE status='pending' ORDER BY created_at ASC")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Pending Orders</h1>
<div class="card">
  <table class="table">
    <tr><th>ID</th><th>Total</th><th>When</th><th></th></tr>
    <?php foreach ($rows as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
        <td><a class="btn" href="/orders/order_status.php?id=<?= (int)$o['id'] ?>">View</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
