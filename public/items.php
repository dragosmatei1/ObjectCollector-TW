<?php
require '../config/config.php';
require '../src/Models/CollectionModel.php';
require '../src/Models/ItemModel.php';
require '../src/Repositories/CollectionRepository.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ItemService.php';
require '../src/Services/CollectionService.php';
require '../src/Controllers/ItemController.php';

$collectionRepo = new CollectionRepository($pdo);
$itemRepo = new ItemRepository($pdo);

$itemService = new ItemService($itemRepo);
$collectionService = new CollectionService($collectionRepo, $itemRepo);

$controller = new ItemController($itemService, $collectionService);

$viewData = $controller->index();
extract($viewData);

require '../src/Views/items_view.php';