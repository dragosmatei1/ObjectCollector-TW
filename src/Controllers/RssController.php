<?php

class RssController {
    private $itemService;
    private $jwtService;

    public function __construct($itemService, $jwtService) {
        $this->itemService = $itemService;
        $this->jwtService = $jwtService;
    }

    private function getUserId() {
        $token = $_COOKIE['auth_token'] ?? null;
        
        if (!$token && isset($_GET['token'])) {
            $token = $_GET['token'];
        }

        if (!$token) return 0;
        
        $user = $this->jwtService->decodeToken($token);
        return $user ? (int)$user['userId'] : 0;
    }

    public function outputFeed() {
        header("Content-Type: application/rss+xml; charset=UTF-8");
        
        $userId = $this->getUserId(); // Preluăm automat ID-ul

        if ($userId === 0) {
            return ['rankings' => []];
        }
        
        $rankings = $this->itemService->getTopCategories($userId, 10);
        
        return [
            'rankings' => $rankings
        ];
    }
}