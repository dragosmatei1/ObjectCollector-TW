<?php

class RssController {
    private $itemService;

    public function __construct($itemService) {
        $this->itemService = $itemService;
    }

    public function outputFeed() {
        header("Content-Type: application/rss+xml; charset=UTF-8");
        
        $rankings = $this->itemService->getTopCategories(10);
        
        return [
            'rankings' => $rankings
        ];
    }
}