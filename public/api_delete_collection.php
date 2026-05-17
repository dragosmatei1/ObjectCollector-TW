<?php
require_once '../config/config.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Neautorizat']);
    exit;
}

require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Models/CollectionModel.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Services/CollectionService.php';

try {
    $collectionRepo = new CollectionRepository($pdo);
    $itemRepo = new ItemRepository($pdo);
    $collectionService = new CollectionService($collectionRepo, $itemRepo);

    $userId = $_SESSION['user_id'];
    $colId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

    if ($colId > 0) {
        $collectionService->deleteCollectionCascade($colId, $userId);
        echo json_encode(['success' => true]);
        exit;
    }
    
    echo json_encode(['success' => false, 'message' => 'ID-ul colecției este invalid.']);
    exit;

} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['success' => false, 'message' => 'Eroare: ' . $e->getMessage()]);
    exit;
}