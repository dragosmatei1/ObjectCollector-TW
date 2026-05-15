<?php

class ImportController {
    private $importService;

    public function __construct($importService) {
        $this->importService = $importService;
    }

    public function execute() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
            $colId = $_POST['collectionId'];
            $fileTmpName = $_FILES['csv_file']['tmp_name'];

            if ($this->importService->importCsv($colId, $fileTmpName)) {
                header("Location: items.php?id=$colId&msg=Import-reusit");
                exit;
            }
        }
        die("Eroare la procesarea importului.");
    }
}