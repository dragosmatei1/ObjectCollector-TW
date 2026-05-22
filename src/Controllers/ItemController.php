<?php

class ItemController {
    private $itemService;
    private $collectionService;

    public function __construct($itemService, $collectionService) {
        $this->itemService = $itemService;
        $this->collectionService = $collectionService;
    }

    public function index() {
        if (empty($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }

        $colId = (int)($_GET['id'] ?? 0);
        $userId = $_SESSION['user_id'];
        
        try {
            $collection = $this->collectionService->getCollectionById($colId);
            
            $isOwner = ($userId == $collection->userId);
            $isShared = ($collection->isShared == 1);

            if (!$isOwner && !$isShared) {
                header("Location: login.php");
                exit;
            }

            return [
                'collection' => $collection,
                'isOwner' => $isOwner,
                'isShared' => $isShared,
                'colId' => $colId
            ];

        } catch (Exception $e) {
            die("Eroare aplicație: " . $e->getMessage()); 
        }
    }
}