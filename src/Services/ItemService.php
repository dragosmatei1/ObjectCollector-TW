<?php

class ItemService {
    private $itemRepo;

    public function __construct($itemRepo) {
        $this->itemRepo = $itemRepo;
    }

    public function addItem($colId, $data, $file) {
        if (empty($data['itemName']) || empty($data['itemCategory']) || empty($data['marketValue'])) {
            throw new Exception('Numele, categoria si valoarea de piata sunt obligatorii.');
        }

        $imagePath = $this->uploadAndProcessImage($file);
        $label = isset($data['hasOriginalLabel']) ? 1 : 0;
        $marketValue = $data['marketValue'] ?: null;

        return $this->itemRepo->create(
            $colId, $data['itemName'], $data['itemCategory'], $marketValue,
            $data['originCountry'], $data['usagePeriod'], $data['itemHistory'], $label, $imagePath
        );
    }

    private function uploadAndProcessImage($file) {
        if (empty($file['name'])) return null;

        $uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/ObjectCollector-TW/public/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];

        if (in_array($ext, $allowed)) {
            $tmpPath = $file['tmp_name'];
            $fileName = uniqid('item_', true) . '.png';
            $destPath = $uploadDir . $fileName;

            $gd = match($ext) {
                'jpg', 'jpeg' => imagecreatefromjpeg($tmpPath),
                'png'         => imagecreatefrompng($tmpPath),
            };

            imagepng($gd, $destPath);
            imagedestroy($gd);
            return 'uploads/' . $fileName;
        }
        return null;
    }

    public function getPaginatedItems($colId, $filters, $page) {
        $limit = 16;
        $totalItems = $this->itemRepo->countFiltered($colId, $filters);
        $totalPages = ceil($totalItems / $limit);

        if ($page < 1) $page = 1;
        if ($page > $totalPages && $totalPages > 0) $page = $totalPages;
        $offset = ($page - 1) * $limit;

        $items = $this->itemRepo->findFiltered($colId, $filters, $limit, $offset);

        return [
            'items' => $items,
            'currentPage' => $page,
            'totalPages' => $totalPages
        ];
    }

    public function getItemDetails($itemId) {
        return $this->itemRepo->findByIdWithCollectionName($itemId);
    }

    public function editItem($itemId, $data, $file) {
        $imagePath = $data['currentImagePath'] ?: null;

        if (!empty($file['name'])) {
            $newImg = $this->uploadAndProcessImage($file);
            if ($newImg) {
                // Delete old image from disk if it exists
                if (!empty($imagePath)) {
                    $oldFilePath = $_SERVER['DOCUMENT_ROOT'] . '/ObjectCollector-TW/public/' . $imagePath;
                    if (file_exists($oldFilePath)) {
                        unlink($oldFilePath);
                    }
                }
                $imagePath = $newImg;
            }
        }

        $label = isset($data['hasOriginalLabel']) ? 1 : 0;
        $marketValue = $data['marketValue'] ?: null;

        return $this->itemRepo->update(
            $itemId, $data['itemName'], $data['itemCategory'], $marketValue,
            $data['originCountry'], $data['usagePeriod'], $data['itemHistory'], $label, $imagePath
        );
    }

    public function deleteItem($itemId) {
        $item = $this->itemRepo->findByIdWithCollectionName($itemId);
        if (!$item) return null;

        if (!empty($item->itemImagePath)) {
            $filePath = $_SERVER['DOCUMENT_ROOT'] . '/ObjectCollector-TW/public/' . $item->itemImagePath;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $this->itemRepo->delete($itemId);
        return $item->collectionId;
    }

    public function getTopCategories($userId, $limit = 10) {
        return $this->itemRepo->getCategoryRankings($userId, $limit);
    }

    public function exportCollectionData($colId, $type, $exportService) {
        $items = $this->itemRepo->findAllByCollectionId($colId);

        match ($type) {
            'csv'  => $exportService->exportToCsv($colId, $items),
            'json' => $exportService->exportToJson($colId, $items),
            'pdf'  => $exportService->exportToPdf($colId, $items),
            default => throw new Exception("Format de export invalid.")
        };
    }
}