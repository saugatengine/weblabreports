<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['customer','admin','employee']);
$title = 'Customer Dashboard';
$user = current_user();
$orders = db()->prepare('SELECT * FROM orders WHERE customer_id = ? ORDER BY created_at DESC LIMIT 10');
$orders->execute([(int)$user['id']]);
$orders = $orders->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Welcome, <?= htmlspecialchars($user['name']) ?></h1>
<div class="grid">
  <div class="card">
    <h3>Quick Actions</h3>
    <div class="actions">
      <a class="btn" href="/customer/view_menu.php">View Menu</a>
      <a class="btn" href="/customer/place_order.php">Place Order</a>
      <a class="btn secondary" href="/customer/order_history.php">Order History</a>
    </div>
  </div>
  <div class="card">
    <h3>Recent Orders</h3>
    <table class="table">
      <tr><th>ID</th><th>Status</th><th>Total</th><th>When</th><th>Actions</th></tr>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td>#<?= (int)$o['id'] ?></td>
          <td><span class="badge status-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
          <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
          <td><?= htmlspecialchars($o['created_at']) ?></td>
          <td>
            <a class="btn link" href="/orders/order_status.php?id=<?= (int)$o['id'] ?>">View</a>
            <?php if ($o['status'] === 'pending'): ?>
              <a class="btn link" href="/customer/update_order.php?id=<?= (int)$o['id'] ?>">Edit</a>
              <a class="btn link" href="/customer/cancel_order.php?id=<?= (int)$o['id'] ?>">Cancel</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </table>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
