<?php
session_start();
include "config.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin-login.php");
    exit;
}

require_once('tcpdf-main/tcpdf.php');

/* FETCH ALERTS */
$query = mysqli_query($conn,"
SELECT alerts.*, users.name 
FROM alerts 
LEFT JOIN users ON users.id=alerts.user_id
ORDER BY alerts.id DESC
");

/* CREATE PDF */
$pdf = new TCPDF();
$pdf->AddPage();

$pdf->SetFont('helvetica','B',16);
$pdf->Cell(0,10,'Cyber Security Alerts Report',0,1,'C');

$pdf->Ln(5);

/* TABLE HEADER */
$pdf->SetFont('helvetica','B',10);

$pdf->Cell(40,10,'User',1);
$pdf->Cell(70,10,'Alert',1);
$pdf->Cell(25,10,'Severity',1);
$pdf->Cell(40,10,'Date',1);
$pdf->Ln();

/* TABLE DATA */
$pdf->SetFont('helvetica','',9);

while($row = mysqli_fetch_assoc($query)){

$user = $row['name'] ? $row['name'] : 'Unknown';

$pdf->Cell(40,10,$user,1);
$pdf->Cell(70,10,$row['alert_text'],1);
$pdf->Cell(25,10,ucfirst($row['severity']),1);
$pdf->Cell(40,10,date("d M Y",strtotime($row['created_at'])),1);
$pdf->Ln();
}

/* OUTPUT PDF */
$pdf->Output('alerts-report.pdf','D');
?>