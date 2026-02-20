<?php
header('Content-Type: application/json; charset=utf-8');
require 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm'] ?? '';

if (!$email || strlen($password) < 6 || $password !== $confirm) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

// Check existing
if ($stmt = $mysqli->prepare('SELECT id FROM users WHERE email = ?')) {
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'Email already registered']);
        exit;
    }
    $stmt->close();
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($stmt = $mysqli->prepare('INSERT INTO users (email, password) VALUES (?, ?)')) {
    $stmt->bind_param('ss', $email, $hash);
    if ($stmt->execute()) {
        $_SESSION['user_id'] = $mysqli->insert_id;
        $_SESSION['email'] = $email;
        echo json_encode(['success' => true]);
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