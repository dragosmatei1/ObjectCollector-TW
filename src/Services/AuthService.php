<?php

class AuthService {
    private $userRepo;

    public function __construct($userRepo) {
        $this->userRepo = $userRepo;
    }

    public function login($username, $password) {
        $user = $this->userRepo->findByUsername($username);

        if ($user && password_verify($password, $user->passwordHash)) {
            $_SESSION['user_id'] = $user->userId;
            $_SESSION['username'] = $user->username;
            $_SESSION['role'] = $user->role;
            return true;
        }
        return false;
    }

    public function register($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            return $this->userRepo->create($username, $email, $hashedPassword);
        } catch (Exception $e) {
            throw new Exception("Numele sau email-ul există deja!");
        }
    }

    public function logout() {
        session_destroy();
    }
}