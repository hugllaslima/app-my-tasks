<?php
require_once __DIR__ . '/../config/bootstrap.php';

use App\Controllers\TaskController;

// Roteamento simples
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

$controller = new TaskController();

switch ($uri) {
    case '/':
    case '/tasks':
        if ($method === 'GET') {
            $controller->index();
        } elseif ($method === 'POST') {
            $controller->store();
        }
        break;
    
    case '/tasks/create':
        if ($method === 'GET') {
            $controller->create();
        }
        break;
    
    case (preg_match('/^\/tasks\/(\d+)\/edit$/', $uri, $matches) ? true : false):
        if ($method === 'GET') {
            $controller->edit($matches[1]);
        }
        break;
    
    case (preg_match('/^\/tasks\/(\d+)$/', $uri, $matches) ? true : false):
        if ($method === 'POST') {
            $controller->update($matches[1]);
        } elseif ($method === 'DELETE') {
            $controller->delete($matches[1]);
        }
        break;
    
    default:
        http_response_code(404);
        echo "Página não encontrada";
        break;
}