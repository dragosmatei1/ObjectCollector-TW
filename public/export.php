<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../lib/fpdf.php';
require_once '../src/Models/ItemModel.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ExportService.php';
require_once '../src/Services/ItemService.php';
require_once '../src/Controllers/ExportController.php';

$itemRepo = new ItemRepository($pdo);
$exportService = new ExportService();
$itemService = new ItemService($itemRepo);
$jwtService = new JWTService(JWT_SECRET);

$controller = new ExportController($itemService, $exportService, $jwtService);

$controller->execute();