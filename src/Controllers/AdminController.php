<?php
class AdminController {
    private $adminService;

    public function __construct($adminService) {
        $this->adminService = $adminService;
    }

    public function index() {
        if (empty($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            header('Location: index.php');
            exit;
        }

        return $this->adminService->getDashboardData();
    }
}