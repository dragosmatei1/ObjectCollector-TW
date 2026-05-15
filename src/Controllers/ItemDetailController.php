<?php

class ItemDetailController {
    private $itemService;

    public function __construct($itemService) {
        $this->itemService = $itemService;
    }

    public function show() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }

        $itemId = $_GET['id'] ?? null;
        if (!$itemId) {
            header("Location: index.php");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
            $this->itemService->editItem($itemId, $_POST, $_FILES['itemImage']);
            header("Location: item_detail.php?id=$itemId");
            exit;
        }

        if (isset($_GET['delete']) && $_GET['delete'] == '1') {
            $collectionId = $this->itemService->deleteItem($itemId);
            if ($collectionId) {
                header("Location: items.php?id=" . $collectionId);
            } else {
                header("Location: index.php");
            }
            exit;
        }

        $item = $this->itemService->getItemDetails($itemId);
        if (!$item) {
            die("Obiectul nu a fost găsit.");
        }

        return [
            'item' => $item,
            'itemId' => $itemId,
            'editMode' => isset($_GET['edit'])
        ];
    }
}