<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Models/CategoryRankingModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/RssController.php';

$itemRepo = new ItemRepository($pdo);
$itemService = new ItemService($itemRepo);
$jwtService = new JWTService(JWT_SECRET);

$controller = new RssController($itemService, $jwtService);

$viewData = $controller->outputFeed();
extract($viewData);

require '../src/Views/rss_view.php';