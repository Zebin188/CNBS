
<?php
declare(strict_types=1);

/**
 * CNBS Authentication and Security Helpers
 * Compatible with MySQLi and the cnbs database.
 */

/**
 * Start a secure PHP session.
 */
function start_secure_session(int $lifetime = 0): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (
        !empty($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    ) || (
        isset($_SERVER['SERVER_PORT']) &&
        (int) $_SERVER['SERVER_PORT'] === 443
    );

    ini_set('session.use_only_cookies', '1');
    ini_set('session.use_strict_mode', '1');

    session_set_cookie_params([
        'lifetime' => $lifetime,
        'path' => '/',
        'domain' => '',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Generate CSRF token.
 */
function csrf_token(): string
{
    start_secure_session();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token.
 */
function verify_csrf_token(?string $token): bool
{
    start_secure_session();

    if (
        empty($_SESSION['csrf_token']) ||
        !is_string($token) ||
        $token === ''
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Regenerate CSRF token after sensitive operations.
 */
function regenerate_csrf_token(): string
{
    start_secure_session();

    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

    return $_SESSION['csrf_token'];
}

/**
 * Store a flash message.
 */
function set_flash(string $type, string $message): void
{
    start_secure_session();

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

/**
 * Retrieve and remove flash message.
 */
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

/**
 * Check whether a user is logged in.
 */
function is_logged_in(): bool
{
    start_secure_session();

    return isset($_SESSION['user_id'])
        && (int) $_SESSION['user_id'] > 0;
}

/**
 * Return logged-in user information.
 */
function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }

    $username = (string) ($_SESSION['username'] ?? 'User');

    return [
        'user_id' => (int) $_SESSION['user_id'],
        'username' => $username,
        'email' => (string) ($_SESSION['email'] ?? ''),
        'full_name' => (string) ($_SESSION['full_name'] ?? $username),
        'role' => (string) ($_SESSION['role'] ?? 'user'),
    ];
}

/**
 * Create a secure authenticated session after login.
 *
 * Call this from the successful login handler after verifying
 * the user's password against the database.
 */
function establish_user_session(array $user): void
{
    start_secure_session();

    $userId = (int) ($user['user_id'] ?? 0);

    if ($userId <= 0) {
        throw new InvalidArgumentException('Invalid user information.');
    }

    $role = strtolower(trim((string) ($user['role'] ?? 'user')));

    if (!in_array($role, ['admin', 'moderator', 'user'], true)) {
        throw new InvalidArgumentException('Invalid user role.');
    }

    session_regenerate_id(true);

    $username = (string) ($user['username'] ?? 'User');

    $firstName = trim((string) ($user['first_name'] ?? ''));
    $lastName = trim((string) ($user['last_name'] ?? ''));

    $fullName = trim($firstName . ' ' . $lastName);

    if ($fullName === '') {
        $fullName = $username;
    }

    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['email'] = (string) ($user['email'] ?? '');
    $_SESSION['full_name'] = $fullName;
    $_SESSION['role'] = $role;

    regenerate_csrf_token();
}

/**
 * Determine the CNBS project base path.
 * Supports root pages and files inside api/ or includes/.
 */
function cnbs_base_path(): string
{
    $scriptName = str_replace(
        '\\',
        '/',
        (string) ($_SERVER['SCRIPT_NAME'] ?? '/')
    );

    // Find the project root when the executing file is
    // inside api/ or includes/, including nested folders.
    foreach (['/api/', '/includes/'] as $marker) {
        $position = strpos($scriptName, $marker);

        if ($position !== false) {
            return rtrim(substr($scriptName, 0, $position), '/');
        }
    }

    return rtrim(dirname($scriptName), '/');
}

/**
 * Redirect to a page within CNBS.
 */
function cnbs_redirect(string $destination): void
{
    if (
        preg_match('/^[a-z][a-z0-9+.-]*:/i', $destination) ||
        str_starts_with($destination, '//')
    ) {
        throw new InvalidArgumentException('Invalid redirect destination.');
    }

    $basePath = cnbs_base_path();

    $destination = ltrim($destination, '/');

    header('Location: ' . $basePath . '/' . $destination);
    exit;
}

/**
 * Require login before accessing a protected page.
 */
function require_login(string $loginPage = 'login.php'): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Please log in to access this page.');
        cnbs_redirect($loginPage);
    }
}

/**
 * Restrict access to specified roles.
 */
function require_role(
    array $allowedRoles,
    string $unauthorizedPage = 'user-dashboard.php'
): void {
    require_login();

    $role = strtolower((string) ($_SESSION['role'] ?? ''));

    $normalizedAllowed = array_map(
        static fn($allowedRole) => strtolower(trim((string) $allowedRole)),
        $allowedRoles
    );

    if (!in_array($role, $normalizedAllowed, true)) {
        set_flash('error', 'You do not have permission to access this page.');
        cnbs_redirect($unauthorizedPage);
    }
}

/**
 * Redirect logged-in users away from login/register pages.
 */
function redirect_if_logged_in(
    string $destination = 'user-dashboard.php'
): void {
    if (is_logged_in()) {
        cnbs_redirect($destination);
    }
}

/**
 * Convert role value into a readable label.
 */
function format_role_label(string $role): string
{
    $normalized = strtolower(trim($role));

    $map = [
        'admin' => 'System Admin',
        'moderator' => 'Community Manager',
        'user' => 'Resident',
    ];

    return $map[$normalized] ?? ucfirst($normalized);
}

/**
 * Generate user initials.
 */
function get_user_initials(string $name): string
{
    $cleaned = trim(
        preg_replace('/[^A-Za-z0-9\s_]+/', '', $name) ?? ''
    );

    if ($cleaned === '') {
        return 'U';
    }

    $parts = preg_split(
        '/[\s_]+/',
        $cleaned,
        -1,
        PREG_SPLIT_NO_EMPTY
    );

    if (!$parts) {
        return 'U';
    }

    if (count($parts) >= 2) {
        return strtoupper(
            substr($parts[0], 0, 1) .
            substr($parts[1], 0, 1)
        );
    }

    return strtoupper(substr($parts[0], 0, 2));
}

/**
 * Record actions in audit_logs.
 */
function log_audit(
    mysqli $conn,
    ?int $userId,
    string $action,
    string $details
): void {
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

        $stmt = $conn->prepare(
            "INSERT INTO audit_logs
             (user_id, action, details, ip_address)
             VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            'isss',
            $userId,
            $action,
            $details,
            $ipAddress
        );

        $stmt->execute();
        $stmt->close();

    } catch (Throwable $e) {
        error_log('CNBS authentication audit error: ' . $e->getMessage());
    }
}

/**
 * Destroy the authenticated session.
 */
function logout_user(): void
{
    start_secure_session();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }

    session_destroy();
}
