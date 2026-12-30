
<?php
declare(strict_types=1);

/**
 * CNBS - Notice Management Functions
 * Uses MySQLi connection ($conn).
 * Uses log_audit() from the root auth.php.
 */

require_once __DIR__ . '/../auth.php';

/**
 * Normalize and validate an optional expiry date.
 * An empty value means the notice does not expire.
 */
function normalizeNoticeExpiry(?string $expiryDate): ?string
{
    $expiryDate = trim((string) $expiryDate);

    if ($expiryDate === '') {
        return null;
    }

    try {
        $date = new DateTimeImmutable($expiryDate);
        $now = new DateTimeImmutable('now');

        if ($date <= $now) {
            return false;
        }

        return $date->format('Y-m-d H:i:s');
    } catch (Exception $e) {
        return false;
    }
}

/**
 * CREATE: Add a new notice.
 */
function createNotice(
    mysqli $conn,
    string $title,
    string $content,
    int $categoryId,
    string $priority,
    int $userId,
    ?string $expiryDate
): array {
    $title = trim($title);
    $content = trim($content);
    $priority = strtolower(trim($priority));
    $expiry = normalizeNoticeExpiry($expiryDate);

    if (
        $title === '' ||
        $content === '' ||
        $categoryId <= 0 ||
        $userId <= 0 ||
        !in_array($priority, ['high', 'medium', 'low'], true) ||
        $expiry === false
    ) {
        return [
            'status' => false,
            'message' => 'Invalid notice information or expiry date.'
        ];
    }

    try {
        $sql = "INSERT INTO notices
                (title, content, category_id, priority, user_id, expiry_date)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssisis",
            $title,
            $content,
            $categoryId,
            $priority,
            $userId,
            $expiry
        );

        $stmt->execute();
        $newId = (int) $conn->insert_id;

        log_audit(
            $conn,
            $userId,
            'CREATE_NOTICE',
            "Created notice ID: $newId"
        );

        return [
            'status' => true,
            'message' => 'Notice created successfully.',
            'notice_id' => $newId
        ];

    } catch (mysqli_sql_exception $e) {
        error_log('CNBS createNotice error: ' . $e->getMessage());

        return [
            'status' => false,
            'message' => 'Unable to create notice.'
        ];
    }
}

/**
 * READ: Fetch notices that have not expired.
 * NULL expiry dates mean the notice does not expire.
 */
function getActiveNotices(mysqli $conn, ?int $categoryId = null): array
{
    $sql = "SELECT
                n.*,
                COALESCE(c.name, 'General') AS category_name,
                c.color_code,
                COALESCE(u.username, 'Unknown user') AS author_name
            FROM notices n
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            LEFT JOIN users u
                ON n.user_id = u.user_id
            WHERE (
                n.expiry_date IS NULL
                OR n.expiry_date >= NOW()
            )";

    if ($categoryId !== null) {
        $sql .= " AND n.category_id = ?";
    }

    $sql .= "
        ORDER BY
            FIELD(LOWER(n.priority), 'high', 'medium', 'low'),
            n.created_at DESC";

    $stmt = $conn->prepare($sql);

    if ($categoryId !== null) {
        $stmt->bind_param("i", $categoryId);
    }

    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * READ SINGLE: Fetch one notice by ID.
 */
function getNoticeById(mysqli $conn, int $noticeId): ?array
{
    if ($noticeId <= 0) {
        return null;
    }

    $sql = "SELECT
                n.*,
                COALESCE(c.name, 'General') AS category_name,
                c.color_code,
                COALESCE(u.username, 'Unknown user') AS author_name
            FROM notices n
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            LEFT JOIN users u
                ON n.user_id = u.user_id
            WHERE n.notice_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $noticeId);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    return $result ?: null;
}

/**
 * UPDATE: Edit a notice.
 * Owner, admin or moderator can edit.
 */
function updateNotice(
    mysqli $conn,
    int $noticeId,
    string $title,
    string $content,
    int $categoryId,
    string $priority,
    ?string $expiryDate,
    int $currentUserId,
    string $currentUserRole
): array {
    $title = trim($title);
    $content = trim($content);
    $priority = strtolower(trim($priority));
    $currentUserRole = strtolower(trim($currentUserRole));
    $expiry = normalizeNoticeExpiry($expiryDate);

    if (
        $noticeId <= 0 ||
        $currentUserId <= 0 ||
        $categoryId <= 0 ||
        $title === '' ||
        $content === '' ||
        !in_array($priority, ['high', 'medium', 'low'], true) ||
        $expiry === false
    ) {
        return [
            'status' => false,
            'message' => 'Invalid notice information or expiry date.'
        ];
    }

    try {
        $checkSql = "SELECT user_id
                     FROM notices
                     WHERE notice_id = ?";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("i", $noticeId);
        $checkStmt->execute();

        $notice = $checkStmt->get_result()->fetch_assoc();

        if (!$notice) {
            return [
                'status' => false,
                'message' => 'Notice not found.'
            ];
        }

        $ownerId = $notice['user_id'] !== null
            ? (int) $notice['user_id']
            : 0;

        $isAuthorized =
            ($ownerId > 0 && $ownerId === $currentUserId) ||
            in_array($currentUserRole, ['admin', 'moderator'], true);

        if (!$isAuthorized) {
            return [
                'status' => false,
                'message' => 'Unauthorized to edit this notice.'
            ];
        }

        $sql = "UPDATE notices
                SET title = ?,
                    content = ?,
                    category_id = ?,
                    priority = ?,
                    expiry_date = ?
                WHERE notice_id = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssissi",
            $title,
            $content,
            $categoryId,
            $priority,
            $expiry,
            $noticeId
        );

        $stmt->execute();

        log_audit(
            $conn,
            $currentUserId,
            'UPDATE_NOTICE',
            "Updated notice ID: $noticeId"
        );

        return [
            'status' => true,
            'message' => 'Notice updated successfully.'
        ];

    } catch (mysqli_sql_exception $e) {
        error_log('CNBS updateNotice error: ' . $e->getMessage());

        return [
            'status' => false,
            'message' => 'Unable to update notice.'
        ];
    }
}

