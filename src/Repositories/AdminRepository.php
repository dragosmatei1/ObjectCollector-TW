<?php

class AdminRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getGlobalStats() {
        try {
            return [
                'total_users' => $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?: 0,
                'total_collections' => $this->pdo->query("SELECT COUNT(*) FROM collections")->fetchColumn() ?: 0,
                'total_items' => $this->pdo->query("SELECT COUNT(*) FROM items")->fetchColumn() ?: 0
            ];
        } catch (PDOException $e) {
            error_log("Eroare Admin getGlobalStats: " . $e->getMessage());
            return ['total_users' => 0, 'total_collections' => 0, 'total_items' => 0];
        }
    }

    public function getAllUsers() {
        try {
            return $this->pdo->query("SELECT userId, username, emailAddress, role FROM users")->fetchAll();
        } catch (PDOException $e) {
            error_log("Eroare Admin getAllUsers: " . $e->getMessage());
            return [];
        }
    }

    public function deleteUser($userId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE userId = ? AND role != 'admin'");
            return $stmt->execute([$userId]);
        } catch (PDOException $e) {
            error_log("Eroare Admin deleteUser ({$userId}): " . $e->getMessage());
            return false;
        }
    }

    public function findAllCollectionsByUserId($userId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE userId = ?");
            $stmt->execute([$userId]);
            return $stmt->fetchAll(PDO::FETCH_OBJ); 
        } catch (PDOException $e) {
            error_log("Eroare Admin findAllCollectionsByUserId ({$userId}): " . $e->getMessage());
            return [];
        }
    }
}