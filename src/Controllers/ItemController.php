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
        $colId = $_GET['id'] ?? 0;
        $userId = $_SESSION['user_id'] ?? null;
        
        try {
            $collection = $this->collectionService->getCollectionById($colId);
            
            $isOwner = ($userId && $userId == $collection->userId);
            $isShared = ($collection->isShared == 1);

            if ($isOwner && isset($_GET['toggle_shared'])) {
                $newStatus = $_GET['toggle_shared'] == '1' ? 1 : 0;
                
                $this->collectionService->toggleSharingStatus($colId, $userId, $newStatus);
                
                header("Location: items.php?id=$colId");
                exit;
            }

            if (!$isOwner && !$isShared) {
                header("Location: login.php");
                exit;
            }

            $addError = null;
            if ($isOwner && isset($_POST['add_item'])) {
                try {
                    $this->itemService->addItem($colId, $_POST, $_FILES['itemImage']);
                    header("Location: items.php?id=$colId");
                    exit;
                } catch (Exception $e) {
                    $addError = $e->getMessage();
                }
            }

            $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
            $paginationData = $this->itemService->getPaginatedItems($colId, $_GET, $page);

            return array_merge($paginationData, [
                'collection' => $collection,
                'isOwner' => $isOwner,
                'isShared' => $isShared,
                'colId' => $colId,
                'addError' => $addError
            ]);

        } catch (Exception $e) {
            die("Eroare aplicatie: " . $e->getMessage()); 
        }
    }
}