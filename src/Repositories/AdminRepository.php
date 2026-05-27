<?php
class AdminRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function getGlobalStats() {
        return [
            'total_users' => $this->pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'total_collections' => $this->pdo->query("SELECT COUNT(*) FROM collections")->fetchColumn(),
            'total_items' => $this->pdo->query("SELECT COUNT(*) FROM items")->fetchColumn()
        ];
    }

    public function getAllUsers() {
        return $this->pdo->query("SELECT userId, username, emailAddress, role FROM users")->fetchAll();
    }

    public function deleteUser($userId) {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE userId = ? AND role != 'admin'");
        return $stmt->execute([$userId]);
    }

    public function findAllCollectionsByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT * FROM collections WHERE userId = ?");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_OBJ); 
    }
}