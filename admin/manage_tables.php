<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_role('admin');
$title = 'Manage Tables';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $num = (int)($_POST['table_number'] ?? 0);
        $cap = (int)($_POST['capacity'] ?? 0);
        if ($num > 0 && $cap > 0) {
            $pdo->prepare('INSERT INTO restaurant_tables (table_number, capacity, status) VALUES (?, ?, "available")')->execute([$num, $cap]);
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM restaurant_tables WHERE id = ?')->execute([$id]);
    } elseif ($action === 'update_status') {
        $id = (int)($_POST['id'] ?? 0);
        $status = $_POST['status'] ?? 'available';
        $pdo->prepare('UPDATE restaurant_tables SET status = ? WHERE id = ?')->execute([$status, $id]);
    }
}

$tables = $pdo->query('SELECT * FROM restaurant_tables ORDER BY table_number')->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Manage Tables</h1>
<div class="card">
  <h3>Add Table</h3>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-row">
      <div>
        <label>Table Number</label>
        <input type="number" name="table_number" required>
      </div>
      <div>
        <label>Capacity</label>
        <input type="number" name="capacity" required>
      </div>
    </div>
    <button class="btn" type="submit">Add</button>
  </form>
</div>

<div class="card">
  <h3>Tables</h3>
  <table class="table">
    <tr><th>#</th><th>Capacity</th><th>Status</th><th>Actions</th></tr>
    <?php foreach ($tables as $t): ?>
      <tr>
        <td><?= (int)$t['table_number'] ?></td>
        <td><?= (int)$t['capacity'] ?></td>
        <td><span class="badge status-<?= htmlspecialchars($t['status']) ?>"><?= htmlspecialchars($t['status']) ?></span></td>
        <td>
          <form method="post" style="display:inline-flex; gap:6px; align-items:center;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_status">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <select name="status">
              <?php foreach (['available','occupied','reserved'] as $s): ?>
                <option value="<?= $s ?>" <?= $t['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
              <?php endforeach; ?>
            </select>
            <button class="btn secondary">Save</button>
          </form>
          <form method="post" onsubmit="return confirm('Delete table?');" style="display:inline; margin-left:6px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$t['id'] ?>">
            <button class="btn danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
