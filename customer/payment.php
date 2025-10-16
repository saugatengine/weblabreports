<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_role(['customer','admin','employee']);
$title = 'Payment';
$pdo = db();
$orderId = (int)($_GET['order_id'] ?? 0);
$order = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
$order->execute([$orderId]);
$order = $order->fetch();
if (!$order) { http_response_code(404); echo 'Order not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die();
    $method = $_POST['method'] ?? 'cash';
    $amount = (float)($_POST['amount'] ?? 0);
    if ($amount > 0) {
        $pdo->prepare('INSERT INTO payments (order_id, amount, method, status, paid_at) VALUES (?, ?, ?, "completed", NOW())')
            ->execute([$orderId, $amount, $method]);
        $pdo->prepare('UPDATE orders SET status = "paid" WHERE id = ?')->execute([$orderId]);
        redirect('/orders/order_status.php?id=' . $orderId);
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h1>Payment for Order #<?= (int)$orderId ?></h1>
<div class="card" style="max-width:520px;">
  <p>Total Due: <strong>$<?= number_format((float)$order['total_amount'], 2) ?></strong></p>
  <form method="post">
    <?= csrf_field() ?>
    <label>Amount</label>
    <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars($order['total_amount']) ?>" required>
    <label>Method</label>
    <select name="method">
      <option value="cash">Cash</option>
      <option value="card">Card</option>
      <option value="upi">UPI</option>
    </select>
    <button class="btn" type="submit">Pay</button>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
