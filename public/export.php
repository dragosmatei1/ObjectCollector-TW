<?php
require '../config/config.php';
require '../lib/fpdf.php';
require '../src/Models/ItemModel.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ExportService.php';
require '../src/Controllers/ExportController.php';

$itemRepo = new ItemRepository($pdo);
$exportService = new ExportService();
$controller = new ExportController($itemRepo, $exportService);

$controller->execute();