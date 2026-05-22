<?php

class CollectionRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userId, $name, $desc) {
        $stmt = $this->pdo->prepare("INSERT INTO collections (userId, collectionName, collectionDescription) VALUES (?, ?, ?)");
        return $stmt->execute([$userId, $name, $desc]);
    }

    public function delete($colId) {
        $stmt = $this->pdo->prepare("DELETE FROM collections WHERE collectionId = ?");
        return $stmt->execute([$colId]);
    }

    public function isOwner($colId, $userId) {
        $stmt = $this->pdo->prepare("SELECT collectionId FROM collections WHERE collectionId = ? AND userId = ?");
        $stmt->execute([$colId, $userId]);
        return (bool)$stmt->fetch();
    }

    public function countByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM collections WHERE userId = ?");
        $stmt->execute([$userId]);
        return (int)$stmt->fetchColumn();
    }

    public function findAllByUserId($userId, $limit, $offset) {
        $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE userId = ? ORDER BY collectionId DESC LIMIT $limit OFFSET $offset");
        $stmt->execute([$userId]);
        
        return $stmt->fetchAll(PDO::FETCH_CLASS, 'CollectionModel');
    }

    public function findById($colId) {
        $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE collectionId = ?");
        $stmt->execute([$colId]);
        return $stmt->fetchObject('CollectionModel');
    }

    public function updateSharingStatus($colId, $status) {
        $stmt = $this->pdo->prepare("UPDATE collections SET isShared = ? WHERE collectionId = ?");
        return $stmt->execute([$status, $colId]);
    }
}