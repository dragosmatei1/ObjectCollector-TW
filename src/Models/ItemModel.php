<?php

class ItemModel {
    public $itemId;
    public $collectionId;
    public $itemName;
    public $itemCategory;
    public $marketValue;
    public $originCountry;
    public $usagePeriod;
    public $itemHistory;
    public $hasOriginalLabel;
    public $itemImagePath;
    public $collectionName;

    public function __construct($data = []) {
        if (!empty($data)) {
            $this->itemId = $data['itemId'] ?? null;
            $this->collectionId = $data['collectionId'] ?? null;
            $this->itemName = $data['itemName'] ?? null;
            $this->itemCategory = $data['itemCategory'] ?? null;
            $this->marketValue = $data['marketValue'] ?? null;
            $this->originCountry = $data['originCountry'] ?? null;
            $this->usagePeriod = $data['usagePeriod'] ?? null;
            $this->itemHistory = $data['itemHistory'] ?? null;
            $this->hasOriginalLabel = $data['hasOriginalLabel'] ?? 0;
            $this->itemImagePath = $data['itemImagePath'] ?? null;
            $this->collectionName = $data['collectionName'] ?? null; //
        }
    }
}