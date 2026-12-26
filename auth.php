<?php
/**
 * Authentication, Session Security, CSRF, Flash Message, and Audit Helpers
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

    return [
        'user_id'   => (int) $_SESSION['user_id'],
        'username'  => (string) ($_SESSION['username'] ?? ''),
        'email'     => (string) ($_SESSION['email'] ?? ''),
        'full_name' => (string) ($_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User'),
        'role'      => (string) ($_SESSION['role'] ?? 'resident'),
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
    $role = $_SESSION['role'] ?? '';
    if (!in_array($role, $allowedRoles, true)) {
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
        'manager'   => 'Community Manager',
        'user'      => 'Resident',
        'resident'  => 'Resident',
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

function has_user_profile_columns(PDO $pdo): bool
{
    static $hasColumns = null;
    if ($hasColumns !== null) {
        return $hasColumns;
    }

    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'first_name'");
        $hasColumns = (bool) $stmt->fetch();
    } catch (PDOException $e) {
        $hasColumns = false;
    }

    return $hasColumns;
}

function log_audit(PDO $pdo, ?int $userId, string $action, string $details): void
{
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        $stmt = $pdo->prepare(
            'INSERT INTO audit_logs (user_id, action, details, ip_address) VALUES (:user_id, :action, :details, :ip_address)'
        );
        $stmt->execute([
            ':user_id'    => $userId,
            ':action'     => $action,
            ':details'    => $details,
            ':ip_address' => $ipAddress,
        ]);
    } catch (PDOException $e) {
        // Keep authentication resilient even if audit logging fails.
    }
}