<?php

class ItemController {
    private $itemService;
    private $collectionService;
    private $jwtService;

    public function __construct($itemService, $collectionService, $jwtService) {
        $this->itemService = $itemService;
        $this->collectionService = $collectionService;
        $this->jwtService = $jwtService;
    }

    private function getAuthUser() {
        $token = $_COOKIE['auth_token'] ?? null;
        return $token ? $this->jwtService->decodeToken($token) : null;
    }

    public function index() {
        $user = $this->getAuthUser();
        
        if (!$user) {
            header("Location: login.php?error=not_authenticated");
            exit;
        }

        $colId = (int)($_GET['id'] ?? 0);
        $userId = $user['userId'];
        
        try {
            $collection = $this->collectionService->getCollectionById($colId);
            
            $isOwner = ($userId == $collection->userId);
            $isShared = ($collection->isShared == 1);

            if (!$isOwner && !$isShared) {
                header("Location: index.php?error=private_collection");
                exit;
            }

            return [
                'collection' => $collection,
                'isOwner' => $isOwner,
                'isShared' => $isShared,
                'colId' => $colId,
                'user' => $user
            ];

        } catch (Exception $e) {
            die("Eroare aplicație: " . $e->getMessage()); 
        }
    }

    public function listApi() {
        $colId = (int)($_GET['id'] ?? 0);
        $page = (int)($_GET['page'] ?? 1);
        
        $user = $this->getAuthUser();
        $userId = $user ? $user['userId'] : null;

        try {
            $collection = $this->collectionService->getCollectionById($colId);
            $isOwner = ($userId == $collection->userId);
            $isShared = ($collection->isShared == 1);

            if (!$isOwner && !$isShared) {
                header('HTTP/1.1 403 Forbidden');
                http_response_code(403);
                $this->sendJson(['success' => false, 'message' => 'Acces refuzat. Această colecție este privată.']);
            }

            $filters = [
                'name'      => $_GET['name'] ?? '',
                'category'  => $_GET['category'] ?? '',
                'country'   => $_GET['country'] ?? '',
                'period'    => $_GET['period'] ?? '',
                'min_price' => $_GET['min_price'] ?? '',
                'max_price' => $_GET['max_price'] ?? '',
                'eticheta'  => $_GET['eticheta'] ?? ''
            ];

            $data = $this->itemService->getPaginatedItems($colId, $filters, $page);
            $items = $data['items'] ?? [];

            $cleanItems = [];
            if (is_array($items) || is_iterable($items)) {
                foreach ($items as $item) {
                    $cleanItems[] = [
                        'itemId'           => $item->itemId,
                        'collectionId'     => $item->collectionId,
                        'itemName'         => $item->itemName,
                        'itemCategory'     => $item->itemCategory,
                        'marketValue'      => $item->marketValue,
                        'originCountry'    => $item->originCountry,
                        'usagePeriod'      => $item->usagePeriod,
                        'itemHistory'      => $item->itemHistory,
                        'hasOriginalLabel' => $item->hasOriginalLabel,
                        'itemImagePath'    => $item->itemImagePath
                    ];
                }
            }

            $this->sendJson([
                'items'       => $cleanItems,
                'currentPage' => (int)($data['currentPage'] ?? 1),
                'totalPages'  => (int)($data['totalPages'] ?? 1)
            ]);

        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function addApi() {
        $user = $this->getAuthUser();
        
        if (!$user) {
            header('HTTP/1.1 401 Unauthorized');
            $this->sendJson(['success' => false, 'message' => 'Neautorizat']);
        }
        
        $userId = $user['userId'];
        $colId = (int)($_POST['collectionId'] ?? 0);
        
        try {
            $collection = $this->collectionService->getCollectionById($colId);
            if ($collection->userId != $userId) {
                header('HTTP/1.1 403 Forbidden');
                $this->sendJson(['success' => false, 'message' => 'Doar proprietarul poate adăuga obiecte în această colecție.']);
            }

            $this->itemService->addItem($colId, $_POST, $_FILES['itemImage'] ?? []);
            
            $this->sendJson(['success' => true]);
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function toggleSharingApi() {
        $user = $this->getAuthUser();
        
        if (!$user) {
            header('HTTP/1.1 401 Unauthorized');
            $this->sendJson(['success' => false, 'message' => 'Neautorizat']);
        }

        $userId = $user['userId'];
        $colId = (int)($_POST['collectionId'] ?? 0);
        $newStatus = (int)($_POST['isShared'] ?? 0);
        
        try {
            $this->collectionService->toggleSharingStatus($colId, $userId, $newStatus);
            $this->sendJson(['success' => true, 'isShared' => $newStatus]);
        } catch (Exception $e) {
            header('HTTP/1.1 400 Bad Request');
            $this->sendJson(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    private function sendJson($data) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
        exit;
    }
}