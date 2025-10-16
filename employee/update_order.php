<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['employee','admin']);
$title = 'Update Order (Employee)';
$pdo = db();
$orderId = (int)($_GET['id'] ?? 0);
$order = fetch_order($orderId);
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Move status along the flow
    if (isset($_POST['to_kitchen'])) {
        update_order_status($orderId, 'in_kitchen');
    } elseif (isset($_POST['mark_ready'])) {
        update_order_status($orderId, 'ready');
    } elseif (isset($_POST['mark_served'])) {
        update_order_status($orderId, 'served');
    }
    redirect('/orders/order_status.php?id=' . $orderId);
}

$items = fetch_order_items($orderId);
include __DIR__ . '/../includes/header.php';
?>
<h1>Order #<?= (int)$orderId ?></h1>
<div class="card">
  <h3>Items</h3>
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
  <form method="post" style="display:flex; gap:8px;">
    <button class="btn" name="to_kitchen" value="1">Send to kitchen</button>
    <button class="btn" name="mark_ready" value="1">Mark ready</button>
    <button class="btn" name="mark_served" value="1">Mark served</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
