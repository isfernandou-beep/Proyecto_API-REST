<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\AuthService;
use App\Database;

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Solo se acepta POST']);
    exit;
}

$body = json_decode(file_get_contents('php://input'), true);
$username = $body['username'] ?? '';
$password = $body['password'] ?? '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(['error' => 'username y password son requeridos']);
    exit;
}

$db = Database::getConnection();
$stmt = $db->prepare("SELECT id, username, password FROM usuarios WHERE username = :username");
$stmt->execute([':username' => $username]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Credenciales incorrectas']);
    exit;
}

$token = AuthService::generateToken($user['id'], $user['username']);
echo json_encode([
    'success' => true,
    'token' => $token,
    'expires_in' => JWT_EXPIRATION
]);