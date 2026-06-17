<?php

class UserRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($username, $email, $passwordHash) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (username, emailAddress, passwordHash) VALUES (?, ?, ?)");
            return $stmt->execute([$username, $email, $passwordHash]);
        } catch (PDOException $e) {
            error_log("Eroare la crearea utilizatorului: " . $e->getMessage());
            return false;
        }
    }

    public function findByUsername($username) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$username]);
            return $stmt->fetchObject('UserModel'); 
        } catch (PDOException $e) {
            error_log("Eroare la cautarea utilizatorului {$username}: " . $e->getMessage());
            return null;
        }
    }
}