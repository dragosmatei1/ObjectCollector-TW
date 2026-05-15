<?php
require '../config/config.php';
require '../src/Models/CategoryRankingModel.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ItemService.php';
require '../src/Controllers/RssController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$controller = new RssController($itemService);

$viewData = $controller->outputFeed();
extract($viewData);

require '../src/Views/rss_view.php';