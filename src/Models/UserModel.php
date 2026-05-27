<?php

class UserModel {
    public $userId;
    public $username;
    public $emailAddress;
    public $passwordHash;
    public $role;

    public function __construct($data = []) {
        if (!empty($data)) { 
            $this->userId = $data['userId'] ?? null;
            $this->username = $data['username'] ?? null;
            $this->emailAddress = $data['emailAddress'] ?? null;
            $this->passwordHash = $data['passwordHash'] ?? null;
            $this->role = $data['role'] ?? 'user';
        }
    }
}