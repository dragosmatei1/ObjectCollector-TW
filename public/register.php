<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';
require_once '../src/Models/UserModel.php';
require_once '../src/Repositories/UserRepository.php';
require_once '../src/Services/AuthService.php';
require_once '../src/Controllers/AuthController.php';

$userRepo = new UserRepository($pdo);
$jwtService = new JWTService(JWT_SECRET);

$authService = new AuthService($userRepo, $jwtService);
$controller = new AuthController($authService);

$viewData = $controller->handleRegister();
extract($viewData);

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/register_view.php';