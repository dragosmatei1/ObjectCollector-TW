<?php
require_once '../config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}

require '../src/Views/index_view.php';