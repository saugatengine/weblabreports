<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';

$title = 'Register';
$error = null; $success = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request.';
    } else {
        $name = sanitize($_POST['name'] ?? '');
        $email = sanitize($_POST['email'] ?? '');
        $phone = sanitize($_POST['phone'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['confirm'] ?? '');

        if (!$name || !$email || !$password || !$confirm) {
            $error = 'All fields are required';
        } elseif (!validate_email($email)) {
            $error = 'Invalid email';
        } elseif ($password !== $confirm) {
            $error = 'Passwords do not match';
        } elseif (!validate_password_strength($password)) {
            $error = 'Password too weak';
        } else {
            $stmt = db()->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Email already registered';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                db()->prepare('INSERT INTO users (name, email, password_hash, role, phone) VALUES (?, ?, ?, "customer", ?)')
                    ->execute([$name, $email, $hash, $phone]);
                $success = 'Account created. You can login now.';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:560px;margin:24px auto;">
  <h2>Create Account</h2>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <?php if ($success): ?><div class="alert success"><?= htmlspecialchars($success) ?></div><?php endif; ?>
  <form method="post" data-validate="auth">
    <?= csrf_field() ?>
    <div class="form-row">
      <div>
        <label>Name</label>
        <input type="text" name="name" required>
      </div>
      <div>
        <label>Phone</label>
        <input type="text" name="phone" placeholder="optional">
      </div>
    </div>
    <label>Email</label>
    <input type="email" name="email" required>
    <div class="form-row">
      <div>
        <label>Password</label>
        <input type="password" name="password" required>
      </div>
      <div>
        <label>Confirm Password</label>
        <input type="password" name="confirm" required>
      </div>
    </div>
    <div style="margin-top:12px;display:flex;gap:8px;align-items:center;justify-content:space-between;">
      <button type="submit" class="btn">Register</button>
      <a class="btn link" href="/auth/login.php">Back to login</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
