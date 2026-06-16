<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\AuthService;
use App\Database;

$db = Database::getConnection();

$username = 'admin';
$password = 'Admin123!';

// Usa AuthService::hashPassword() que implementa AuthInterface
// internamente llama a password_hash($password, PASSWORD_BCRYPT)
$hash = AuthService::hashPassword($password);

$stmt = $db->prepare("INSERT INTO usuarios (username, password) VALUES (:username, :password)");
$stmt->execute([':username' => $username, ':password' => $hash]);

echo "Usuario creado exitosamente.<br>";
echo "Usuario: " . $username . "<br>";
echo "Hash generado: " . $hash;