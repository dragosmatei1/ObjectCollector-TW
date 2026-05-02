<?php
require 'config.php';
require 'fpdf.php'; 

$colId = $_GET['id'];
$type = $_GET['type'];

$stmt = $pdo->prepare("SELECT * FROM items WHERE collectionId = ?");
$stmt->execute([$colId]);
$items = $stmt->fetchAll();

if ($type === 'csv') {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="colectie_'.$colId.'.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Nume', 'Categorie', 'Valoare', 'Tara']);
    foreach ($items as $i) fputcsv($out, [$i['itemName'], $i['itemCategory'], $i['marketValue'], $i['originCountry']]);
    fclose($out);
} 
elseif ($type === 'pdf') {
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10,"Raport Inventar - Colectia #$colId",0,1,'C');
    $pdf->Ln(10);
    $pdf->SetFont('Arial','B',12);
    $pdf->Cell(60,10,'Nume',1); 
    $pdf->Cell(40,10,'Categorie',1);
    $pdf->Cell(40,10,'Valoare',1);
    $pdf->Ln();
    $pdf->SetFont('Arial','',12);
    foreach ($items as $i) {
        $pdf->Cell(60,10,$i['itemName'],1);
        $pdf->Cell(40,10,$i['itemCategory'],1);
        $pdf->Cell(40,10,$i['marketValue'],1);
        $pdf->Ln();
    }
    $pdf->Output('D', "inventar_$colId.pdf");
}
?>