<?php

class CollectionController {
    private $collectionService;

    public function __construct($collectionService) {
        $this->collectionService = $collectionService;
    }

    public function listAllApi() {
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        $userId = $_SESSION['user_id'] ?? 0;

        $data = $this->collectionService->getPaginatedDashboard($userId, $page);
        $collections = $data['collections'] ?? [];

        $cleanCollections = [];
        if (is_array($collections) || is_iterable($collections)) {
            foreach ($collections as $c) {
                $cleanCollections[] = [
                    'collectionId'          => $c->collectionId,
                    'collectionName'        => $c->collectionName,
                    'collectionDescription' => $c->collectionDescription
                ];
            }
        }

        $response = [
            'collections' => $cleanCollections,
            'currentPage' => (int)($data['currentPage'] ?? 1),
            'totalPages'  => (int)($data['totalPages'] ?? 1)
        ];

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response);
        exit;
    }

    public function addApi() {
        $userId = $_SESSION['user_id'] ?? 0;
        
        $name = $_POST['name'] ?? '';
        $desc = $_POST['desc'] ?? '';

        if (empty($name)) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Numele este obligatoriu']);
            exit;
        }

        $this->collectionService->addCollection($userId, $name, $desc);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => true]);
        exit;
    }

    public function deleteApi() {
        $userId = $_SESSION['user_id'] ?? 0;
        $colId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

        if ($colId > 0) {
            $this->collectionService->deleteCollectionCascade($colId, $userId);
            
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => true]);
            exit;
        }
        
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['success' => false, 'message' => 'ID-ul colecției este invalid.']);
        exit;
    }
}