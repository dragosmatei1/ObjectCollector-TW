<?php

class CollectionService {
    private $collectionRepo;
    private $itemRepo;

    public function __construct($collectionRepo, $itemRepo) {
        $this->collectionRepo = $collectionRepo;
        $this->itemRepo = $itemRepo;
    }

    public function getCollectionById($colId) {
        $collection = $this->collectionRepo->findById($colId);
        if (!$collection) {
            throw new Exception("Colecția nu a fost găsită.");
        }
        return $collection;
    }

    public function toggleSharingStatus($colId, $userId, $newStatus) {
        $collection = $this->collectionRepo->findById($colId);
        if (!$collection) {
            throw new Exception("Colecția nu există.");
        }

        if ($collection->userId != $userId) {
            throw new Exception("Nu aveți permisiunea de a modifica această colecție.");
        }

        return $this->collectionRepo->updateSharingStatus($colId, $newStatus);
    }

    public function addCollection($userId, $name, $desc) {
        return $this->collectionRepo->create($userId, $name, $desc);
    }

    public function deleteCollectionCascade($colId, $userId) {
        if (!$this->collectionRepo->isOwner($colId, $userId)) {
            return false;
        }

        $items = $this->itemRepo->findAllByCollectionId($colId);

        foreach ($items as $item) {
            if (!empty($item->itemImagePath)) {
                $filePath = $_SERVER['DOCUMENT_ROOT'] . '/ObjectCollector-TW/public/' . $item->itemImagePath;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->itemRepo->deleteByCollectionId($colId);

        return $this->collectionRepo->delete($colId);
    }

    public function getPaginatedDashboard($userId, $page) {
        $limit = 16;
        $totalCollections = $this->collectionRepo->countByUserId($userId);
        $totalPages = ceil($totalCollections / $limit);

        if ($page < 1) $page = 1;
        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
        $offset = ($page - 1) * $limit;

        $collections = $this->collectionRepo->findAllByUserId($userId, $limit, $offset);

        return [
            'collections' => $collections,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];
    }
}