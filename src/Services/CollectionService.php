<?php

class CollectionService {
    private $collectionRepo;
    private $pdo;

    public function __construct($collectionRepo, $pdo) {
        $this->collectionRepo = $collectionRepo;
        $this->pdo = $pdo;
    }

    public function addCollection($userId, $name, $desc) {
        return $this->collectionRepo->create($userId, $name, $desc);
    }

    public function deleteCollectionCascade($colId, $userId) {
        if (!$this->collectionRepo->isOwner($colId, $userId)) {
            return false;
        }

        $stmtImgs = $this->pdo->prepare("SELECT itemImagePath FROM items WHERE collectionId = ?");
        $stmtImgs->execute([$colId]);
        $images = $stmtImgs->fetchAll();

        foreach ($images as $img) {
            if (!empty($img['itemImagePath'])) {
                $filePath = '../' . $img['itemImagePath'];
                if (file_exists($filePath)) {
                    unlink($filePath);
                }
            }
        }

        $this->pdo->prepare("DELETE FROM items WHERE collectionId = ?")->execute([$colId]);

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