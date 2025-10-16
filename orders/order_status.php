<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['customer','employee','admin']);

$orderId = (int)($_GET['id'] ?? 0);
$order = fetch_order($orderId);
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }
$items = fetch_order_items($orderId);
$title = 'Order Status #' . $orderId;
include __DIR__ . '/../includes/header.php';
?>
<h1>Order #<?= (int)$orderId ?></h1>
<div class="card">
  <p>Status: <span class="badge status-<?= htmlspecialchars($order['status']) ?>"><?= htmlspecialchars($order['status']) ?></span></p>
  <p>Total: <strong>$<?= number_format((float)$order['total_amount'], 2) ?></strong></p>
  <table class="table">
    <tr><th>Item</th><th>Qty</th><th>Status</th><th>Total</th></tr>
    <?php foreach ($items as $i): ?>
      <tr>
        <td><?= htmlspecialchars($i['name']) ?></td>
        <td><?= (int)$i['quantity'] ?></td>
        <td><?= htmlspecialchars($i['status']) ?></td>
        <td>$<?= number_format((float)$i['total_price'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <div class="actions">
    <?php if ($order['status'] === 'ready' || $order['status'] === 'served'): ?>
      <a class="btn" href="/customer/payment.php?order_id=<?= (int)$orderId ?>">Pay</a>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
