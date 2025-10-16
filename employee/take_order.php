<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['employee','admin']);
$title = 'Take Order (Employee)';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simplified: employee selects items and quantities
    $items = [];
    foreach ($_POST['qty'] ?? [] as $menuId => $qty) {
        $q = (int)$qty;
        if ($q > 0) { $items[] = ['menu_item_id' => (int)$menuId, 'quantity' => $q]; }
    }
    $tableId = isset($_POST['table_id']) ? (int)$_POST['table_id'] : null;
    if ($items) {
        $orderId = create_order(null, $tableId ?: null, current_user()['id'], $items);
        redirect('/orders/order_status.php?id=' . $orderId);
    }
}

$menu = $pdo->query('SELECT id, name, price FROM menu_items WHERE is_available=1 ORDER BY name')->fetchAll();
$tables = $pdo->query('SELECT id, table_number FROM restaurant_tables ORDER BY table_number')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Take Order</h1>
<form method="post" class="card">
  <label>Table</label>
  <select name="table_id">
    <?php foreach ($tables as $t): ?>
      <option value="<?= (int)$t['id'] ?>">Table <?= (int)$t['table_number'] ?></option>
    <?php endforeach; ?>
  </select>

  <h3>Items</h3>
  <table class="table">
    <tr><th>Item</th><th>Price</th><th>Qty</th></tr>
    <?php foreach ($menu as $m): ?>
      <tr>
        <td><?= htmlspecialchars($m['name']) ?></td>
        <td>$<?= number_format((float)$m['price'], 2) ?></td>
        <td><input type="number" name="qty[<?= (int)$m['id'] ?>]" min="0" step="1" value="0" style="width:80px"></td>
      </tr>
    <?php endforeach; ?>
  </table>
  <button class="btn" type="submit">Create Order</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
