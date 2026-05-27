<?php
require_once '../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../src/Repositories/AdminRepository.php';
require_once '../src/Services/AdminService.php';
require_once '../src/Controllers/AdminController.php';

$adminRepo = new AdminRepository($pdo);
$adminService = new AdminService($adminRepo);
$controller = new AdminController($adminService);

$stats = $controller->index();

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/admin_view.php';