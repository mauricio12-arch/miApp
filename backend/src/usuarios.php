<?php
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/UsuarioService.php';

$service = new UsuarioService($pdo);
$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $row = $service->obtenerPorId((int)$_GET['id']);
            if (!$row) {
                http_response_code(404);
                echo json_encode(['error' => 'Usuario no encontrado']);
                exit;
            }
            echo json_encode($row);
        } else {
            echo json_encode($service->listar());
        }
        break;

    case 'POST':
        foreach (['nombre', 'apePaterno', 'apeMaterno', 'user', 'password'] as $f) {
            if (empty($input[$f])) {
                http_response_code(400);
                echo json_encode(['error' => "Falta {$f}"]);
                exit;
            }
        }
        $id = $service->crear($input);
        http_response_code(201);
        echo json_encode(['id' => $id, 'message' => 'Usuario registrado']);
        break;

    case 'PUT':
        if (empty($input['id'])) {
            http_response_code(400);
            echo json_encode(['error' => 'Falta id']);
            exit;
        }
        $updated = $service->actualizar($input);
        echo json_encode(['updated' => $updated]);
        break;

    case 'DELETE':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (int)($input['id'] ?? 0);
        if ($id <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID invalido']);
            exit;
        }
        $deleted = $service->eliminar($id);
        echo json_encode(['deleted' => $deleted]);
        break;

    default:
        http_response_code(405);
        echo json_encode(['error' => 'Metodo no permitido']);
        break;
}