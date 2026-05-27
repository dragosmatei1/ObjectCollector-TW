<?php
require_once '../config/config.php';
require_once '../src/Services/JWTService.php';

$token = $_COOKIE['auth_token'] ?? null;

if (!$token) {
    header('Location: login.php');
    exit;
}

$jwtService = new JWTService(JWT_SECRET);
$user = $jwtService->decodeToken($token);

if (!$user) {
    setcookie("auth_token", "", time() - 3600, "/");
    header('Location: login.php');
    exit;
}

header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; object-src 'none';");

require '../src/Views/index_view.php';