<?php

class AuthService {
    private $userRepo;
    private $jwtService;

    public function __construct($userRepo, $jwtService) {
        $this->userRepo = $userRepo;
        $this->jwtService = $jwtService;
    }

    public function login($username, $password) {
        $user = $this->userRepo->findByUsername($username);

        if ($user && password_verify($password, $user->passwordHash)) {
            $payload = [
                'userId' => $user->userId,
                'username' => $user->username,
                'role' => $user->role,
                'exp' => time() + 3600
            ];
            return $this->jwtService->generateToken($payload);
        }
        return false;
    }

    public function register($username, $email, $password) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        return $this->userRepo->create($username, $email, $hashedPassword);
    }
}