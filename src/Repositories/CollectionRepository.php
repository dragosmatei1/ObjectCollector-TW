<?php

class CollectionRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($userId, $name, $desc) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO collections (userId, collectionName, collectionDescription) VALUES (?, ?, ?)");
            return $stmt->execute([$userId, $name, $desc]);
        } catch (PDOException $e) {
            error_log("Eroare la crearea colectiei: " . $e->getMessage());
            return false;
        }
    }

    public function delete($colId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM collections WHERE collectionId = ?");
            return $stmt->execute([$colId]);
        } catch (PDOException $e) {
            error_log("Eroare la stergerea colectiei {$colId}: " . $e->getMessage());
            return false;
        }
    }

    public function isOwner($colId, $userId) {
        try {
            $stmt = $this->pdo->prepare("SELECT collectionId FROM collections WHERE collectionId = ? AND userId = ?");
            $stmt->execute([$colId, $userId]);
            return (bool)$stmt->fetch();
        } catch (PDOException $e) {
            error_log("Eroare la verificarea isOwner: " . $e->getMessage());
            return false;
        }
    }

    public function countByUserId($userId) {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM collections WHERE userId = ?");
            $stmt->execute([$userId]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Eroare la countByUserId: " . $e->getMessage());
            return 0;
        }
    }

    public function findAllByUserId($userId, $limit, $offset) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE userId = ? ORDER BY collectionId DESC LIMIT $limit OFFSET $offset");
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_CLASS, 'CollectionModel');
        } catch (PDOException $e) {
            error_log("Eroare la findAllByUserId: " . $e->getMessage());
            return [];
        }
    }

    public function findById($colId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE collectionId = ?");
            $stmt->execute([$colId]);
            return $stmt->fetchObject('CollectionModel');
        } catch (PDOException $e) {
            error_log("Eroare la cautarea colectiei {$colId}: " . $e->getMessage());
            return null;
        }
    }

    public function updateSharingStatus($colId, $status) {
        try {
            $stmt = $this->pdo->prepare("UPDATE collections SET isShared = ? WHERE collectionId = ?");
            return $stmt->execute([$status, $colId]);
        } catch (PDOException $e) {
            error_log("Eroare la actualizarea statusului de sharing ({$colId}): " . $e->getMessage());
            return false;
        }
    }
}