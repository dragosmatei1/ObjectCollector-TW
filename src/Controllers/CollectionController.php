<?php

class CollectionController {
    private $collectionService;
    private $jwtService; // Adăugăm serviciul JWT

    public function __construct($collectionService, $jwtService) {
        $this->collectionService = $collectionService;
        $this->jwtService = $jwtService;
    }

    private function getUserId() {
        $token = $_COOKIE['auth_token'] ?? null;
        if (!$token) return 0;
        
        $user = $this->jwtService->decodeToken($token);
        return $user ? (int)$user['userId'] : 0;
    }

    public function listAllApi() {
        $userId = $this->getUserId();

        if ($userId === 0) {
            header('HTTP/1.1 401 Unauthorized');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Neautorizat']);
            exit;
        }

        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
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
        $userId = $this->getUserId();
        
        if ($userId === 0) {
            header('HTTP/1.1 401 Unauthorized');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Neautorizat']);
            exit;
        }
        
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
        $userId = $this->getUserId();

        if ($userId === 0) {
            header('HTTP/1.1 401 Unauthorized');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => 'Neautorizat']);
            exit;
        }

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