<?php

class ImportService {
    private $itemRepo;

    public function __construct($itemRepo) {
        $this->itemRepo = $itemRepo;
    }

    public function importCsv($colId, $fileTmpName) {
        if (($handle = fopen($fileTmpName, "r")) !== FALSE) {
            fgetcsv($handle);
            
            while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                $label = ($data[6] == '1' || strtolower($data[6]) == 'da') ? 1 : 0;
                $marketValue = $data[2] ?: null;
                $imagePath = $data[7] ?? null;

                $this->itemRepo->create(
                    $colId, 
                    $data[0], // itemName
                    $data[1], // itemCategory
                    $marketValue, 
                    $data[3], // originCountry
                    $data[4], // usagePeriod
                    $data[5], // itemHistory
                    $label, 
                    $imagePath
                );
            }
            fclose($handle);
            return true;
        }
        return false;
    }

    public function importJson($colId, $fileTmpName) {
        $jsonString = file_get_contents($fileTmpName);
        if ($jsonString === false) {
            return false;
        }

        $items = json_decode($jsonString, true);
        
        if ($items === null || !is_array($items)) {
            return false;
        }

        foreach ($items as $item) {
            $itemName = $item['nume'] ?? null;
            $itemCategory = $item['categorie'] ?? null;
            
            $marketValue = (!empty($item['valoare_ron'])) ? $item['valoare_ron'] : null;
            
            $originCountry = $item['tara_origine'] ?? '';
            $usagePeriod = $item['perioada_utilizare'] ?? '';
            $itemHistory = $item['istoric'] ?? '';

            $labelRaw = $item['eticheta_originala'] ?? 'Nu';
            $label = ($labelRaw == '1' || strtolower($labelRaw) == 'da') ? 1 : 0;

            $imagePath = $item['cale_imagine'] ?? null;
            if ($imagePath === '') {
                $imagePath = null;
            }

            if (empty($itemName)) {
                continue;
            }

            $this->itemRepo->create(
                $colId, 
                $itemName, 
                $itemCategory, 
                $marketValue, 
                $originCountry, 
                $usagePeriod, 
                $itemHistory, 
                $label, 
                $imagePath
            );
        }

        return true;
    }
}