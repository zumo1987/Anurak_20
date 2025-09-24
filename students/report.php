<?php require dirname(__DIR__) . '/auth_secure.php'; ?>
<?php
include "../config/db.php";
require "../fpdf/fpdf.php";
 
class PDF extends FPDF {
    // header
    function Header() {
        $this->AddFont('THSarabunNew', '', 'THSarabunNew.php');
        $this->SetFont('THSarabunNew', '', 16);
        $this->Cell(0, 10, iconv('UTF-8', 'cp874', 'ระบบรายงานของโรงเรียน'), 0, 1, 'C');
        $this->Ln(2);
    }
 
    // footer
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('THSarabunNew', '', 12);
        $this->Cell(0, 10, iconv('UTF-8', 'cp874', 'หน้า ') . $this->PageNo(), 0, 0, 'C');
    }
}
 
$pdf = new PDF('P', 'mm', 'A4');
$pdf->AddPage();
 
// เพิ่มฟอนต์ (ต้องมีไฟล์ THSarabunNew.php ใน fpdf/font/)
$pdf->AddFont('THSarabunNew', '', 'THSarabunNew.php');
$pdf->AddFont('THSarabunNew', 'B', 'THSarabunNew.php');
 
// ชื่อรายงาน
$pdf->SetFont('THSarabunNew', 'B', 18);
$pdf->Cell(0, 8, iconv('UTF-8', 'cp874', 'รายงานรายชื่อนักเรียน'), 0, 1, 'C');
$pdf->Ln(4);
 
// กำหนดความกว้างคอลัมน์และคำนวณให้ตรงกลาง
$colWidths = [20, 60, 20, 40, 20];
$tableWidth = array_sum($colWidths);
$pageWidth = $pdf->GetPageWidth(); // ความกว้างหน้ากระดาษทั้งหมด
$marginLeft = ($pageWidth - $tableWidth) / 2; // ตำแหน่งเริ่ม X เพื่อให้ตารางอยู่ตรงกลางหน้า
 
// หัวตาราง
$pdf->SetFont('THSarabunNew', 'B', 14);
$pdf->SetX($marginLeft);
$pdf->Cell($colWidths[0], 10, iconv('UTF-8', 'cp874', 'ID'), 1, 0, 'C');
$pdf->Cell($colWidths[1], 10, iconv('UTF-8', 'cp874', 'ชื่อ-สกุล'), 1, 0, 'C');
$pdf->Cell($colWidths[2], 10, iconv('UTF-8', 'cp874', 'เพศ'), 1, 0, 'C');
$pdf->Cell($colWidths[3], 10, iconv('UTF-8', 'cp874', 'วันเกิด'), 1, 0, 'C');
$pdf->Cell($colWidths[4], 10, iconv('UTF-8', 'cp874', 'GPA'), 1, 1, 'C');
 
// ดึงข้อมูลจาก DB (ตัวอย่าง mysqli)
$sql = "SELECT StudentID, FullName, Gender, BirthDate, GPA FROM students";
$result = $conn->query($sql);
 
$pdf->SetFont('THSarabunNew', '', 14);
while ($row = $result->fetch_assoc()) {
    $pdf->SetX($marginLeft);
    $pdf->Cell($colWidths[0], 10, iconv('UTF-8', 'cp874', $row['StudentID']), 1, 0, 'C');
    $pdf->Cell($colWidths[1], 10, iconv('UTF-8', 'cp874', $row['FullName']), 1, 0, 'L');
    $pdf->Cell($colWidths[2], 10, iconv('UTF-8', 'cp874', $row['Gender']), 1, 0, 'C');
    $pdf->Cell($colWidths[3], 10, iconv('UTF-8', 'cp874', $row['BirthDate']), 1, 0, 'C');
    $pdf->Cell($colWidths[4], 10, iconv('UTF-8', 'cp874', $row['GPA']), 1, 1, 'C');
}
 
$pdf->Output('I', 'student_report.pdf');
?>