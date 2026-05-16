<?php

class CollectionService {
    private $collectionRepo;
    private $itemRepo;

    public function __construct($collectionRepo, $itemRepo) {
        $this->collectionRepo = $collectionRepo;
        $this->itemRepo = $itemRepo;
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
                $filePath = $item->itemImagePath;
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->itemRepo->deleteByCollectionId($colId);

        return $this->collectionRepo->delete($colId);
    }

    public function getPaginatedDashboard($userId, $page) {
        $limit = 10;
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