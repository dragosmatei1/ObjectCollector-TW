<?php
require_once '../config/config.php';
require_once '../src/Models/CategoryRankingModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/StatsController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$controller = new StatsController($itemService);

$viewData = $controller->show();
extract($viewData);

require '../src/Views/stats_view.php';