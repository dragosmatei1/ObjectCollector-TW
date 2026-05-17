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
}