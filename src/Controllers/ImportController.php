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
                $this->processFile($colId, 'csv_file', 'csv', ['text/csv', 'text/plain', 'application/csv', 'application/vnd.ms-excel']);
            } elseif ($importType === 'json') {
                $this->processFile($colId, 'json_file', 'json', ['application/json', 'text/plain']);
            } else {
                $this->sendJson(['success' => false, 'message' => 'Tip de import necunoscut.']);
            }
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => 'Eroare la nivel de server: ' . $e->getMessage()]);
        }
    }

    private function processFile($colId, $fileInputName, $expectedExtension, $allowedMimeTypes) {
        if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
            $this->sendJson(['success' => false, 'message' => 'Fișierul lipsește sau a eșuat la încărcare.']);
            return;
        }

        $maxFileSize = 5 * 1024 * 1024;
        if ($_FILES[$fileInputName]['size'] > $maxFileSize) {
            $this->sendJson(['success' => false, 'message' => 'Fișierul este prea mare! Maxim 5MB.']);
            return;
        }

        $fileTmpPath = $_FILES[$fileInputName]['tmp_name'];
        $fileName = $_FILES[$fileInputName]['name'];

        $extension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        if ($extension !== $expectedExtension) {
            $this->sendJson(['success' => false, 'message' => "Eroare: Sunt permise doar fișierele cu extensia .$expectedExtension!"]);
            return;
        }

        $mimeType = mime_content_type($fileTmpPath);
        if (!in_array($mimeType, $allowedMimeTypes)) {
            $this->sendJson(['success' => false, 'message' => "Eroare: Conținutul fișierului nu este un $expectedExtension valid!"]);
            return;
        }

        $result = false;
        if ($expectedExtension === 'csv') {
            $result = $this->importService->importCsv($colId, $fileTmpPath);
        } else {
            $result = $this->importService->importJson($colId, $fileTmpPath);
        }

        if ($result) {
            $this->sendJson(['success' => true]);
        } else {
            $this->sendJson(['success' => false, 'message' => "Eroare la parsarea datelor din fișierul $expectedExtension."]);
        }
    }

    private function sendJson($data) {
        echo json_encode($data);
        exit;
    }
}