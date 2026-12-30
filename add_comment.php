
<?php
declare(strict_types=1);

/**
 * CNBS - Add Comment API
 * Secure JSON endpoint for submitting notice comments.
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../includes/database.php';

/* -------------------------------------------------
   JSON RESPONSE HELPER
------------------------------------------------- */

function comment_response(
    int $httpCode,
    string $status,
    string $message,
    array $extra = []
): void {
    http_response_code($httpCode);

    echo json_encode(
        array_merge([
            'status' => $status,
            'message' => $message
        ], $extra),
        JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
    );

    exit;
}

/* -------------------------------------------------
   SESSION AND REQUEST VALIDATION
------------------------------------------------- */

start_secure_session();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    comment_response(
        405,
        'error',
        'Invalid request method.'
    );
}

$user = current_user();

if (!$user || empty($user['user_id'])) {
    comment_response(
        401,
        'error',
        'Please log in before submitting a comment.'
    );
}

/* -------------------------------------------------
   READ JSON INPUT
------------------------------------------------- */

$rawInput = file_get_contents('php://input');

$data = json_decode($rawInput, true);

if (!is_array($data)) {
    comment_response(
        400,
        'error',
        'Invalid JSON request.'
    );
}

/* -------------------------------------------------
   CSRF VALIDATION
------------------------------------------------- */

$csrfToken = $data['csrf_token'] ?? null;

if (
    !is_string($csrfToken) ||
    !verify_csrf_token($csrfToken)
) {
    comment_response(
        403,
        'error',
        'Invalid security token. Refresh the page and try again.'
    );
}

/* -------------------------------------------------
   INPUT VALIDATION
------------------------------------------------- */

$noticeId = filter_var(
    $data['notice_id'] ?? null,
    FILTER_VALIDATE_INT
);

$content = trim(
    is_string($data['comment'] ?? null)
        ? $data['comment']
        : ''
);

$userId = (int)$user['user_id'];

if (!$noticeId || $noticeId <= 0) {
    comment_response(
        422,
        'error',
        'Invalid notice ID.'
    );
}

if ($content === '') {
    comment_response(
        422,
        'error',
        'Comment cannot be empty.'
    );
}

if (strlen($content) > 2000) {
    comment_response(
        422,
        'error',
        'Comment cannot exceed 2000 characters.'
    );
}

/* -------------------------------------------------
   CHECK NOTICE EXISTS
------------------------------------------------- */

try {

    $noticeStmt = $conn->prepare(
        "SELECT notice_id
         FROM notices
         WHERE notice_id = ?
         LIMIT 1"
    );

    $noticeStmt->bind_param('i', $noticeId);
    $noticeStmt->execute();

    $notice = $noticeStmt->get_result()->fetch_assoc();

    $noticeStmt->close();

    if (!$notice) {
        comment_response(
            404,
            'error',
            'The requested notice could not be found.'
        );
    }

    /* -------------------------------------------------
       INSERT COMMENT
       New comments require administrator moderation.
    ------------------------------------------------- */

    $commentStatus = 'pending';

    $stmt = $conn->prepare(
        "INSERT INTO comments
            (notice_id, user_id, content, status)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param(
        'iiss',
        $noticeId,
        $userId,
        $content,
        $commentStatus
    );

    $stmt->execute();

    $commentId = $stmt->insert_id;

    $stmt->close();

    /* -------------------------------------------------
       AUDIT LOG
    ------------------------------------------------- */

    if (function_exists('log_audit')) {
        log_audit(
            $conn,
            $userId,
            'ADD_COMMENT',
            "Submitted comment for notice ID: $noticeId"
        );
    }

    /* -------------------------------------------------
       SUCCESS RESPONSE
    ------------------------------------------------- */

    comment_response(
        201,
        'success',
        'Your comment has been submitted and is awaiting approval.',
        [
            'comment' => [
                'comment_id' => $commentId,
                'notice_id' => $noticeId,
                'user_id' => $userId,
                'text' => $content,
                'status' => $commentStatus,
                'created_at' => date('Y-m-d H:i:s')
            ]
        ]
    );

} catch (Throwable $e) {

    error_log(
        'CNBS add_comment.php error: ' . $e->getMessage()
    );

    comment_response(
        500,
        'error',
        'Unable to submit your comment. Please try again later.'
    );
}
