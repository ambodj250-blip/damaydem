<?php

require('fpdf/fpdf.php');

$depart = $_GET['depart'];
$destination = $_GET['destination'];
$date = $_GET['date'];
$places = $_GET['places'];
$bus = $_GET['bus'];
$siege = $_GET['siege'];

$pdf = new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',20);

$pdf->Cell(200,10,'DAMAY DEM',0,1,'C');

$pdf->Ln(10);

$pdf->SetFont('Arial','',14);

$pdf->Cell(50,10,'Depart : '.$depart,0,1);

$pdf->Cell(50,10,'Destination : '.$destination,0,1);

$pdf->Cell(50,10,'Date : '.$date,0,1);

$pdf->Cell(50,10,'Places : '.$places,0,1);

$pdf->Cell(50,10,'Bus : '.$bus,0,1);

$pdf->Cell(50,10,'Siege : '.$siege,0,1);

$pdf->Ln(20);

$pdf->Cell(200,10,'Bon voyage avec Damay Dem',0,1,'C');

$pdf->Output();

?>