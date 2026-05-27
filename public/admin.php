<?php
require_once '../config/config.php';

require_once '../src/Repositories/AdminRepository.php';
require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Repositories/CollectionRepository.php';
require_once '../src/Services/AdminService.php';
require_once '../src/Services/CollectionService.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Controllers/AdminController.php';

$jwtService = new JWTService(JWT_SECRET);

$token = $_COOKIE['auth_token'] ?? null;
$user = $token ? $jwtService->decodeToken($token) : null;

if (!$user || $user['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}

$adminRepo = new AdminRepository($pdo);
$itemRepo = new ItemRepository($pdo);
$collectionRepo = new CollectionRepository($pdo);
$collectionService = new CollectionService($collectionRepo, $itemRepo);
$adminService = new AdminService($adminRepo, $collectionService);

$controller = new AdminController($adminService, $jwtService);
$stats = $controller->index();

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/admin_view.php';