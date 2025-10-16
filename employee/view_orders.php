<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role(['employee','admin']);
$title = 'View Orders (Employee)';
$pdo = db();
$orderId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if ($orderId) {
    $order = $pdo->prepare('SELECT * FROM orders WHERE id = ?');
    $order->execute([$orderId]);
    $order = $order->fetch();
    if (!$order) { http_response_code(404); echo 'Order not found'; exit; }
    $items = $pdo->prepare('SELECT oi.*, mi.name FROM order_items oi JOIN menu_items mi ON mi.id=oi.menu_item_id WHERE order_id=?');
    $items->execute([$orderId]);
    $items = $items->fetchAll();
    include __DIR__ . '/../includes/header.php';
    ?>
    <h1>Order #<?= (int)$orderId ?></h1>
    <div class="card">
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
    </div>
    <?php include __DIR__ . '/../includes/footer.php';
    exit; 
}

$orders = $pdo->query("SELECT id, status, total_amount, created_at FROM orders ORDER BY created_at DESC LIMIT 50")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Orders</h1>
<div class="card">
  <table class="table">
    <tr><th>ID</th><th>Status</th><th>Total</th><th>When</th><th></th></tr>
    <?php foreach ($orders as $o): ?>
      <tr>
        <td>#<?= (int)$o['id'] ?></td>
        <td><span class="badge status-<?= htmlspecialchars($o['status']) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
        <td>$<?= number_format((float)$o['total_amount'], 2) ?></td>
        <td><?= htmlspecialchars($o['created_at']) ?></td>
        <td><a class="btn" href="?id=<?= (int)$o['id'] ?>">View</a></td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
