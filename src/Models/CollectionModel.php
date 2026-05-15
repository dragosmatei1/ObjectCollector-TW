<?php

class CollectionModel {
    public $collectionId;
    public $userId;
    public $collectionName;
    public $collectionDescription;
    public $isShared;
    public $creationDate;

    public function __construct($data = []) {
        if (!empty($data)) { 
            $this->collectionId = $data['collectionId'] ?? null;
            $this->userId = $data['userId'] ?? null;
            $this->collectionName = $data['collectionName'] ?? null;
            $this->collectionDescription = $data['collectionDescription'] ?? null;
            $this->isShared = $data['isShared'] ?? 0;
            $this->creationDate = $data['creationDate'] ?? null;
        }
    }
}