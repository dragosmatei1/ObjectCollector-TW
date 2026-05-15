<?php
require '../config/config.php';
require '../src/Repositories/UserRepository.php';
require '../src/Services/AuthService.php';
require '../src/Controllers/AuthController.php';

$userRepo = new UserRepository($pdo);
$authService = new AuthService($userRepo);
$controller = new AuthController($authService);

$controller->handleLogout();