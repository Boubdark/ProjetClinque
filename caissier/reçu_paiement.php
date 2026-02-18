<?php
ob_start(); // tampon de sortie
session_start();
require_once 'config/traitement.php';
require_once '../vendor/fpdf186/fpdf.php';

if (!isset($_SESSION['infoUser']) || $_SESSION['infoUser']['role'] !== 'caissier') {
    die('Accès refusé');
}

if (!isset($_GET['id_consultation'])) die('ID consultation manquant');

$id_consultation = intval($_GET['id_consultation']);

// Récupérer consultation + infos patient
$consultation = getConsultationWithPatient($id_consultation);
if (!$consultation) die('Consultation introuvable');

// Récupérer dernier paiement
$pdo = bdd();
$stmt = $pdo->prepare("SELECT * FROM paiements WHERE id_patient = ? ORDER BY date_paiement DESC LIMIT 1");
$stmt->execute([$consultation['id_patient']]);
$paiement = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$paiement) die('Paiement introuvable');

$datePaiement = date('d/m/Y H:i', strtotime($paiement['date_paiement']));

// Création du PDF
$pdf = new FPDF('P','mm','A5');
$pdf->AddPage();

// Logo
$logoPath = '/images/logo.png';
if(file_exists($logoPath)) {
    $pdf->Image($logoPath, 10, 6, 30);
}

$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10, utf8_decode('Reçu de Paiement'),0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, utf8_decode('BM_CONNECT'),0,1,'C');
$pdf->Ln(5);

// Infos patient
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Patient :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, utf8_decode($consultation['nom_patient']),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Numéro Carnet :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, utf8_decode($consultation['numero_carnet'] ?? '—'),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Service :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, utf8_decode($consultation['nom_service'] ?? '—'),0,1);
$pdf->Ln(5);

// Infos paiement
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Montant :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, number_format($paiement['montant'],2,',',' ').' GNF',0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Mode de paiement :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, utf8_decode($paiement['mode_paiement']),0,1);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,6, utf8_decode('Date :'),0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,6, $datePaiement,0,1);
$pdf->Ln(10);

// Footer
$pdf->SetFont('Arial','I',10);
$pdf->Cell(0,6, utf8_decode('Signature du Caissier'),0,1,'R');

// PDF dans le navigateur
$pdf->Output('I','recu_paiement_'.$id_consultation.'.pdf');
exit;
