<?php
require '../config/config.php';
require '../src/Models/ItemModel.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ItemService.php';
require '../src/Controllers/ItemDetailController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$controller = new ItemDetailController($itemService);

$viewData = $controller->show();
extract($viewData);

require '../src/Views/item_detail_view.php';