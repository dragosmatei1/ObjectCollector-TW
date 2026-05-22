<?php
require_once '../config/config.php';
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

$controller = new ItemController($itemService, $collectionService);

$viewData = $controller->index();
extract($viewData);

require '../src/Views/items_view.php';