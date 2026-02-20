<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
require 'auth.php';

// Accept GET (frontend) or POST
if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$user_id = $_SESSION['user_id'];
if ($stmt = $mysqli->prepare('SELECT id, task, created_at FROM tasks WHERE user_id = ? ORDER BY created_at DESC')) {
    $stmt->bind_param('i', $user_id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $tasks = $result->fetch_all(MYSQLI_ASSOC);
        echo json_encode(['tasks' => $tasks]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Query failed']);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
}

$mysqli->close();
?>