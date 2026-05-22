<?php

class ItemDetailController {
    private $itemService;
    private $collectionService;

    public function __construct($itemService, $collectionService) {
        $this->itemService = $itemService;
        $this->collectionService = $collectionService;
    }

    public function show() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }
        $userId = $_SESSION['user_id'];

        $itemId = $_GET['id'] ?? null;
        if (!$itemId) {
            header("Location: index.php");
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
            header("Location: index.php?error=Acces_Interzis");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
            if (!$isOwner) die("Eroare: Nu ai dreptul să editezi acest obiect!");
            
            $this->itemService->editItem($itemId, $_POST, $_FILES['itemImage']);
            header("Location: item_detail.php?id=$itemId");
            exit;
        }

        if (isset($_GET['delete']) && $_GET['delete'] == '1') {
            if (!$isOwner) die("Eroare: Nu ai dreptul să ștergi acest obiect!");

            $collectionId = $this->itemService->deleteItem($itemId);
            if ($collectionId) {
                header("Location: items.php?id=" . $collectionId);
            } else {
                header("Location: index.php");
            }
            exit;
        }

        return [
            'item' => $item,
            'isOwner' => $isOwner,
            'itemId' => $itemId,
            'editMode' => isset($_GET['edit']),
            'page' => $_GET['page'] ?? 1
        ];
    }
}