<?php

class ExportController {
    private $itemService;
    private $exportService;

    public function __construct($itemService, $exportService) {
        $this->itemService = $itemService;
        $this->exportService = $exportService;
    }

    public function execute() {
        $colId = $_GET['id'] ?? null;
        $type = $_GET['type'] ?? null;

        if (!$colId || !$type) {
            die("Parametri invalizi pentru export.");
        }

        try {
            $this->itemService->exportCollectionData($colId, $type, $this->exportService);
            exit;
        } catch (Exception $e) {
            die("Eroare la export: " . $e->getMessage());
        }
    }
}