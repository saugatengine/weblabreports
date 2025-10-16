<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['customer','admin','employee']);
$user = current_user();
$title = 'Order History';
$stmt = db()->prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC');
$stmt->execute([(int)$user['id']]);
$orders = $stmt->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Order History</h1>
<div class="card">
  <table class="table">
    <tr><th>ID</th><th>Status</th><th>Total</th><th>Created</th><th></th></tr>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><span class="badge status-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
        <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
        <td><a class="btn link" href="/orders/order_status.php?id=<?= (int)$o['id'] ?>">View</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
