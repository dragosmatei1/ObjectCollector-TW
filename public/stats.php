<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Models/CategoryRankingModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/StatsController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$jwtService = new JWTService(JWT_SECRET);

$controller = new StatsController($itemService, $jwtService);

$viewData = $controller->show();
extract($viewData);

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/stats_view.php';