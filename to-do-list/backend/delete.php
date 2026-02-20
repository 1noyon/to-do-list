<?php
require 'db.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$task_id = intval($_POST['id'] ?? 0);
if ($task_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid id']);
    exit;
}

$user_id = $_SESSION['user_id'];
if ($stmt = $mysqli->prepare('DELETE FROM tasks WHERE id = ? AND user_id = ?')) {
    $stmt->bind_param('ii', $task_id, $user_id);
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo json_encode(['success' => true]);
        } else {
            http_response_code(404);
            echo json_encode(['error' => 'Not found']);
        }
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Delete failed']);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
}
$mysqli->close();
?>