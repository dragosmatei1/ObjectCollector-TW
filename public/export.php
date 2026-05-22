<?php
require '../config/config.php';
require '../lib/fpdf.php';
require '../src/Models/ItemModel.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ExportService.php';
require '../src/Services/ItemService.php';
require '../src/Controllers/ExportController.php';

$itemRepo = new ItemRepository($pdo);
$exportService = new ExportService();
$itemService = new ItemService($itemRepo);
$controller = new ExportController($itemService, $exportService);

$controller->execute();