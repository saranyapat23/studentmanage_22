<?php
include "../config/db.php";
require('../fpdf/fpdf.php');
include "includes/auth_secure.php"; 
class PDF extends FPDF {
    function Header() {
        $this->AddFont('THSarabunNew','','THSarabunNew.php');
        $this->SetFont('THSarabunNew', '', 16);
        $this->Cell(0, 10, iconv('UTF-8','cp874','รายงานข้อมูลนักเรียน'), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('THSarabunNew', '', 12);
        $this->Cell(0, 10, iconv('UTF-8','cp874','หน้าที่ '.$this->PageNo()), 0, 0, 'C');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();

$pdf->AddFont('THSarabunNew','','THSarabunNew.php');
$pdf->SetFont('THSarabunNew', '', 14);

$colWidth = [20, 60, 20, 40, 20];
$tableWidth = array_sum($colWidth);
$pageWidth = $pdf->GetPageWidth();
$marginLeft = ($pageWidth - $tableWidth) / 2;

// หัวตาราง
$pdf->SetFont('THSarabunNew','',14);
$pdf->SetX($marginLeft);
$pdf->Cell($colWidth[0],10,iconv('UTF-8','cp874','ID'),1,0,'C');
$pdf->Cell($colWidth[1],10,iconv('UTF-8','cp874','ชื่อ-สกุล'),1,0,'C');
$pdf->Cell($colWidth[2],10,iconv('UTF-8','cp874','เพศ'),1,0,'C');
$pdf->Cell($colWidth[3],10,iconv('UTF-8','cp874','วันเกิด'),1,0,'C');
$pdf->Cell($colWidth[4],10,iconv('UTF-8','cp874','GPA'),1,1,'C');

// ดึงข้อมูลจาก DB
$sql = "SELECT StudentID, FullName, Gender, BirthDate, GPA FROM students";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $pdf->SetFont('THSarabunNew','',14);
    $pdf->SetX($marginLeft);
    $pdf->Cell($colWidth[0],10,iconv('UTF-8','cp874',$row['StudentID']),1,0,'C');
    $pdf->Cell($colWidth[1],10,iconv('UTF-8','cp874',$row['FullName']),1,0,'L');
    $pdf->Cell($colWidth[2],10,iconv('UTF-8','cp874',$row['Gender']),1,0,'C');
    $pdf->Cell($colWidth[3],10,iconv('UTF-8','cp874',$row['BirthDate']),1,0,'C');
    $pdf->Cell($colWidth[4],10,iconv('UTF-8','cp874',$row['GPA']),1,1,'C');
}

$pdf->Output('I','student_report.pdf');
?>
