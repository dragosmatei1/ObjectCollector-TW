<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Repositories/UserRepository.php';
require_once '../src/Services/AuthService.php';
require_once '../src/Controllers/AuthController.php';

$userRepo = new UserRepository($pdo);
$jwtService = new JWTService(JWT_SECRET);

$authService = new AuthService($userRepo, $jwtService);
$controller = new AuthController($authService);

$controller->handleLogout();