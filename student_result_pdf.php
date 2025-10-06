<?php
session_start();
if(!isset($_SESSION['student_id'])){
    header("Location: student_login.html"); 
    exit();
}

require('backend/fpdf.php'); // FPDF library
$conn = new mysqli("localhost","root","","school_db");
$student_id = $_SESSION['student_id'];

// Fetch student info
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();

// Fetch results entered by staff
$results = $conn->query("SELECT * FROM results WHERE student_id='$student_id' ORDER BY exam_date ASC");

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();

// School Logo
$pdf->Image('backend/school_logo.png',10,10,30); 

// School Name
$pdf->SetY(15);
$pdf->SetFont('Arial','B',20);
$pdf->Cell(0,10,'Sone Rising School',0,1,'C');

// Title
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,'STUDENT RESULT',0,1,'C');

// Student Info
$pdf->Ln(5);
$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Student Name:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,$student['name'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Roll No:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,$student['roll_no'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->Cell(50,8,'Class:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(0,8,$student['class'],0,1);

// Table Header
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(200,200,200);
$pdf->Cell(70,10,'Subject',1,0,'C',true);
$pdf->Cell(40,10,'Marks Obtained',1,0,'C',true);
$pdf->Cell(40,10,'Total Marks',1,0,'C',true);
$pdf->Cell(40,10,'Percentage',1,0,'C',true);
$pdf->Cell(30,10,'Grade',1,1,'C',true);

// Table Data
$pdf->SetFont('Arial','',12);
$total_obtained = 0;
$total_marks = 0;

while($row = $results->fetch_assoc()){
    $percentage = ($row['marks_obtained']/$row['total_marks'])*100;
    
    if($percentage>=90) $grade='A+';
    elseif($percentage>=75) $grade='A';
    elseif($percentage>=60) $grade='B';
    elseif($percentage>=50) $grade='C';
    else $grade='F';

    $pdf->Cell(70,8,$row['subject'],1,0,'C');
    $pdf->Cell(40,8,$row['marks_obtained'],1,0,'C');
    $pdf->Cell(40,8,$row['total_marks'],1,0,'C');
    $pdf->Cell(40,8,number_format($percentage,2).'%',1,0,'C');
    $pdf->Cell(30,8,$grade,1,1,'C');

    $total_obtained += $row['marks_obtained'];
    $total_marks += $row['total_marks'];
}

// Total & Overall Percentage
if($total_marks > 0){
    $overall_percentage = ($total_obtained/$total_marks)*100;
} else {
    $overall_percentage = 0;
}

$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(70,8,'TOTAL',1,0,'C');
$pdf->Cell(40,8,$total_obtained,1,0,'C');
$pdf->Cell(40,8,$total_marks,1,0,'C');
$pdf->Cell(40,8,number_format($overall_percentage,2).'%',1,0,'C');
$pdf->Cell(30,8,'',1,1,'C');

// Footer
$pdf->Ln(10);
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Authorized Signatory',0,1,'R');

// Output PDF
$pdf->Output('I','Result_'.$student['roll_no'].'.pdf');
?>
