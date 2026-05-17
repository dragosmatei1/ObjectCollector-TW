<?php

class ExportController {
    private $itemRepo;
    private $exportService;

    public function __construct($itemRepo, $exportService) {
        $this->itemRepo = $itemRepo;
        $this->exportService = $exportService;
    }

    public function execute() {
        $colId = $_GET['id'] ?? null;
        $type = $_GET['type'] ?? null;

        if (!$colId || !$type) {
            die("Parametri invalizi pentru export.");
        }

        $items = $this->itemRepo->findAllByCollectionId($colId);

        if ($type === 'csv') {
            $this->exportService->exportToCsv($colId, $items);
            exit;
        } elseif ($type === 'pdf') {
            $this->exportService->exportToPdf($colId, $items);
            exit;
        } elseif ($type === 'json') {
            $this->exportService->exportToJson($colId, $items);
            exit;
        }
    }
}