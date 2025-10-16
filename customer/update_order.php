<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['customer','admin','employee']);
$title = 'Update Order';
$user = current_user();
$pdo = db();

$orderId = (int)($_GET['id'] ?? 0);
$order = fetch_order($orderId);
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }
if (!is_order_editable($order, $user)) { http_response_code(403); echo 'Not allowed'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die();
    // Simple: allow cancelling or sending to kitchen
    if (isset($_POST['cancel'])) {
        update_order_status($orderId, 'cancelled');
        redirect('/orders/order_status.php?id=' . $orderId);
    }
}

$items = fetch_order_items($orderId);
include __DIR__ . '/../includes/header.php';
?>
<h1>Update Order #<?= (int)$orderId ?></h1>
<div class="card">
  <h3>Items</h3>
  <table class="table">
    <tr><th>Item</th><th>Qty</th><th>Status</th><th>Price</th></tr>
    <?php foreach ($items as $i): ?>
      <tr>
        <td><?= htmlspecialchars($i['name']) ?></td>
        <td><?= (int)$i['quantity'] ?></td>
        <td><?= htmlspecialchars($i['status']) ?></td>
        <td>$<?= number_format((float)$i['total_price'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <form method="post" onsubmit="return confirm('Cancel this order?');">
    <?= csrf_field() ?>
    <button class="btn danger" name="cancel" value="1">Cancel Order</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
