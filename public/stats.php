<?php
require '../config/config.php';
require '../src/Models/CategoryRankingModel.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ItemService.php';
require '../src/Controllers/StatsController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$controller = new StatsController($itemService);

$viewData = $controller->show();
extract($viewData);

require '../src/Views/stats_view.php';