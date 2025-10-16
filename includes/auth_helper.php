<?php
require_once __DIR__ . '/../config.php';

function current_user(): ?array {
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool {
    return current_user() !== null;
}

function require_login(): void {
    if (!is_logged_in()) {
        redirect('/auth/login.php');
    }
}

function require_role($roles): void {
    $user = current_user();
    $roles = is_array($roles) ? $roles : [$roles];
    if (!$user || !in_array($user['role'], $roles, true)) {
        http_response_code(403);
        echo 'Access denied.';
        exit;
    }
}

function login_user(string $email, string $password): bool {
    $stmt = db()->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int)$user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
        return true;
    }
    return false;
}

function logout_user(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    redirect('/auth/login.php');
}

function redirect_to_dashboard(): void {
    $user = current_user();
    if (!$user) {
        redirect('/auth/login.php');
    }
    if ($user['role'] === 'admin') {
        redirect('/admin/dashboard.php');
    } elseif ($user['role'] === 'employee') {
        redirect('/employee/dashboard.php');
    } else {
        redirect('/customer/dashboard.php');
    }
}
