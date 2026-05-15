<?php

class UserRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function findByUsername($username) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        
        return $stmt->fetchObject('UserModel'); 
    }

    public function create($username, $email, $passwordHash) {
        $stmt = $this->pdo->prepare("INSERT INTO users (username, emailAddress, passwordHash) VALUES (?, ?, ?)");
        return $stmt->execute([$username, $email, $passwordHash]);
    }
}