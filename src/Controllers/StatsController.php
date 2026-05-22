<?php

class StatsController {
    private $itemService;

    public function __construct($itemService) {
        $this->itemService = $itemService;
    }

    public function show() {
        if (!isset($_SESSION['user_id'])) {
            header("Location: login.php");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $rankings = $this->itemService->getTopCategories($userId, 10);

        return [
            'rankings' => $rankings
        ];
    }
}