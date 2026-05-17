<?php
class AdminService {
    private $adminRepo;

    public function __construct($adminRepo) {
        $this->adminRepo = $adminRepo;
    }

    public function getDashboardData() {
        return $this->adminRepo->getGlobalStats();
    }
}