<?php
declare(strict_types=1);

require __DIR__ . '/../src/Database.php';
require __DIR__ . '/../src/Http.php';
require __DIR__ . '/../src/Router.php';
require __DIR__ . '/../src/TareaController.php';

use App\{Database, Http, HttpException, Router, TareaController};

// CORS (ajustá el origen en producción)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

try {
    $tareas = new TareaController(Database::connection());
    $router = new Router();

    $router->add('GET', '/', fn() => Http::json([
        'api' => 'API de Tareas',
        'version' => '1.0',
        'endpoints' => [
            'GET /tareas', 'GET /tareas/{id}', 'POST /tareas',
            'PUT /tareas/{id}', 'PATCH /tareas/{id}', 'DELETE /tareas/{id}',
        ],
    ]));
    $router->add('GET',    '/tareas',      [$tareas, 'index']);
    $router->add('POST',   '/tareas',      [$tareas, 'store']);
    $router->add('GET',    '/tareas/{id}', [$tareas, 'show']);
    $router->add('PUT',    '/tareas/{id}', [$tareas, 'update']);
    $router->add('PATCH',  '/tareas/{id}', [$tareas, 'update']);
    $router->add('DELETE', '/tareas/{id}', [$tareas, 'destroy']);

    $router->dispatch($method, $path);
} catch (HttpException $e) {
    $body = ['error' => $e->getMessage()];
    if ($e->details) {
        $body['detalles'] = $e->details;
    }
    Http::json($body, $e->getCode());
} catch (Throwable $e) {
    error_log((string) $e);
    Http::json(['error' => 'Error interno del servidor'], 500);
}
