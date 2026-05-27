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

        if (isset($_GET['delete_user'])) {
            $this->adminService->removeUser($_GET['delete_user']);
            header('Location: admin.php');
            exit;
        }

        return $this->adminService->getDashboardData();
    }
}