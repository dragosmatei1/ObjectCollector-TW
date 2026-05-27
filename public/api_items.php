<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';

require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Models/CollectionModel.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Services/CollectionService.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/ItemController.php';

$collectionRepo = new CollectionRepository($pdo);
$itemRepo = new ItemRepository($pdo);

$collectionService = new CollectionService($collectionRepo, $itemRepo);
$itemService = new ItemService($itemRepo); 
$jwtService = new JWTService(JWT_SECRET);

$controller = new ItemController($itemService, $collectionService, $jwtService);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'toggle_sharing') {
        $controller->toggleSharingApi();
    } else {
        $controller->addApi();
    }
} else {
    $controller->listApi();
}