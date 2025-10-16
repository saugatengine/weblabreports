<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/order_helper.php';
require_role(['customer','admin','employee']);
$title = 'Menu';
$groups = get_menu_grouped();
include __DIR__ . '/../includes/header.php';
?>
<h1>Menu</h1>
<?php foreach ($groups as $g): ?>
  <div class="card">
    <h3><?= htmlspecialchars($g['category']['name']) ?></h3>
    <div class="grid">
      <?php foreach ($g['items'] as $item): ?>
        <div class="card">
          <h4><?= htmlspecialchars($item['name']) ?></h4>
          <p><?= htmlspecialchars($item['description'] ?? '') ?></p>
          <p><strong>$<?= number_format((float)$item['price'], 2) ?></strong></p>
          <?php if ($item['is_available']): ?>
            <a class="btn" href="/customer/place_order.php?add=<?= (int)$item['id'] ?>">Add to order</a>
          <?php else: ?>
            <span class="badge">Not available</span>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
<?php endforeach; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>
