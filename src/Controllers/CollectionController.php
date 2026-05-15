<?php

class CollectionController {
    private $collectionService;

    public function __construct($collectionService) {
        $this->collectionService = $collectionService;
    }

    public function index() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: ../auth/login.php");
            exit;
        }

        $userId = $_SESSION['user_id'];

        if (isset($_POST['add_collection'])) {
            $this->collectionService->addCollection($userId, $_POST['name'], $_POST['desc']);
            header("Location: index.php");
            exit;
        }

        if (isset($_GET['delete_col'])) {
            $this->collectionService->deleteCollectionCascade($_GET['delete_col'], $userId);
            header("Location: index.php");
            exit;
        }

        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $data = $this->collectionService->getPaginatedDashboard($userId, $page);

        return $data;
    }
}