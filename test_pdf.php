<?php
require_once(__DIR__ . '/vendor/fpdf186/fpdf.php');


$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'Bonjour, ceci est un test PDF',0,1,'C');
$pdf->Output();
