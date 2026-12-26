<?php
header('Content-Type: application/json');
session_start();
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$noticeId = intval($data['notice_id'] ?? 0);
$content  = trim($data['comment'] ?? '');
$userId   = $_SESSION['user_id'] ?? 2; // Defaults to ali_student (user_id = 2) for testing

if ($noticeId <= 0 || empty($content)) {
    echo json_encode(['status' => 'error', 'message' => 'Comment cannot be empty']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO comments (notice_id, user_id, content, status) VALUES (?, ?, ?, 'approved')");
$stmt->bind_param("iis", $noticeId, $userId, $content);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'comment' => [
            'comment_id' => $stmt->insert_id,
            'text' => htmlspecialchars($content),
            'created_at' => date('Y-m-d H:i:s')
        ]
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error']);
}
