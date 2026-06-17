<?php

class ItemDetailController {
    private $itemService;
    private $collectionService;
    private $jwtService;

    public function __construct($itemService, $collectionService, $jwtService) {
        $this->itemService = $itemService;
        $this->collectionService = $collectionService;
        $this->jwtService = $jwtService;
    }

    public function show() {
        $token = $_COOKIE['auth_token'] ?? null;
        $user = $token ? $this->jwtService->decodeToken($token) : null;
        
        if (!$user) {
            header("Location: login");
            exit;
        }
        
        $userId = $user['userId'];
        $itemId = $_GET['id'] ?? null;
        
        if (!$itemId) {
            header("Location: index");
            exit;
        }

        $item = $this->itemService->getItemDetails($itemId);
        if (!$item) {
            die("Obiectul nu a fost găsit.");
        }

        $collection = $this->collectionService->getCollectionById($item->collectionId);
        $isOwner = ($userId == $collection->userId);
        $isShared = ($collection->isShared == 1);

        if (!$isOwner && !$isShared) {
            header("Location: index?error=Acces_Interzis");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
            if (!$isOwner) die("Eroare: Nu ai dreptul să editezi acest obiect!");
            
            $this->itemService->editItem($itemId, $_POST, $_FILES['itemImage']);
            header("Location: item_detail?id=$itemId");
            exit;
        }

        if (isset($_GET['delete']) && $_GET['delete'] == '1') {
            if (!$isOwner) die("Eroare: Nu ai dreptul să ștergi acest obiect!");

            $collectionId = $this->itemService->deleteItem($itemId);
            if ($collectionId) {
                header("Location: items?id=" . $collectionId);
            } else {
                header("Location: index");
            }
            exit;
        }

        return [
            'item' => $item,
            'isOwner' => $isOwner,
            'itemId' => $itemId,
            'editMode' => isset($_GET['edit']),
            'page' => $_GET['page'] ?? 1,
            'user' => $user
        ];
    }
}