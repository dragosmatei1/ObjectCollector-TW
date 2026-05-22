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
require_once '../src/Services/ItemService.php';

$collectionRepo = new CollectionRepository($pdo);
$itemRepo = new ItemRepository($pdo);

$collectionService = new CollectionService($collectionRepo, $itemRepo);
$itemService = new ItemService($itemRepo); 

$userId = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_sharing') {
        $colId = (int)($_POST['collectionId'] ?? 0);
        $newStatus = (int)($_POST['isShared'] ?? 0);
        
        try {
            $collectionService->toggleSharingStatus($colId, $userId, $newStatus);
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true, 'isShared' => $newStatus]);
            exit;
        } catch (Exception $e) {
            header('HTTP/1.1 400 Bad Request');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            exit;
        }
    }
    
    $colId = (int)($_POST['collectionId'] ?? 0);
    
    try {
        $collection = $collectionService->getCollectionById($colId);
        if ($collection->userId != $userId) {
            header('HTTP/1.1 403 Forbidden');
            echo json_encode(['success' => false, 'message' => 'Doar proprietarul poate adăuga obiecte în această colecție.']);
            exit;
        }

        $itemService->addItem($colId, $_POST, $_FILES['itemImage'] ?? []);
        
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true]);
        exit;
    } catch (Exception $e) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        exit;
    }
}

$colId = (int)($_GET['id'] ?? 0);
$page = (int)($_GET['page'] ?? 1);

try {
    $collection = $collectionService->getCollectionById($colId);
    $isOwner = ($userId == $collection->userId);
    $isShared = ($collection->isShared == 1);

    if (!$isOwner && !$isShared) {
        header('HTTP/1.1 403 Forbidden');
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'Acces refuzat. Această colecție este privată.']);
        exit;
    }

    $filters = [
        'name'      => $_GET['name'] ?? '',
        'category'  => $_GET['category'] ?? '',
        'country'   => $_GET['country'] ?? '',
        'period'    => $_GET['period'] ?? '',
        'min_price' => $_GET['min_price'] ?? '',
        'max_price' => $_GET['max_price'] ?? '',
        'eticheta'  => $_GET['eticheta'] ?? ''
    ];

    $data = $itemService->getPaginatedItems($colId, $filters, $page);
    $items = $data['items'] ?? [];

    $cleanItems = [];
    if (is_array($items) || is_iterable($items)) {
        foreach ($items as $item) {
            $cleanItems[] = [
                'itemId'           => $item->itemId,
                'collectionId'     => $item->collectionId,
                'itemName'         => $item->itemName,
                'itemCategory'     => $item->itemCategory,
                'marketValue'      => $item->marketValue,
                'originCountry'    => $item->originCountry,
                'usagePeriod'      => $item->usagePeriod,
                'itemHistory'      => $item->itemHistory,
                'hasOriginalLabel' => $item->hasOriginalLabel,
                'itemImagePath'    => $item->itemImagePath
            ];
        }
    }

    $response = [
        'items'       => $cleanItems,
        'currentPage' => (int)($data['currentPage'] ?? 1),
        'totalPages'  => (int)($data['totalPages'] ?? 1)
    ];

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($response);
    exit;

} catch (Exception $e) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}