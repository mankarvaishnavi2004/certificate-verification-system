<?php
session_start();
include("db.php");

/* STOP ERRORS FROM BREAKING PDF */
error_reporting(0);

if(!isset($_SESSION['user'])){
    die("Login first");
}

require('fpdf.php');

$user_id = $_SESSION['user'];

$res = $conn->query("SELECT * FROM users WHERE id=$user_id");
$row = $res->fetch_assoc();

/* FIX: Use DB value safely */
$cert_id = isset($row['cert_id']) ? $row['cert_id'] : "N/A";
$email = $row['email'];
$date = date("d-m-Y");

/* CREATE PDF */
$pdf = new FPDF('L','mm','A4');
$pdf->AddPage();

/* BORDER */
$pdf->Rect(10,10,277,190);

/* TITLE */
$pdf->SetFont('Arial','B',30);
$pdf->Cell(0,30,'Certificate of Completion',0,1,'C');

/* TEXT */
$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10,'This is to certify that',0,1,'C');

/* NAME */
$pdf->SetFont('Arial','B',22);
$pdf->Cell(0,15,$email,0,1,'C');

/* COURSE */
$pdf->SetFont('Arial','',16);
$pdf->Cell(0,10,'has successfully completed training in',0,1,'C');

$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'Web Development Internship',0,1,'C');

/* SPACE */
$pdf->Ln(10);

/* CERT ID */
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Certificate ID: '.$cert_id,0,1,'C');

/* DATE */
$pdf->Cell(0,10,'Date: '.$date,0,1,'C');

/* SIGN */
$pdf->Ln(20);
$pdf->Cell(0,10,'Authorized Signature',0,1,'R');

$pdf->Output();
?>