<?php
require_once __DIR__ . '/../includes/auth_helper.php';
require_once __DIR__ . '/../includes/validation.php';

$title = 'Login';
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid request.';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $password = (string)($_POST['password'] ?? '');
        if (!$email || !$password) {
            $error = 'Email and password required';
        } elseif (!validate_email($email)) {
            $error = 'Invalid email format';
        } else {
            if (login_user($email, $password)) {
                redirect_to_dashboard();
            } else {
                $error = 'Invalid credentials';
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<div class="card" style="max-width:460px;margin:24px auto;">
  <h2>Login</h2>
  <?php if ($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?>
  <form method="post" data-validate="auth">
    <?= csrf_field() ?>
    <label>Email</label>
    <input type="email" name="email" required>
    <label>Password</label>
    <input type="password" name="password" required>
    <div style="margin-top:12px;display:flex;gap:8px;align-items:center;justify-content:space-between;">
      <button type="submit" class="btn">Login</button>
      <a class="btn link" href="/auth/register.php">Create account</a>
    </div>
  </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
