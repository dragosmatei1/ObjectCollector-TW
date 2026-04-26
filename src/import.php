<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_FILES['csv_file'])) {
    $colId = $_POST['collectionId'];
    $file = $_FILES['csv_file']['tmp_name'];
    
    if (($handle = fopen($file, "r")) !== FALSE) {
        fgetcsv($handle); // Sărim peste header
        $stmt = $pdo->prepare("INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry) VALUES (?, ?, ?, ?, ?)");
        
        while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
            $stmt->execute([$colId, $data[0], $data[1], $data[2], $data[3]]);
        }
        fclose($handle);
        header("Location: items.php?id=$colId&msg=Import-reusit");
    }
}
?>