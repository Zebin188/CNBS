
<?php
declare(strict_types=1);

/**
 * CNBS - Notice Management Functions
 * Uses MySQLi connection ($conn) from includes/database.php.
 *
 * Compatible with the cnbs database schema.
 */

/**
 * Validate expiry date.
 * Accepts YYYY-MM-DD or a valid MySQL datetime.
 */
function isValidNoticeExpiry(string $expiryDate): bool
{
    if (trim($expiryDate) === '') {
        return false;
    }

    try {
        $date = new DateTimeImmutable($expiryDate);
        $today = new DateTimeImmutable('today');

        return $date > $today;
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
    string $expiryDate
): array {
    $title = trim($title);
    $content = trim($content);
    $priority = strtolower(trim($priority));

    $validPriorities = ['high', 'medium', 'low'];

    if (
        $title === '' ||
        $content === '' ||
        $categoryId <= 0 ||
        $userId <= 0 ||
        !in_array($priority, $validPriorities, true)
    ) {
        return [
            'status' => false,
            'message' => 'Invalid notice information.'
        ];
    }

    if (!isValidNoticeExpiry($expiryDate)) {
        return [
            'status' => false,
            'message' => 'Expiry date must be in the future.'
        ];
    }

    try {
        $sql = "INSERT INTO notices
                (title, content, category_id, priority, user_id,
                 expiry_date, views, created_at)
                VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "ssisis",
            $title,
            $content,
            $categoryId,
            $priority,
            $userId,
            $expiryDate
        );

        $stmt->execute();
        $newId = $conn->insert_id;

        logAudit(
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
 * READ: Fetch active notices.
 */
function getActiveNotices(mysqli $conn, ?int $categoryId = null): array
{
    $sql = "SELECT
                n.*,
                COALESCE(c.name, 'General') AS category_name,
                c.color_code,
                u.username AS author_name
            FROM notices n
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            JOIN users u
                ON n.user_id = u.user_id
            WHERE n.expiry_date >= CURDATE()";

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
 * READ SINGLE: Fetch one notice.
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
                u.username AS author_name
            FROM notices n
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            JOIN users u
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
    string $expiryDate,
    int $currentUserId,
    string $currentUserRole
): array {
    $title = trim($title);
    $content = trim($content);
    $priority = strtolower(trim($priority));
    $currentUserRole = strtolower(trim($currentUserRole));

    $validPriorities = ['high', 'medium', 'low'];

    if (
        $noticeId <= 0 ||
        $currentUserId <= 0 ||
        $categoryId <= 0 ||
        $title === '' ||
        $content === '' ||
        !in_array($priority, $validPriorities, true)
    ) {
        return [
            'status' => false,
            'message' => 'Invalid notice information.'
        ];
    }

    if (!isValidNoticeExpiry($expiryDate)) {
        return [
            'status' => false,
            'message' => 'Expiry date must be in the future.'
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

        // MySQLi returns database IDs as strings.
        $ownerId = (int) $notice['user_id'];

        $isAuthorized =
            $ownerId === $currentUserId ||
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
            $expiryDate,
            $noticeId
        );

        $stmt->execute();

        logAudit(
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

        $ownerId = (int) $notice['user_id'];
        $currentUserRole = strtolower(trim($currentUserRole));

        $isAuthorized =
            $ownerId === $currentUserId ||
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

        logAudit(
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

        $insSql = "INSERT INTO bookmarks
                   (user_id, notice_id, created_at)
                   VALUES (?, ?, NOW())";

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
        $conn->rollback();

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
                b.created_at AS bookmarked_at
            FROM bookmarks b
            JOIN notices n
                ON b.notice_id = n.notice_id
            LEFT JOIN categories c
                ON n.category_id = c.category_id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();

    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * AUDIT LOG: Record an action.
 *
 * Audit failure is logged but does not interrupt
 * the main notice-management operation.
 */
function logAudit(
    mysqli $conn,
    int $userId,
    string $action,
    string $details
): void {
    try {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';

        $sql = "INSERT INTO audit_logs
                (user_id, action, details, ip_address, timestamp)
                VALUES (?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param(
            "isss",
            $userId,
            $action,
            $details,
            $ipAddress
        );

        $stmt->execute();

    } catch (Throwable $e) {
        error_log('CNBS audit log error: ' . $e->getMessage());
    }
}
