<?php
$user = current_user();
?>
<header class="navbar">
  <div class="nav-brand">
    <a href="/index.php">
      <img src="/assets/images/logo.png" alt="Logo" class="logo" />
      <span>RMS</span>
    </a>
  </div>
  <nav class="nav-links">
    <?php if (!$user): ?>
      <a href="/auth/login.php">Login</a>
      <a href="/auth/register.php">Register</a>
    <?php else: ?>
      <?php if ($user['role'] === 'admin'): ?>
        <a href="/admin/dashboard.php">Dashboard</a>
        <a href="/admin/manage_menu.php">Menu</a>
        <a href="/admin/manage_tables.php">Tables</a>
        <a href="/admin/manage_employees.php">Employees</a>
        <a href="/admin/reports.php">Reports</a>
      <?php elseif ($user['role'] === 'employee'): ?>
        <a href="/employee/dashboard.php">Dashboard</a>
        <a href="/employee/take_order.php">Take Order</a>
        <a href="/employee/view_orders.php">View Orders</a>
      <?php else: ?>
        <a href="/customer/dashboard.php">Dashboard</a>
        <a href="/customer/view_menu.php">Menu</a>
        <a href="/customer/place_order.php">Place Order</a>
        <a href="/customer/order_history.php">History</a>
      <?php endif; ?>
      <a href="/auth/logout.php">Logout</a>
    <?php endif; ?>
  </nav>
</header>
