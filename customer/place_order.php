<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['customer','admin','employee']);
$title = 'Place Order';
$user = current_user();
$pdo = db();

// Build cart in session (simple hard-code approach)
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart =& $_SESSION['cart'];

if (isset($_GET['add'])) {
    $id = (int)$_GET['add'];
    $cart[$id] = ($cart[$id] ?? 0) + 1;
    redirect('/customer/place_order.php');
}
if (isset($_GET['remove'])) {
    $id = (int)$_GET['remove'];
    unset($cart[$id]);
    redirect('/customer/place_order.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf_or_die();
    $tableId = isset($_POST['table_id']) ? (int)$_POST['table_id'] : null;
    // Convert cart to items array
    $items = [];
    foreach ($cart as $menuId => $qty) {
        $items[] = ['menu_item_id' => (int)$menuId, 'quantity' => (int)$qty];
    }
    if (!$items) {
        $error = 'Cart is empty';
    } else {
        try {
            $orderId = create_order($user['role'] === 'customer' ? (int)$user['id'] : null, $tableId ?: null, $user['id'], $items);
            // Clear cart
            $cart = [];
            redirect('/orders/order_status.php?id=' . $orderId);
        } catch (Throwable $e) {
            $error = 'Failed to create order: ' . $e->getMessage();
        }
    }
}

// Fetch cart view
$menuMap = [];
if ($cart) {
    $ids = implode(',', array_map('intval', array_keys($cart)));
    $menu = $pdo->query('SELECT id, name, price FROM menu_items WHERE id IN (' . $ids . ')')->fetchAll();
    foreach ($menu as $m) { $menuMap[$m['id']] = $m; }
}
$tables = $pdo->query('SELECT id, table_number FROM restaurant_tables ORDER BY table_number')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h1>Place Order</h1>
<div class="grid">
  <div class="card">
    <h3>Menu</h3>
    <div class="grid">
      <?php $menu = $pdo->query('SELECT id, name, price, is_available FROM menu_items WHERE is_available=1 ORDER BY name')->fetchAll(); ?>
      <?php foreach ($menu as $i): ?>
        <div class="card">
          <strong><?= htmlspecialchars($i['name']) ?></strong>
          <div>$<?= number_format((float)$i['price'], 2) ?></div>
          <a class="btn" href="?add=<?= (int)$i['id'] ?>">Add</a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  <div class="card">
    <h3>Your Cart</h3>
    <?php if (!$cart): ?>
      <p>No items yet.</p>
    <?php else: ?>
      <table class="table">
        <tr><th>Item</th><th>Qty</th><th>Price</th><th>Total</th><th></th></tr>
        <?php $grand=0; foreach ($cart as $id=>$qty): $m=$menuMap[$id]; $line=$m['price']*$qty; $grand+=$line; ?>
          <tr>
            <td><?= htmlspecialchars($m['name']) ?></td>
            <td><?= (int)$qty ?></td>
            <td>$<?= number_format((float)$m['price'], 2) ?></td>
            <td>$<?= number_format($line, 2) ?></td>
            <td><a class="btn danger" href="?remove=<?= (int)$id ?>">Remove</a></td>
          </tr>
        <?php endforeach; ?>
        <tr><th colspan="3">Grand Total</th><th>$<?= number_format($grand, 2) ?></th><th></th></tr>
      </table>
      <form method="post">
        <?= csrf_field() ?>
        <label>Table (optional)</label>
        <select name="table_id">
          <option value="">No table</option>
          <?php foreach ($tables as $t): ?>
            <option value="<?= (int)$t['id'] ?>">Table <?= (int)$t['table_number'] ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Place Order</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
