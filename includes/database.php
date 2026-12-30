
<?php
declare(strict_types=1);

/**
 * CNBS Database Connection
 * Shared MySQLi connection for authentication,
 * notices, categories, bookmarks and other modules.
 */

// Database configuration.
// Defaults are for local XAMPP development.
$host = getenv('DB_HOST') ?: 'localhost';
$db   = getenv('DB_NAME') ?: 'cnbs';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: '';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);

    // Use UTF-8 for proper text and special character support.
    $conn->set_charset('utf8mb4');

} catch (mysqli_sql_exception $e) {

    // Keep technical database details out of public error messages.
    error_log('CNBS database connection error: ' . $e->getMessage());

    http_response_code(500);
    exit('Database connection unavailable. Please try again later.');
}
