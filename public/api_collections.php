<?php
require_once '../config/config.php';

if (empty($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['error' => 'Neautorizat']);
    exit;
}

require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Models/CollectionModel.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Services/CollectionService.php';
require_once '../src/Controllers/CollectionController.php';

$collectionRepo = new CollectionRepository($pdo);
$itemRepo = new ItemRepository($pdo);
$collectionService = new CollectionService($collectionRepo, $itemRepo);

$controller = new CollectionController($collectionService);

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    $controller->addApi();
} elseif ($method === 'DELETE') {
    $controller->deleteApi();
} else {
    $controller->listAllApi();
}