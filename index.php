<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/vendor/autoload.php';

use App\AuthService;
use App\ProductController;

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$tokenData = AuthService::validateToken();

$body = json_decode(file_get_contents('php://input'), true) ?? [];

$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$controller = new ProductController();

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        $controller->getAll();
        break;

    case 'POST':
        $controller->create($body);
        break;

    case 'PUT':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Se requiere ?id=X en la URL']);
            break;
        }
        $controller->update($id, $body);
        break;

    case 'DELETE':
        if (!$id) {
            http_response_code(400);
            echo json_encode(['error' => 'Se requiere ?id=X en la URL']);
            break;
        }
        $controller->delete($id);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Método no permitido']);
}