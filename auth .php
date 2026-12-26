<?php
/**
 * Authentication, Session Security, CSRF, Flash Message, and Audit Helpers
 * Standardized on MySQLi ($conn) and Selwyn's cnbs.sql schema.
 */

function start_secure_session(int $lifetime = 0): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    start_secure_session();
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    start_secure_session();
    if (empty($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function is_logged_in(): bool
{
    start_secure_session();
    return !empty($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    $username = (string) ($_SESSION['username'] ?? 'User');

    return [
        'user_id'   => (int) $_SESSION['user_id'],
        'username'  => $username,
        'email'     => (string) ($_SESSION['email'] ?? ''),
        'full_name' => (string) ($_SESSION['full_name'] ?? $username),
        'role'      => (string) ($_SESSION['role'] ?? 'user'),
    ];
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to access your dashboard.');
        header('Location: login.php');
        exit;
    }
}

function require_role(array $allowedRoles): void
{
    require_login();
    $role = strtolower((string) ($_SESSION['role'] ?? ''));
    $normalizedAllowed = array_map('strtolower', $allowedRoles);

    if (!in_array($role, $normalizedAllowed, true)) {
        set_flash('error', 'You do not have permission to access that page.');
        header('Location: user-dashboard.php');
        exit;
    }
}

function redirect_if_logged_in(string $destination = 'user-dashboard.php'): void
{
    if (is_logged_in()) {
        header('Location: ' . $destination);
        exit;
    }
}

function format_role_label(string $role): string
{
    $normalized = strtolower(trim($role));
    $map = [
        'admin'     => 'System Admin',
        'moderator' => 'Community Manager',
        'user'      => 'Resident',
    ];

    return $map[$normalized] ?? ucfirst($normalized);
}

function get_user_initials(string $name): string
{
    $cleaned = trim(preg_replace('/[^A-Za-z0-9\s_]+/', '', $name));
    if ($cleaned === '') {
        return 'U';
    }

    $parts = preg_split('/[\s_]+/', $cleaned, -1, PREG_SPLIT_NO_EMPTY);
    if (count($parts) >= 2) {
        return strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1));
    }

    return strtoupper(substr($parts[0], 0, 2));
}

function log_audit(mysqli $conn, ?int $userId, string $action, string $details): void
{
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $conn->prepare(
            'INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('isss', $userId, $action, $details, $ipAddress);
        $stmt->execute();
        $stmt->close();
    } catch (Throwable $e) {
        // Keep authentication resilient even if audit logging fails.
    }
}