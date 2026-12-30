
<?php
declare(strict_types=1);

/**
 * CNBS - Update Notice Views API
 * Increments the view count of an existing notice.
 */

header('Content-Type: application/json; charset=UTF-8');

require_once __DIR__ . '/../includes/database.php';

/* -------------------------------------------------
   JSON RESPONSE HELPER
------------------------------------------------- */

function views_response(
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
   REQUEST VALIDATION
------------------------------------------------- */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    views_response(
        405,
        'error',
        'Invalid request method.'
    );
}

/* -------------------------------------------------
   READ JSON INPUT
------------------------------------------------- */

$rawInput = file_get_contents('php://input');

$data = json_decode($rawInput, true);

if (!is_array($data)) {
    views_response(
        400,
        'error',
        'Invalid JSON request.'
    );
}

/* -------------------------------------------------
   VALIDATE NOTICE ID
------------------------------------------------- */

$noticeId = filter_var(
    $data['notice_id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$noticeId || $noticeId <= 0) {
    views_response(
        422,
        'error',
        'Invalid notice ID.'
    );
}

/* -------------------------------------------------
   CHECK NOTICE AND UPDATE VIEWS
------------------------------------------------- */

try {

    $check = $conn->prepare(
        "SELECT notice_id
         FROM notices
         WHERE notice_id = ?
         LIMIT 1"
    );

    $check->bind_param('i', $noticeId);
    $check->execute();

    $notice = $check->get_result()->fetch_assoc();

    $check->close();

    if (!$notice) {
        views_response(
            404,
            'error',
            'Notice not found.'
        );
    }

    /* Increment the view counter */

    $update = $conn->prepare(
        "UPDATE notices
         SET views = views + 1
         WHERE notice_id = ?"
    );

    $update->bind_param('i', $noticeId);
    $update->execute();
    $update->close();

    /* Retrieve updated view count */

    $select = $conn->prepare(
        "SELECT views
         FROM notices
         WHERE notice_id = ?
         LIMIT 1"
    );

    $select->bind_param('i', $noticeId);
    $select->execute();

    $result = $select->get_result()->fetch_assoc();

    $select->close();

    if (!$result) {
        views_response(
            500,
            'error',
            'Unable to retrieve updated view count.'
        );
    }

    views_response(
        200,
        'success',
        'Notice view count updated successfully.',
        [
            'notice_id' => (int)$noticeId,
            'views' => (int)$result['views']
        ]
    );

} catch (Throwable $e) {

    error_log(
        'CNBS update_views.php error: ' . $e->getMessage()
    );

    views_response(
        500,
        'error',
        'Unable to update notice views. Please try again later.'
    );
}
