<?php
class AdminController {
    private $adminService;
    private $jwtService;

    public function __construct($adminService, $jwtService) {
        $this->adminService = $adminService;
        $this->jwtService = $jwtService;
    }

    private function getAuthUser() {
        $token = $_COOKIE['auth_token'] ?? null;
        if (!$token) return null;
        return $this->jwtService->decodeToken($token);
    }

    public function index() {
        $user = $this->getAuthUser();

        if (!$user || ($user['role'] ?? '') !== 'admin') {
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