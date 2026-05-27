<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Models/CollectionModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Services/CollectionService.php';
require_once '../src/Controllers/ItemDetailController.php';

$itemRepo = new ItemRepository($pdo);
$collectionRepo = new CollectionRepository($pdo);

$itemService = new ItemService($itemRepo);
$collectionService = new CollectionService($collectionRepo, $itemRepo);
$jwtService = new JWTService(JWT_SECRET);

$controller = new ItemDetailController($itemService, $collectionService, $jwtService);

$viewData = $controller->show();
extract($viewData);

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/item_detail_view.php';