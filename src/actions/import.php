<?php
require '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $colId = $_POST['collectionId'];
    $file = $_FILES['csv_file']['tmp_name'];
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle);
        $stmt = $pdo->prepare("INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel, itemImagePath) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $stmt->execute([
                $colId,
                $data[0],           // itemName
                $data[1],           // itemCategory
                $data[2] ?: null,   // marketValue
                $data[3],           // originCountry
                $data[4],           // usagePeriod
                $data[5],           // itemHistory
                ($data[6] == '1' || strtolower($data[6]) == 'da') ? 1 : 0,  // hasOriginalLabel
                $data[7] ?? null    // itemImagePath
            ]);
        }
        fclose($handle);
        header("Location: ../pages/items.php?id=$colId&msg=Import-reusit");
    }
}
?>