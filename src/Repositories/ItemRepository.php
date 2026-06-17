<?php

class ItemRepository {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function create($colId, $name, $category, $value, $country, $period, $history, $label, $imagePath) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO items (collectionId, itemName, itemCategory, marketValue, originCountry, usagePeriod, itemHistory, hasOriginalLabel, itemImagePath) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            return $stmt->execute([$colId, $name, $category, $value, $country, $period, $history, $label, $imagePath]);
        } catch (PDOException $e) {
            error_log("Eroare la crearea item-ului: " . $e->getMessage());
            return false;
        }
    }

    public function update($itemId, $name, $category, $value, $country, $period, $history, $label, $imagePath) {
        try {
            $stmt = $this->pdo->prepare("UPDATE items SET itemName=?, itemCategory=?, marketValue=?, originCountry=?, usagePeriod=?, itemHistory=?, hasOriginalLabel=?, itemImagePath=? WHERE itemId=?");
            return $stmt->execute([$name, $category, $value, $country, $period, $history, $label, $imagePath, $itemId]);
        } catch (PDOException $e) {
            error_log("Eroare la update item {$itemId}: " . $e->getMessage());
            return false;
        }
    }

    public function delete($itemId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM items WHERE itemId = ?");
            return $stmt->execute([$itemId]);
        } catch (PDOException $e) {
            error_log("Eroare la stergerea item-ului {$itemId}: " . $e->getMessage());
            return false;
        }
    }

    private function buildFilterQuery($colId, $filters) {
        $query = " FROM items WHERE collectionId = ?";
        $params = [$colId];

        if (!empty($filters['name'])) {
            $query .= " AND itemName LIKE ?";
            $params[] = "%" . $filters['name'] . "%";
        }
        if (!empty($filters['category'])) {
            $query .= " AND itemCategory LIKE ?";
            $params[] = "%" . $filters['category'] . "%";
        }
        if (!empty($filters['country'])) {
            $query .= " AND originCountry LIKE ?";
            $params[] = "%" . $filters['country'] . "%";
        }
        if (!empty($filters['min_price'])) {
            $query .= " AND marketValue >= ?";
            $params[] = $filters['min_price'];
        }
        if (!empty($filters['max_price'])) {
            $query .= " AND marketValue <= ?";
            $params[] = $filters['max_price'];
        }
        if (!empty($filters['period'])) {
            $query .= " AND usagePeriod LIKE ?";
            $params[] = "%" . $filters['period'] . "%";
        }
        if (isset($filters['eticheta']) && $filters['eticheta'] !== '') {
            $query .= " AND hasOriginalLabel = ?";
            $params[] = $filters['eticheta'];
        }

        return [$query, $params];
    }

    public function countFiltered($colId, $filters) {
        try {
            list($subQuery, $params) = $this->buildFilterQuery($colId, $filters);
            $stmt = $this->pdo->prepare("SELECT COUNT(*)" . $subQuery);
            $stmt->execute($params);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Eroare la countFiltered: " . $e->getMessage());
            return 0;
        }
    }

    public function findFiltered($colId, $filters, $limit, $offset) {
        try {
            list($subQuery, $params) = $this->buildFilterQuery($colId, $filters);
            $query = "SELECT *" . $subQuery . " ORDER BY itemId DESC LIMIT $limit OFFSET $offset";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_CLASS, 'ItemModel');
        } catch (PDOException $e) {
            error_log("Eroare la findFiltered: " . $e->getMessage());
            return [];
        }
    }

    public function findByIdWithCollectionName($itemId) {
        try {
            $stmt = $this->pdo->prepare("SELECT i.*, c.collectionName FROM items i JOIN collections c ON i.collectionId = c.collectionId WHERE i.itemId = ?");
            $stmt->execute([$itemId]);
            return $stmt->fetchObject('ItemModel');
        } catch (PDOException $e) {
            error_log("Eroare la findByIdWithCollectionName {$itemId}: " . $e->getMessage());
            return null;
        }
    }

    public function getCategoryRankings($userId, $limit = 10) {
        try {
            $stmt = $this->pdo->prepare("SELECT i.itemCategory, COUNT(i.itemId) as total 
                    FROM items i
                    JOIN collections c ON i.collectionId = c.collectionId
                    WHERE c.userId = ?
                    GROUP BY i.itemCategory 
                    ORDER BY total DESC 
                    LIMIT ?");
            
            $stmt->bindValue(1, $userId, PDO::PARAM_INT);
            $stmt->bindValue(2, $limit, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_CLASS, 'CategoryRankingModel');
        } catch (PDOException $e) {
            error_log("Eroare la getCategoryRankings: " . $e->getMessage());
            return [];
        }
    }

    public function findAllByCollectionId($colId) {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM items WHERE collectionId = ?");
            $stmt->execute([$colId]);
            return $stmt->fetchAll(PDO::FETCH_CLASS, 'ItemModel');
        } catch (PDOException $e) {
            error_log("Eroare la findAllByCollectionId {$colId}: " . $e->getMessage());
            return [];
        }
    }

    public function deleteByCollectionId($colId) {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM items WHERE collectionId = ?");
            return $stmt->execute([$colId]);
        } catch (PDOException $e) {
            error_log("Eroare la deleteByCollectionId {$colId}: " . $e->getMessage());
            return false;
        }
    }
}