<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_role('admin');
$title = 'Reports';
$pdo = db();

$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');

$stmt = $pdo->prepare('SELECT DATE(created_at) as d, COUNT(*) as orders_count, SUM(total_amount) as revenue
  FROM orders
  WHERE DATE(created_at) BETWEEN ? AND ? AND status IN ("served","paid")
  GROUP BY DATE(created_at)
  ORDER BY d');
$stmt->execute([$from, $to]);
$rows = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h1>Reports</h1>
<div class="card">
  <form method="get" class="form-inline" style="display:flex; gap:8px; align-items:end; flex-wrap:wrap;">
    <div>
      <label>From</label>
      <input type="date" name="from" value="<?= htmlspecialchars($from) ?>">
    </div>
    <div>
      <label>To</label>
      <input type="date" name="to" value="<?= htmlspecialchars($to) ?>">
    </div>
    <div>
      <button class="btn">Filter</button>
    </div>
  </form>
</div>

<div class="card">
  <h3>Daily Summary</h3>
  <table class="table">
    <tr><th>Date</th><th>Orders</th><th>Revenue</th></tr>
    <?php $totalOrders = 0; $totalRevenue = 0; ?>
    <?php foreach ($rows as $r): $totalOrders += (int)$r['orders_count']; $totalRevenue += (float)$r['revenue']; ?>
      <tr>
        <td><?= htmlspecialchars($r['d']) ?></td>
        <td><?= (int)$r['orders_count'] ?></td>
        <td>$<?= number_format((float)$r['revenue'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <tr>
      <th>Total</th>
      <th><?= $totalOrders ?></th>
      <th>$<?= number_format($totalRevenue, 2) ?></th>
    </tr>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
