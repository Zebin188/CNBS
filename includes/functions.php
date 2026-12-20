<?php
declare(strict_types=1);

function createNotice(mysqli $conn, string $title, string $content, int $categoryId, string $priority, int $userId, string $expiryDate): array {
    if (empty(trim($title)) || empty(trim($content)) || !in_array($priority, ['High', 'Medium', 'Low'], true) || strtotime($expiryDate) <= time()) {
        return ['status' => false, 'message' => 'Invalid inputs.'];
    }
    $stmt = $conn->prepare("INSERT INTO notices (title, content, category_id, priority, user_id, expiry_date, views, created_at) VALUES (?, ?, ?, ?, ?, ?, 0, NOW())");
    $stmt->bind_param("ssisis", $title, $content, $categoryId, $priority, $userId, $expiryDate);
    return $stmt->execute() ? ['status' => true, 'message' => 'Notice created.', 'notice_id' => $stmt->insert_id] : ['status' => false, 'message' => 'Database error.'];
}

function getActiveNotices(mysqli $conn, ?int $categoryId = null): array {
    $sql = "SELECT n.*, c.name AS category_name, c.color_code, u.username AS author_name FROM notices n JOIN categories c ON n.category_id = c.category_id JOIN users u ON n.user_id = u.user_id WHERE n.expiry_date > NOW()";
    if ($categoryId !== null) $sql .= " AND n.category_id = ?";
    $sql .= " ORDER BY FIELD(n.priority, 'High', 'Medium', 'Low'), n.created_at DESC";
    $stmt = $conn->prepare($sql);
    if ($categoryId !== null) $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function getNoticeById(mysqli $conn, int $noticeId): ?array {
    $stmt = $conn->prepare("SELECT n.*, c.name AS category_name, c.color_code, u.username AS author_name FROM notices n JOIN categories c ON n.category_id = c.category_id JOIN users u ON n.user_id = u.user_id WHERE n.notice_id = ?");
    $stmt->bind_param("i", $noticeId);
    $stmt->execute();
    return $stmt->get_result()->fetch_assoc() ?: null;
}

function updateNotice(mysqli $conn, int $noticeId, string $title, string $content, int $categoryId, string $priority, string $expiryDate, int $currentUserId, string $currentUserRole): array {
    $stmt = $conn->prepare("SELECT user_id FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $noticeId);
    $stmt->execute();
    $notice = $stmt->get_result()->fetch_assoc();
    if (!$notice || !($notice['user_id'] === $currentUserId || in_array($currentUserRole, ['Administrator', 'Community Manager'], true))) {
        return ['status' => false, 'message' => 'Unauthorized.'];
    }
    $stmt = $conn->prepare("UPDATE notices SET title = ?, content = ?, category_id = ?, priority = ?, expiry_date = ? WHERE notice_id = ?");
    $stmt->bind_param("ssissi", $title, $content, $categoryId, $priority, $expiryDate, $noticeId);
    return $stmt->execute() ? ['status' => true, 'message' => 'Notice updated.'] : ['status' => false, 'message' => 'Update failed.'];
}

function deleteNotice(mysqli $conn, int $noticeId, int $currentUserId, string $currentUserRole): array {
    $stmt = $conn->prepare("SELECT user_id FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $noticeId);
    $stmt->execute();
    $notice = $stmt->get_result()->fetch_assoc();
    if (!$notice || !($notice['user_id'] === $currentUserId || in_array($currentUserRole, ['Administrator', 'Community Manager'], true))) {
        return ['status' => false, 'message' => 'Unauthorized.'];
    }
    $stmt = $conn->prepare("DELETE FROM notices WHERE notice_id = ?");
    $stmt->bind_param("i", $noticeId);
    return $stmt->execute() ? ['status' => true, 'message' => 'Notice deleted.'] : ['status' => false, 'message' => 'Delete failed.'];
}

function getAllCategories(mysqli $conn): array {
    return $conn->query("SELECT * FROM categories ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);
}

function toggleBookmark(mysqli $conn, int $userId, int $noticeId): array {
    $stmt = $conn->prepare("SELECT bookmark_id FROM bookmarks WHERE user_id = ? AND notice_id = ?");
    $stmt->bind_param("ii", $userId, $noticeId);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    if ($existing) {
        $stmt = $conn->prepare("DELETE FROM bookmarks WHERE bookmark_id = ?");
        $stmt->bind_param("i", $existing['bookmark_id']);
        $stmt->execute();
        return ['status' => true, 'bookmarked' => false, 'message' => 'Bookmark removed.'];
    }
    $stmt = $conn->prepare("INSERT INTO bookmarks (user_id, notice_id, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $userId, $noticeId);
    $stmt->execute();
    return ['status' => true, 'bookmarked' => true, 'message' => 'Notice bookmarked.'];
}

function getUserBookmarks(mysqli $conn, int $userId): array {
    $stmt = $conn->prepare("SELECT n.*, c.name AS category_name, c.color_code, b.created_at AS bookmarked_at FROM bookmarks b JOIN notices n ON b.notice_id = n.notice_id JOIN categories c ON n.category_id = c.category_id WHERE b.user_id = ? ORDER BY b.created_at DESC");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
}

function logAudit(mysqli $conn, int $userId, string $action, string $details): void {
    $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    $stmt = $conn->prepare("INSERT INTO audit_logs (user_id, action, details, ip_address, timestamp) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param("isss", $userId, $action, $details, $ipAddress);
    $stmt->execute();
}
