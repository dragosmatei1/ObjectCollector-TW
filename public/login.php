<?php
require '../config/config.php';
require '../src/Models/UserModel.php';
require '../src/Repositories/UserRepository.php';
require '../src/Services/AuthService.php';
require '../src/Controllers/AuthController.php';

$userRepo = new UserRepository($pdo);
$authService = new AuthService($userRepo);
$controller = new AuthController($authService);

$viewData = $controller->handleLogin();
extract($viewData);

require '../src/Views/login_view.php';