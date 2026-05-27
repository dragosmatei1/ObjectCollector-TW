<?php
class AdminService {
    private $adminRepo;
    private $collectionService;

    public function __construct($adminRepo, $collectionService) {
        $this->adminRepo = $adminRepo;
        $this->collectionService = $collectionService;
    }

    public function getDashboardData() {
        return [
            'stats' => $this->adminRepo->getGlobalStats(),
            'users' => $this->adminRepo->getAllUsers()
        ];
    }

    public function removeUser($userId) {
        $userCollections = $this->adminRepo->findAllCollectionsByUserId($userId);

        foreach ($userCollections as $col) {
            $this->collectionService->deleteCollectionCascade($col->id, $userId);
        }

        return $this->adminRepo->deleteUser($userId);
    }
}

