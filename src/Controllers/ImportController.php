<?php

class ImportController {
    private $importService;

    public function __construct($importService) {
        $this->importService = $importService;
    }

    public function handleImport() {
        $colId = (int)($_POST['collectionId'] ?? 0);
        $importType = $_POST['import_type'] ?? '';

        if ($colId <= 0) {
            $this->sendJson(['success' => false, 'message' => 'ID-ul colecției este invalid.']);
            return;
        }

        try {
            if ($importType === 'csv') {
                $this->processCsv($colId);
            } elseif ($importType === 'json') {
                $this->processJson($colId);
            } else {
                $this->sendJson(['success' => false, 'message' => 'Tip de import necunoscut.']);
            }
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => 'Eroare la nivel de server: ' . $e->getMessage()]);
        }
    }

    private function processCsv($colId) {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['csv_file']['tmp_name'];
            
            $result = $this->importService->importCsv($colId, $fileTmpPath);
            
            if ($result) {
                $this->sendJson(['success' => true]);
            } else {
                $this->sendJson(['success' => false, 'message' => 'Eroare la citirea sau parsarea fișierului CSV.']);
            }
        } else {
            $this->sendJson(['success' => false, 'message' => 'Fișierul CSV lipsește sau a eșuat la încărcare.']);
        }
    }

    private function processJson($colId) {
        if (isset($_FILES['json_file']) && $_FILES['json_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['json_file']['tmp_name'];
            
            $result = $this->importService->importJson($colId, $fileTmpPath);
            
            if ($result) {
                $this->sendJson(['success' => true]);
            } else {
                $this->sendJson(['success' => false, 'message' => 'Format JSON invalid sau structură incorectă a obiectelor.']);
            }
        } else {
            $this->sendJson(['success' => false, 'message' => 'Fișierul JSON lipsește sau a eșuat la încărcare.']);
        }
    }

    private function sendJson($data) {
        echo json_encode($data);
        exit;
    }
}