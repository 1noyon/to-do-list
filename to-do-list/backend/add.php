<?php
require 'db.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$task = trim($_POST['task'] ?? '');
if ($task === '') {
    http_response_code(400);
    echo json_encode(['error' => 'Empty task']);
    exit;
}

$user_id = $_SESSION['user_id'];
if ($stmt = $mysqli->prepare('INSERT INTO tasks (user_id, task) VALUES (?, ?)')) {
    $stmt->bind_param('is', $user_id, $task);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'id' => $stmt->insert_id]);
    } else {
        http_response_code(500);
        echo json_encode(['error' => 'Insert failed']);
    }
    $stmt->close();
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Prepare failed']);
}
$mysqli->close();
?>