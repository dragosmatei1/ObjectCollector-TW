<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Models/CollectionModel.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Services/CollectionService.php';
require_once '../src/Controllers/ItemController.php';

$collectionRepo = new CollectionRepository($pdo);
$itemRepo = new ItemRepository($pdo);

$itemService = new ItemService($itemRepo);
$collectionService = new CollectionService($collectionRepo, $itemRepo);
$jwtService = new JWTService(JWT_SECRET);

$controller = new ItemController($itemService, $collectionService, $jwtService);

$viewData = $controller->index();
extract($viewData);

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/items_view.php';