/**
 * DELETE: Remove a notice.
 * Owner, admin or moderator can delete.
 */
function deleteNotice(
    mysqli $conn,
    int $noticeId,
    int $currentUserId,
    string $currentUserRole
): array {
    if ($noticeId <= 0 || $currentUserId <= 0) {
        return [
            'status' => false,
            'message' => 'Invalid request.'
        ];
    }

    try {
        $checkSql = "SELECT user_id
                     FROM notices
                     WHERE notice_id = ?";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("i", $noticeId);
        $checkStmt->execute();

        $notice = $checkStmt->get_result()->fetch_assoc();

        if (!$notice) {
            return [
                'status' => false,
                'message' => 'Notice not found.'
            ];
        }

        $ownerId = $notice['user_id'] !== null
            ? (int) $notice['user_id']
            : 0;

        $currentUserRole = strtolower(trim($currentUserRole));

        $isAuthorized =
            ($ownerId > 0 && $ownerId === $currentUserId) ||
            in_array($currentUserRole, ['admin', 'moderator'], true);

        if (!$isAuthorized) {
            return [
                'status' => false,
                'message' => 'Unauthorized to delete this notice.'
            ];
        }

        $sql = "DELETE FROM notices WHERE notice_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $noticeId);
        $stmt->execute();

        log_audit(
            $conn,
            $currentUserId,
            'DELETE_NOTICE',
            "Deleted notice ID: $noticeId"
        );

        return [
            'status' => true,
            'message' => 'Notice deleted successfully.'
        ];

    } catch (mysqli_sql_exception $e) {
        error_log('CNBS deleteNotice error: ' . $e->getMessage());

        return [
            'status' => false,
            'message' => 'Unable to delete notice.'
        ];
    }
}

/**
 * CATEGORIES: Fetch all categories.
 */
function getAllCategories(mysqli $conn): array
{
    $sql = "SELECT *
            FROM categories
            ORDER BY name ASC";

    $result = $conn->query($sql);

    return $result->fetch_all(MYSQLI_ASSOC);
}

/**
 * BOOKMARK: Toggle save/unsave a notice.
 */
function toggleBookmark(
    mysqli $conn,
    int $userId,
    int $noticeId
): array {
    if ($userId <= 0 || $noticeId <= 0) {
        return [
            'status' => false,
            'message' => 'Invalid bookmark request.'
        ];
    }

    try {
        $conn->begin_transaction();

        $checkSql = "SELECT bookmark_id
                     FROM bookmarks
                     WHERE user_id = ? AND notice_id = ?
                     FOR UPDATE";

        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("ii", $userId, $noticeId);
        $checkStmt->execute();

        $existing = $checkStmt->get_result()->fetch_assoc();

        if ($existing) {
            $bookmarkId = (int) $existing['bookmark_id'];

            $delSql = "DELETE FROM bookmarks
                       WHERE bookmark_id = ?";

            $delStmt = $conn->prepare($delSql);
            $delStmt->bind_param("i", $bookmarkId);
            $delStmt->execute();

            $conn->commit();

            return [
                'status' => true,
                'bookmarked' => false,
                'message' => 'Bookmark removed.'
            ];
        }

        // The database unique constraint prevents duplicate bookmarks.
        $insSql = "INSERT INTO bookmarks (user_id, notice_id)
                   VALUES (?, ?)";

        $insStmt = $conn->prepare($insSql);
        $insStmt->bind_param("ii", $userId, $noticeId);
        $insStmt->execute();

        $conn->commit();

        return [
            'status' => true,
            'bookmarked' => true,
            'message' => 'Notice bookmarked.'
        ];

    } catch (mysqli_sql_exception $e) {
        try {
            $conn->rollback();
        } catch (Throwable $rollbackError) {
            error_log('CNBS bookmark rollback error: ' . $rollbackError->getMessage());
        }

        error_log('CNBS toggleBookmark error: ' . $e->getMessage());

        return [
            'status' => false,
            'message' => 'Unable to update bookmark.'
        ];
    }
}

/**
 * GET BOOKMARKS: Retrieve a user's saved notices.
 */
function getUserBookmarks(mysqli $conn, int $userId): array
{
    if ($userId <= 0) {
        return [];
    }

    $sql = "SELECT
                n.*,
                COALESCE(c.name, 'General') AS category_name,
                c.color_code,
                COALESCE(u.username, 'Unknown user') AS author_name,
                b.bookmark_id
            FROM bookmarks b
            JOIN notices n
                ON b.notice_id = n.notice_id
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            LEFT JOIN users u
                ON n.user_id = u.user_id
            WHERE b.user_id = ?
            ORDER BY b.bookmark_id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}
