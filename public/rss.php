<?php
require_once '../config/config.php';
require_once '../src/Models/CategoryRankingModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/RssController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$controller = new RssController($itemService);

$viewData = $controller->outputFeed();
extract($viewData);

require '../src/Views/rss_view.php';