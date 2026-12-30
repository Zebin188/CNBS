
<?php
declare(strict_types=1);

/**
 * CNBS - Notices API
 *
 * Provides notice data for the frontend notices.php page.
 *
 * Supports:
 * - Search by title, content, summary, category and author
 * - Category filtering
 * - Priority filtering
 * - Excluding expired notices
 *
 * Database connection: includes/database.php ($conn)
 */

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

require_once __DIR__ . '/../includes/database.php';

/**
 * Send a JSON response and stop execution.
 */
function notices_api_response(
    int $httpCode,
    string $status,
    string $message,
    array $data = []
): void {
    http_response_code($httpCode);

    echo json_encode(
        [
            'status' => $status,
            'message' => $message,
            'data' => $data
        ],
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/**
 * Only GET requests are accepted.
 */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');

    notices_api_response(
        405,
        'error',
        'Method not allowed.'
    );
}

/**
 * Read and validate search input.
 */
$search = trim((string) ($_GET['search'] ?? ''));

if (mb_strlen($search, 'UTF-8') > 100) {
    notices_api_response(
        400,
        'error',
        'Search text must not exceed 100 characters.'
    );
}

/**
 * Allowed categories from cnbs.sql.
 */
$allowedCategories = [
    'Academic',
    'Events',
    'Maintenance',
    'General',
    'Community Event',
    'Security',
    'Lost & Found'
];

$category = trim((string) ($_GET['category'] ?? ''));

if (
    $category !== '' &&
    !in_array($category, $allowedCategories, true)
) {
    notices_api_response(
        400,
        'error',
        'Invalid category selected.'
    );
}

/**
 * Map frontend priority labels to database values.
 *
 * Frontend: Urgent, Important, Normal
 * Database: high, medium, low
 */
$priorityMap = [
    'Urgent' => 'high',
    'Important' => 'medium',
    'Normal' => 'low',
    'high' => 'high',
    'medium' => 'medium',
    'low' => 'low'
];

$requestedPriority = trim(
    (string) ($_GET['priority'] ?? '')
);

$priority = '';

if ($requestedPriority !== '') {
    if (!isset($priorityMap[$requestedPriority])) {
        notices_api_response(
            400,
            'error',
            'Invalid priority selected.'
        );
    }

    $priority = $priorityMap[$requestedPriority];
}

try {
    /**
     * Base query.
     *
     * LEFT JOIN is used because notices.user_id and
     * notices.category_id can be NULL in the database.
     *
     * NULL expiry_date means the notice does not expire.
     */
    $sql = "SELECT
                n.notice_id,
                n.title,
                n.content,
                n.summary,
                n.category_id,
                COALESCE(c.name, 'General') AS category_name,
                c.color_code,
                LOWER(n.priority) AS priority,
                n.user_id,
                COALESCE(u.username, 'Community Management') AS author_name,
                n.location,
                n.event_date,
                n.expiry_date,
                n.views,
                n.created_at

            FROM notices n

            LEFT JOIN categories c
                ON n.category_id = c.category_id

            LEFT JOIN users u
                ON n.user_id = u.user_id

            WHERE (
                n.expiry_date IS NULL
                OR n.expiry_date >= NOW()
            )";

    /**
     * Search conditions.
     */
    $searchPattern = '%' . $search . '%';

    if ($search !== '') {
        $sql .= "
            AND (
                n.title LIKE ?
                OR n.content LIKE ?
                OR n.summary LIKE ?
                OR c.name LIKE ?
                OR u.username LIKE ?
            )";
    }

    /**
     * Category condition.
     */
    if ($category !== '') {
        $sql .= " AND c.name = ?";
    }

    /**
     * Priority condition.
     */
    if ($priority !== '') {
        $sql .= " AND LOWER(n.priority) = ?";
    }

    /**
     * Sort urgent notices first.
     */
    $sql .= "
        ORDER BY
            FIELD(LOWER(n.priority), 'high', 'medium', 'low'),
            n.created_at DESC

        LIMIT 100";

    $stmt = $conn->prepare($sql);

    /**
     * Prepare parameters dynamically.
     */
    $types = '';
    $params = [];

    if ($search !== '') {
        $types .= 'sssss';

        $params[] = $searchPattern;
        $params[] = $searchPattern;
        $params[] = $searchPattern;
        $params[] = $searchPattern;
        $params[] = $searchPattern;
    }

    if ($category !== '') {
        $types .= 's';
        $params[] = $category;
    }

    if ($priority !== '') {
        $types .= 's';
        $params[] = $priority;
    }

    /**
     * Bind parameters safely.
     */
    if (!empty($params)) {
        $bindParams = [$types];

        foreach ($params as $key => $value) {
            $bindParams[] = &$params[$key];
        }

        call_user_func_array(
            [$stmt, 'bind_param'],
            $bindParams
        );
    }

    $stmt->execute();

    $result = $stmt->get_result();

    $notices = $result->fetch_all(MYSQLI_ASSOC);

    /**
     * Return the response expected by frontend notices.php:
     *
     * {
     *   "status": "success",
     *   "message": "Notices retrieved successfully.",
     *   "data": [...]
     * }
     */
    notices_api_response(
        200,
        'success',
        'Notices retrieved successfully.',
        $notices
    );

} catch (mysqli_sql_exception $e) {
    error_log('CNBS notices API database error: ' . $e->getMessage());

    notices_api_response(
        500,
        'error',
        'Unable to retrieve notices. Please try again later.'
    );

} catch (Throwable $e) {
    error_log('CNBS notices API error: ' . $e->getMessage());

    notices_api_response(
        500,
        'error',
        'An unexpected error occurred.'
    );
}
