<?php
require '../config/config.php';
require '../lib/fpdf.php';

$colId = $_GET['id'];
$type  = $_GET['type'];

$stmt = $pdo->prepare("SELECT * FROM items WHERE collectionId = ?");
$stmt->execute([$colId]);
$items = $stmt->fetchAll();

if ($type === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="colectie_' . $colId . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nume', 'Categorie', 'Valoare (RON)', 'Tara Origine', 'Perioada', 'Istoric', 'Eticheta Originala', 'Imagine']);
    foreach ($items as $i) {
        fputcsv($out, [
            $i['itemName'],
            $i['itemCategory'],
            $i['marketValue'],
            $i['originCountry'],
            $i['usagePeriod'],
            $i['itemHistory'],
            $i['hasOriginalLabel'] ? 'Da' : 'Nu',
            $i['itemImagePath'] ?? ''
        ]);
    }
    fclose($out);

} elseif ($type === 'pdf') {
    $pdf = new FPDF();
    $pdf->SetMargins(15, 15, 15);
    $pdf->AddPage();

    // Title
    $pdf->SetFont('Arial', 'B', 18);
    $pdf->Cell(0, 12, "Raport Inventar - Colectia #$colId", 0, 1, 'C');
    $pdf->SetDrawColor(100, 100, 100);
    $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
    $pdf->Ln(6);

    foreach ($items as $i) {
        // Check if we need a new page
        $pdf->SetFont('Arial', '', 10);
        $blockHeight = 50;
        if ($pdf->GetY() + $blockHeight > 270) {
            $pdf->AddPage();
        }

        $startY = $pdf->GetY();
        $imgWidth = 35;
        $imgHeight = 35;
        $imgX = 15;
        $textX = 55;
        $textWidth = 140;

        // Image column
        $imagePath = !empty($i['itemImagePath'])
            ? $_SERVER['DOCUMENT_ROOT'] . '/ObjectCollector-TW/src/' . $i['itemImagePath']
            : null;

        if ($imagePath && file_exists($imagePath)) {
            $ext = strtolower(pathinfo($imagePath, PATHINFO_EXTENSION));
            $fpdfType = match($ext) {
                'jpg', 'jpeg' => 'JPEG',
                'png'         => 'PNG',
                default       => null
            };
            if ($fpdfType) {
                $pdf->Image($imagePath, $imgX, $startY, $imgWidth, $imgHeight);
            } else {
                $pdf->SetXY($imgX, $startY);
                $pdf->SetFont('Arial', 'I', 8);
                $pdf->Cell($imgWidth, $imgHeight, 'Fara imagine', 1, 0, 'C');
            }
        } else {
            $pdf->SetXY($imgX, $startY);
            $pdf->SetFont('Arial', 'I', 8);
            $pdf->SetTextColor(150, 150, 150);
            $pdf->Cell($imgWidth, $imgHeight, 'Fara imagine', 1, 0, 'C');
            $pdf->SetTextColor(0, 0, 0);
        }

        // Text block
        $pdf->SetXY($textX, $startY);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->Cell($textWidth, 7, $i['itemName'], 0, 1);

        $pdf->SetX($textX);
        $pdf->SetFont('Arial', '', 10);
        $pdf->Cell($textWidth, 6, 'Categorie: ' . $i['itemCategory'], 0, 1);

        $pdf->SetX($textX);
        $pdf->Cell($textWidth, 6, 'Valoare: ' . ($i['marketValue'] ? $i['marketValue'] . ' RON' : '—'), 0, 1);

        $pdf->SetX($textX);
        $pdf->Cell($textWidth, 6, 'Tara: ' . ($i['originCountry'] ?: '—'), 0, 1);

        $pdf->SetX($textX);
        $pdf->Cell($textWidth, 6, 'Perioada: ' . ($i['usagePeriod'] ?: '—'), 0, 1);

        $pdf->SetX($textX);
        $pdf->Cell($textWidth, 6, 'Eticheta originala: ' . ($i['hasOriginalLabel'] ? 'Da' : 'Nu'), 0, 1);

        // History (can be long, use MultiCell)
        if (!empty($i['itemHistory'])) {
            $pdf->SetX($textX);
            $pdf->SetFont('Arial', 'I', 9);
            $pdf->MultiCell($textWidth, 5, 'Istoric: ' . $i['itemHistory'], 0, 'L');
        }

        // Separator line
        $pdf->SetY(max($pdf->GetY(), $startY + $imgHeight) + 4);
        $pdf->Line(15, $pdf->GetY(), 195, $pdf->GetY());
        $pdf->Ln(4);
    }

    $pdf->Output('D', "inventar_$colId.pdf");
}
?>