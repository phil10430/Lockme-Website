<?php
require_once __DIR__ . '/../includes/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['loggedin']) || empty($_SESSION['id'])) {
    http_response_code(401);
    echo json_encode(['avatar_url' => null]);
    exit;
}

$stmt = $pdo->prepare('SELECT avatar_path FROM user_details WHERE user_id = ?');
$stmt->execute([(int) $_SESSION['id']]);
$path = (string) ($stmt->fetchColumn() ?: '');

echo json_encode([
    'username'   => (string) ($_SESSION['username'] ?? ''),
    'avatar_url' => $path !== '' ? 'https://lockmebox.com/' . ltrim($path, '/') : null,
]);