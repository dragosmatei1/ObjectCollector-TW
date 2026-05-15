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

        $rankings = $this->itemService->getTopCategories(10);

        return [
            'rankings' => $rankings
        ];
    }
}