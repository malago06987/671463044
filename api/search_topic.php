<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conn.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';

try {
    if ($q === '') {
        $stmt = $conn->prepare("SELECT topic_id, topic_title, speaker, event_date, image_banner FROM topics ORDER BY event_date DESC");
        $stmt->execute();
    } else {
        $like = "%$q%";
        $stmt = $conn->prepare("SELECT topic_id, topic_title, speaker, event_date, image_banner FROM topics WHERE topic_title LIKE ? OR speaker LIKE ? ORDER BY event_date DESC");
        $stmt->execute([$like, $like]);
    }
    $rows = $stmt->fetchAll();
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
