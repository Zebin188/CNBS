<?php
header('Content-Type: application/json');
require_once '../config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$noticeId = intval($data['notice_id'] ?? 0);

if ($noticeId > 0) {
    $update = $conn->prepare("UPDATE notices SET views = views + 1 WHERE notice_id = ?");
    $update->bind_param("i", $noticeId);
    $update->execute();

    $select = $conn->prepare("SELECT views FROM notices WHERE notice_id = ?");
    $select->bind_param("i", $noticeId);
    $select->execute();
    $row = $select->get_result()->fetch_assoc();

    echo json_encode(['status' => 'success', 'views' => $row['views']]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid notice ID']);
}
