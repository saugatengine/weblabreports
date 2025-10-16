<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_role('admin');
$title = 'Manage Menu';
$pdo = db();

// Handle create/update/delete for categories and items (simple, no plugins)
$action = $_POST['action'] ?? null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    if ($action === 'add_category') {
        $name = sanitize($_POST['name'] ?? '');
        if ($name) {
            $stmt = $pdo->prepare('INSERT INTO menu_categories (name) VALUES (?)');
            $stmt->execute([$name]);
        }
    } elseif ($action === 'delete_category') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM menu_categories WHERE id = ?')->execute([$id]);
    } elseif ($action === 'add_item') {
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $available = isset($_POST['is_available']) ? 1 : 0;
        if ($name && $price > 0) {
            $pdo->prepare('INSERT INTO menu_items (category_id, name, description, price, is_available) VALUES (?, ?, ?, ?, ?)')
                ->execute([$category_id ?: null, $name, $description, $price, $available]);
        }
    } elseif ($action === 'update_item') {
        $id = (int)($_POST['id'] ?? 0);
        $category_id = (int)($_POST['category_id'] ?? 0);
        $name = sanitize($_POST['name'] ?? '');
        $description = sanitize($_POST['description'] ?? '');
        $price = (float)($_POST['price'] ?? 0);
        $available = isset($_POST['is_available']) ? 1 : 0;
        if ($id && $name && $price > 0) {
            $pdo->prepare('UPDATE menu_items SET category_id=?, name=?, description=?, price=?, is_available=? WHERE id=?')
                ->execute([$category_id ?: null, $name, $description, $price, $available, $id]);
        }
    } elseif ($action === 'delete_item') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM menu_items WHERE id = ?')->execute([$id]);
    }
}

$categories = $pdo->query('SELECT * FROM menu_categories ORDER BY name')->fetchAll();
$items = $pdo->query('SELECT mi.*, mc.name AS category_name FROM menu_items mi LEFT JOIN menu_categories mc ON mc.id=mi.category_id ORDER BY mi.name')->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h1>Manage Menu</h1>
<div class="grid">
  <div class="card">
    <h3>Add Category</h3>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add_category">
      <label>Name</label>
      <input type="text" name="name" required>
      <button class="btn" type="submit">Add</button>
    </form>
  </div>
  <div class="card">
    <h3>Add Item</h3>
    <form method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="add_item">
      <label>Category</label>
      <select name="category_id">
        <option value="">None</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= (int)$c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
      <label>Name</label>
      <input type="text" name="name" required>
      <label>Description</label>
      <textarea name="description"></textarea>
      <label>Price</label>
      <input type="number" step="0.01" name="price" required>
      <label><input type="checkbox" name="is_available" checked> Available</label>
      <button class="btn" type="submit">Add</button>
    </form>
  </div>
</div>

<div class="card">
  <h3>Categories</h3>
  <table class="table">
    <tr><th>Name</th><th style="width:120px;">Actions</th></tr>
    <?php foreach ($categories as $c): ?>
      <tr>
        <td><?= htmlspecialchars($c['name']) ?></td>
        <td>
          <form method="post" onsubmit="return confirm('Delete this category?');" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_category">
            <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
            <button class="btn danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>

<div class="card">
  <h3>Items</h3>
  <table class="table">
    <tr><th>Name</th><th>Category</th><th>Price</th><th>Available</th><th style="width:220px;">Actions</th></tr>
    <?php foreach ($items as $i): ?>
      <tr>
        <td><?= htmlspecialchars($i['name']) ?></td>
        <td><?= htmlspecialchars($i['category_name'] ?? 'None') ?></td>
        <td>$<?= number_format((float)$i['price'], 2) ?></td>
        <td><?= $i['is_available'] ? 'Yes' : 'No' ?></td>
        <td>
          <form method="post" style="display:inline-grid; grid-template-columns: repeat(5, auto); gap:6px; align-items:center;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update_item">
            <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
            <input type="text" name="name" value="<?= htmlspecialchars($i['name']) ?>" required>
            <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($i['price']) ?>" required>
            <select name="category_id">
              <option value="">None</option>
              <?php foreach ($categories as $c): ?>
                <option value="<?= (int)$c['id'] ?>" <?= (int)$i['category_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
              <?php endforeach; ?>
            </select>
            <label><input type="checkbox" name="is_available" <?= $i['is_available'] ? 'checked' : '' ?>> Available</label>
            <button class="btn secondary">Save</button>
          </form>
          <form method="post" onsubmit="return confirm('Delete item?');" style="display:inline; margin-left:6px;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete_item">
            <input type="hidden" name="id" value="<?= (int)$i['id'] ?>">
            <button class="btn danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
