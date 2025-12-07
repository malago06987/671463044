<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../conn.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$topic_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($topic_id <= 0) { echo json_encode([]); exit; }

try {
    if ($q === '') {
        $stmt = $conn->prepare("SELECT t.fullname, f.faculty_name, t.phone, t.email FROM training t LEFT JOIN faculty f ON t.faculty_id = f.faculty_id WHERE t.topic_id = ? ORDER BY t.created_at DESC");
        $stmt->execute([$topic_id]);
    } else {
        $like = "%$q%";
        $stmt = $conn->prepare("SELECT t.fullname, f.faculty_name, t.phone, t.email FROM training t LEFT JOIN faculty f ON t.faculty_id = f.faculty_id WHERE t.topic_id = ? AND t.fullname LIKE ? ORDER BY t.created_at DESC");
        $stmt->execute([$topic_id, $like]);
    }
    $rows = $stmt->fetchAll();
    echo json_encode($rows, JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
?>
