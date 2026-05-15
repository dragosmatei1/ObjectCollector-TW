<?php
require '../config/config.php';
require '../src/Repositories/CollectionRepository.php';
require '../src/Models/CollectionModel.php';
require '../src/Services/CollectionService.php';
require '../src/Controllers/CollectionController.php';

$collectionRepo = new CollectionRepository($pdo);
$collectionService = new CollectionService($collectionRepo, $pdo);
$controller = new CollectionController($collectionService);

$viewData = $controller->index();

extract($viewData);

require '../src/Views/index_view.php';