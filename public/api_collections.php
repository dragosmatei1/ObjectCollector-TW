<?php
require_once '../config/config.php';

if (empty($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $name = $_POST['name'] ?? '';
    $desc = $_POST['desc'] ?? '';

    if (empty($name)) {
        echo json_encode(['success' => false, 'message' => 'Numele este obligatoriu']);
        exit;
    }

    $collectionService->addCollection($userId, $name, $desc);
    echo json_encode(['success' => true]);
    exit;
}

$controller->listAllApi();