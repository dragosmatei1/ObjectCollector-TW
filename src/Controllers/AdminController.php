<?php
class AdminController {
    private $adminService;

    public function __construct($adminService) {
        $this->adminService = $adminService;
    }

    public function index() {
        if (empty($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
            header("HTTP/1.1 403 Forbidden");
            die("Acces restricționat! Doar contul 'admin' are acces în acest panou.");
        }

        return $this->adminService->getDashboardData();
    }
}