<?php

require_once '../config/config.php';
require_once '../src/Services/JWTService.php';

header('Content-Type: application/json; charset=utf-8');

$jwtService = new JWTService(JWT_SECRET);
$token = $_COOKIE['auth_token'] ?? $_GET['token'] ?? null;
$user = $token ? $jwtService->decodeToken($token) : null;

if (!$user) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Neautorizat']);
    exit;
}

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

switch ($action) {
    case 'collections':
        require_once '../src/Models/CollectionModel.php';
        require_once '../src/Models/ItemModel.php';
        require_once '../src/Repositories/CollectionRepository.php';
        require_once '../src/Repositories/ItemRepository.php';
        require_once '../src/Services/CollectionService.php';
        require_once '../src/Controllers/CollectionController.php';
        
        $cRepo = new CollectionRepository($pdo);
        $iRepo = new ItemRepository($pdo);
        $service = new CollectionService($cRepo, $iRepo);
        $controller = new CollectionController($service, $jwtService);
        
        if ($method === 'POST') {
            $controller->addApi();
        } elseif ($method === 'DELETE') {
            $controller->deleteApi();
        } else {
            $controller->listAllApi();
        }
        break;

    case 'items':
        require_once '../src/Models/CollectionModel.php';
        require_once '../src/Models/ItemModel.php';
        require_once '../src/Repositories/CollectionRepository.php';
        require_once '../src/Repositories/ItemRepository.php';
        require_once '../src/Services/CollectionService.php';
        require_once '../src/Services/ItemService.php';
        require_once '../src/Controllers/ItemController.php';
        
        $cRepo = new CollectionRepository($pdo);
        $iRepo = new ItemRepository($pdo);
        $cService = new CollectionService($cRepo, $iRepo);
        $iService = new ItemService($iRepo);
        $controller = new ItemController($iService, $cService, $jwtService);
        
        if ($method === 'POST') {
            if (isset($_POST['action']) && $_POST['action'] === 'toggle_sharing') {
                $controller->toggleSharingApi();
            } else {
                $controller->addApi();
            }
        } else {
            $controller->listApi();
        }
        break;

    case 'import':
        require_once '../src/Repositories/ItemRepository.php';
        require_once '../src/Services/ImportService.php';
        require_once '../src/Controllers/ImportController.php';
        
        $iRepo = new ItemRepository($pdo);
        $service = new ImportService($iRepo);
        $controller = new ImportController($service, $jwtService);
        
        $controller->handleImport();
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Endpoint negăsit']);
        break;
}