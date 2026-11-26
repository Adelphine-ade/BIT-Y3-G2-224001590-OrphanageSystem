<?php
declare(strict_types=1);

function e(?string $value): string {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function url(string $route, array $params = []): string {
    return 'index.php?' . http_build_query(
        array_merge(['route' => $route], $params)
    );
}

function redirect(string $route): never {
    header('Location: ' . url($route));
    exit;
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(): void {
    $token = $_POST['csrf_token']
        ?? $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? '';

    $stored = $_SESSION['csrf_token'] ?? '';

    if (
        !is_string($stored) ||
        $stored === '' ||
        !is_string($token) ||
        !hash_equals($stored, $token)
    ) {
        http_response_code(403);
        exit('Invalid or expired security token. Please refresh the page and try again.');
    }
}

// Require authenticated user
function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        redirect('login');
    }
}

// Allow Main Admin and ordinary Admin
function require_admin(): void {
    require_login();

    $role = $_SESSION['role'] ?? '';

    if (!in_array($role, ['main_admin', 'admin'], true)) {
        http_response_code(403);
        exit('Access denied. Administrator permission is required.');
    }
}

// Check ordinary Admin
function is_admin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}

// Check Main Admin
function is_main_admin(): bool {
    return ($_SESSION['role'] ?? '') === 'main_admin';
}

// Check Staff, Admin or Main Admin
function require_staff_or_admin(): void {
    require_login();

    $role = $_SESSION['role'] ?? '';

    if (!in_array($role, ['main_admin', 'admin', 'staff'], true)) {
        http_response_code(403);
        exit('Access denied.');
    }
}

// Flash messages
function flash(string $message, string $type = 'success'): void {
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type
    ];
}

function take_flash(): ?array {
    $message = $_SESSION['flash'] ?? null;

    unset($_SESSION['flash']);

    return $message;
}

// Get POST string
function post_string(string $key): string {
    return trim((string)($_POST[$key] ?? ''));
}

// Validate date
function valid_date(string $date): bool {
    $d = DateTime::createFromFormat('Y-m-d', $date);

    return $d && $d->format('Y-m-d') === $date;
}
