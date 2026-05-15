<?php
require '../config/config.php';
require '../src/Repositories/ItemRepository.php';
require '../src/Services/ImportService.php';
require '../src/Controllers/ImportController.php';

$itemRepo = new ItemRepository($pdo);
$importService = new ImportService($itemRepo);
$controller = new ImportController($importService);

$controller->execute();