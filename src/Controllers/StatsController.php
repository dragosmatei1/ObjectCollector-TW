<?php

class StatsController {
    private $itemService;
    private $jwtService;

    public function __construct($itemService, $jwtService) {
        $this->itemService = $itemService;
        $this->jwtService = $jwtService;
    }

    public function show() {
        $token = $_COOKIE['auth_token'] ?? null;
        $user = $token ? $this->jwtService->decodeToken($token) : null;
        
        if (!$user) {
            header("Location: login.php?error=not_authenticated");
            exit;
        }

        $userId = $user['userId'];
        $rankings = $this->itemService->getTopCategories($userId, 10);

        return [
            'rankings' => $rankings,
            'user' => $user
        ];
    }
}