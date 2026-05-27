<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';

header('Content-Type: application/json; charset=utf-8');

$jwtService = new JWTService(JWT_SECRET);
$token = $_COOKIE['auth_token'] ?? null;
$user = $token ? $jwtService->decodeToken($token) : null;

if (!$user) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Neautorizat']);
    exit;
}

require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ImportService.php';
require_once '../src/Controllers/ImportController.php';

$itemRepo = new ItemRepository($pdo);
$importService = new ImportService($itemRepo);

$importController = new ImportController($importService, $jwtService);

$importController->handleImport();