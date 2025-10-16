<?php
require_once __DIR__ . '/../config.php';

function sanitize(?string $value): string {
    return htmlspecialchars(trim((string)$value), ENT_QUOTES, 'UTF-8');
}

function validate_email(string $email): bool {
    return (bool) filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validate_password_strength(string $password): bool {
    return strlen($password) >= 6;
}

function ensure_csrf_token(): void {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(16));
    }
}

function csrf_token(): string {
    ensure_csrf_token();
    return $_SESSION['csrf_token'];
}

function csrf_field(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function verify_csrf(): bool {
    return isset($_POST['csrf_token']) && hash_equals($_SESSION['csrf_token'] ?? '', (string)$_POST['csrf_token']);
}

function verify_csrf_or_die(): void {
    if (!verify_csrf()) {
        http_response_code(400);
        echo 'Invalid CSRF token';
        exit;
    }
}

function require_post_params(array $keys): array {
    $values = [];
    foreach ($keys as $key) {
        if (!isset($_POST[$key])) {
            http_response_code(400);
            echo 'Missing parameter: ' . htmlspecialchars($key);
            exit;
        }
        $values[$key] = is_string($_POST[$key]) ? trim($_POST[$key]) : $_POST[$key];
    }
    return $values;
}
