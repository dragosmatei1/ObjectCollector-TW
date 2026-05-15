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
}