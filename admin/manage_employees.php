<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';
require_role('admin');
$title = 'Manage Employees';
$pdo = db();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && verify_csrf()) {
    $action = $_POST['action'] ?? '';
    if ($action === 'add') {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($name && validate_email($email) && strlen($password) >= 6) {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $pdo->prepare('INSERT INTO users (name, email, password_hash, role, phone) VALUES (?, ?, ?, "employee", ?)')
                ->execute([$name, $email, $hash, $phone]);
        }
    } elseif ($action === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM users WHERE id = ? AND role = "employee"')->execute([$id]);
    }
}

$employees = $pdo->query("SELECT id, name, email, phone FROM users WHERE role='employee' ORDER BY name")->fetchAll();
include __DIR__ . '/../includes/header.php';
?>
<h1>Manage Employees</h1>
<div class="card">
  <h3>Add Employee</h3>
  <form method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <div class="form-row">
      <div>
        <label>Name</label>
        <input type="text" name="name" required>
      </div>
      <div>
        <label>Email</label>
        <input type="email" name="email" required>
      </div>
    </div>
    <div class="form-row">
      <div>
        <label>Phone</label>
        <input type="text" name="phone">
      </div>
      <div>
        <label>Temp Password</label>
        <input type="password" name="password" required>
      </div>
    </div>
    <button class="btn" type="submit">Add</button>
  </form>
</div>

<div class="card">
  <h3>Employees</h3>
  <table class="table">
    <tr><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr>
    <?php foreach ($employees as $e): ?>
      <tr>
        <td><?= htmlspecialchars($e['name']) ?></td>
        <td><?= htmlspecialchars($e['email']) ?></td>
        <td><?= htmlspecialchars($e['phone'] ?? '') ?></td>
        <td>
          <form method="post" onsubmit="return confirm('Delete employee?');" style="display:inline;">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
            <button class="btn danger">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
