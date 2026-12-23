<?php
declare(strict_types=1);

/**
 * CREATE: Add a new notice with validation and expiry check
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
    $priority = strtolower(trim($priority));
    $validPriorities = ['high', 'medium', 'low'];

    if (empty(trim($title)) || empty(trim($content)) || !in_array($priority, $validPriorities, true)) {
        return ['status' => false, 'message' => 'Invalid notice inputs or priority level.'];
    }

    if (strtotime($expiryDate) <= time()) {
        return ['status' => false, 'message' => 'Expiry date must be in the future.'];
    }

    $sql = "INSERT INTO notices (title, content, category_id, priority, user_id, expiry_date, views, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 0, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssisis", $title, $content, $categoryId, $priority, $userId, $expiryDate);

    if ($stmt->execute()) {
        $newId = $stmt->insert_id;
        logAudit($conn, $userId, 'CREATE_NOTICE', "Created notice ID: $newId");
        return ['status' => true, 'message' => 'Notice created successfully.', 'notice_id' => $newId];
    }

    return ['status' => false, 'message' => 'Database error while creating notice.'];
}

/**
 * READ: Fetch active notices (filters out expired posts, sorts high priority first)
 */
function getActiveNotices(mysqli $conn, ?int $categoryId = null): array
{
    $sql = "SELECT n.*, COALESCE(c.name, 'General') AS category_name, c.color_code, u.username AS author_name 
            FROM notices n
            LEFT JOIN categories c ON n.category_id = c.category_id
            JOIN users u ON n.user_id = u.user_id
            WHERE n.expiry_date > NOW()";

    if ($categoryId !== null) {
        $sql .= " AND n.category_id = ?";
    }

    $sql .= " ORDER BY FIELD(LOWER(n.priority), 'high', 'medium', 'low'), n.created_at DESC";

    $stmt = $conn->prepare($sql);
    if ($categoryId !== null) {
        $stmt->bind_param("i", $categoryId);
    }

    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * READ SINGLE: Fetch single notice details by ID
 */
function getNoticeById(mysqli $conn, int $noticeId): ?array
{
    $sql = "SELECT n.*, COALESCE(c.name, 'General') AS category_name, c.color_code, u.username AS author_name 
            FROM notices n
            LEFT JOIN categories c ON n.category_id = c.category_id
            JOIN users u ON n.user_id = u.user_id
            WHERE n.notice_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $noticeId);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    return $result ?: null;
}

/**
 * UPDATE: Edit a notice (Verifies ownership or admin/moderator role)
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
    $priority = strtolower(trim($priority));
    $validPriorities = ['high', 'medium', 'low'];

    if (empty(trim($title)) || empty(trim($content)) || !in_array($priority, $validPriorities, true)) {
        return ['status' => false, 'message' => 'Invalid notice inputs or priority level.'];
    }

    $checkSql = "SELECT user_id FROM notices WHERE notice_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $noticeId);
    $checkStmt->execute();
    $notice = $checkStmt->get_result()->fetch_assoc();

    if (!$notice) {
        return ['status' => false, 'message' => 'Notice not found.'];
    }

    $isAuthorized = ($notice['user_id'] === $currentUserId) 
                    || in_array(strtolower($currentUserRole), ['admin', 'moderator'], true);

    if (!$isAuthorized) {
        return ['status' => false, 'message' => 'Unauthorized to edit this notice.'];
    }

    $sql = "UPDATE notices 
            SET title = ?, content = ?, category_id = ?, priority = ?, expiry_date = ? 
            WHERE notice_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssissi", $title, $content, $categoryId, $priority, $expiryDate, $noticeId);

    if ($stmt->execute()) {
        logAudit($conn, $currentUserId, 'UPDATE_NOTICE', "Updated notice ID: $noticeId");
        return ['status' => true, 'message' => 'Notice updated successfully.'];
    }

    return ['status' => false, 'message' => 'Failed to update notice.'];
}

/**
 * DELETE: Remove a notice with permission check
 */
function deleteNotice(mysqli $conn, int $noticeId, int $currentUserId, string $currentUserRole): array
{
    $checkSql = "SELECT user_id FROM notices WHERE notice_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("i", $noticeId);
    $checkStmt->execute();
    $notice = $checkStmt->get_result()->fetch_assoc();

    if (!$notice) {
        return ['status' => false, 'message' => 'Notice not found.'];
    }

    $isAuthorized = ($notice['user_id'] === $currentUserId) 
                    || in_array(strtolower($currentUserRole), ['admin', 'moderator'], true);

    if (!$isAuthorized) {
        return ['status' => false, 'message' => 'Unauthorized to delete this notice.'];
    }

    $sql = "DELETE FROM notices WHERE notice_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $noticeId);

    if ($stmt->execute()) {
        logAudit($conn, $currentUserId, 'DELETE_NOTICE', "Deleted notice ID: $noticeId");
        return ['status' => true, 'message' => 'Notice deleted successfully.'];
    }

    return ['status' => false, 'message' => 'Failed to delete notice.'];
}

/**
 * CATEGORIES: Fetch all notice categories
 */
function getAllCategories(mysqli $conn): array
{
    $sql = "SELECT * FROM categories ORDER BY name ASC";
    $result = $conn->query($sql);
    return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

/**
 * BOOKMARK: Toggle save/unsave a notice for a user
 */
function toggleBookmark(mysqli $conn, int $userId, int $noticeId): array
{
    $checkSql = "SELECT bookmark_id FROM bookmarks WHERE user_id = ? AND notice_id = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("ii", $userId, $noticeId);
    $checkStmt->execute();
    $existing = $checkStmt->get_result()->fetch_assoc();

    if ($existing) {
        $delSql = "DELETE FROM bookmarks WHERE bookmark_id = ?";
        $delStmt = $conn->prepare($delSql);
        $delStmt->bind_param("i", $existing['bookmark_id']);
        $delStmt->execute();
        return ['status' => true, 'bookmarked' => false, 'message' => 'Bookmark removed.'];
    }

    $insSql = "INSERT INTO bookmarks (user_id, notice_id, created_at) VALUES (?, ?, NOW())";
    $insStmt = $conn->prepare($insSql);
    $insStmt->bind_param("ii", $userId, $noticeId);
    $insStmt->execute();
    return ['status' => true, 'bookmarked' => true, 'message' => 'Notice bookmarked.'];
}

/**
 * GET BOOKMARKS: Retrieve all notices saved by a specific user
 */
function getUserBookmarks(mysqli $conn, int $userId): array
{
    $sql = "SELECT n.*, COALESCE(c.name, 'General') AS category_name, c.color_code, b.created_at AS bookmarked_at
            FROM bookmarks b
            JOIN notices n ON b.notice_id = n.notice_id
            LEFT JOIN categories c ON n.category_id = c.category_id
            WHERE b.user_id = ?
            ORDER BY b.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

/**
 * AUDIT LOG: Record actions into audit_logs table
 */
function logAudit(mysqli $conn, int $userId, string $action, string $details): void
{
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $sql = "INSERT INTO audit_logs (user_id, action, details, ip_address, timestamp) 
            VALUES (?, ?, ?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $userId, $action, $details, $ipAddress);
    $stmt->execute();
}
