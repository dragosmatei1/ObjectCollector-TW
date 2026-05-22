<?php
require_once '../config/config.php';
require_once '../src/Repositories/UserRepository.php';
require_once '../src/Services/AuthService.php';
require_once '../src/Controllers/AuthController.php';

$userRepo = new UserRepository($pdo);
$authService = new AuthService($userRepo);
$controller = new AuthController($authService);

$controller->handleLogout();