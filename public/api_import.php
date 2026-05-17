<?php
require_once '../config/config.php';

header('Content-Type: application/json; charset=utf-8');

if (empty($_SESSION['user_id'])) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['success' => false, 'message' => 'Neautorizat']);
    exit;
}

require_once '../src/Repositories/ItemRepository.php';
require_once '../src/Services/ImportService.php';

$colId = (int)($_POST['collectionId'] ?? 0);
$importType = $_POST['import_type'] ?? '';

if ($colId <= 0) {
    echo json_encode(['success' => false, 'message' => 'ID-ul colecției este invalid.']);
    exit;
}

try {
    $itemRepo = new ItemRepository($pdo);
    $importService = new ImportService($itemRepo);

    if ($importType === 'csv') {
        if (isset($_FILES['csv_file']) && $_FILES['csv_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['csv_file']['tmp_name'];
            
            $result = $importService->importCsv($colId, $fileTmpPath);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Eroare la citirea sau parsarea fișierului CSV.']);
            }
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Fișierul CSV lipsește sau a eșuat la încărcare.']);
            exit;
        }
    } 
    
    if ($importType === 'json') {
        if (isset($_FILES['json_file']) && $_FILES['json_file']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['json_file']['tmp_name'];
            
            $result = $importService->importJson($colId, $fileTmpPath);
            
            if ($result) {
                echo json_encode(['success' => true]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Format JSON invalid sau structură incorectă a obiectelor.']);
            }
            exit;
        } else {
            echo json_encode(['success' => false, 'message' => 'Fișierul JSON lipsește sau a eșuat la încărcare.']);
            exit;
        }
    }

    echo json_encode(['success' => false, 'message' => 'Tip de import necunoscut.']);
    exit;

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Eroare la nivel de server: ' . $e->getMessage()]);
    exit;
}