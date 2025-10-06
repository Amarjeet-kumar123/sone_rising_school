<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: ../staff_login.html");
    exit();
}

require('fpdf.php'); // Include FPDF

$conn = new mysqli("localhost", "root", "", "school_db");
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_name = $conn->real_escape_string($_POST['student_name']);
    $roll_no = $conn->real_escape_string($_POST['roll_no']);
    $class = $conn->real_escape_string($_POST['class']);
    $total_fee = floatval($_POST['total_fee']);
    $amount_paid = floatval($_POST['amount_paid']);
    $due_amount = $total_fee - $amount_paid;

    // Check if student exists
    $check = $conn->query("SELECT id FROM students WHERE roll_no='$roll_no' AND class='$class' LIMIT 1");
    if ($check->num_rows > 0) {
        $student = $check->fetch_assoc();
        $student_id = $student['id'];
    } else {
        // Insert student
        $conn->query("INSERT INTO students (name, roll_no, class) VALUES ('$student_name', '$roll_no', '$class')");
        $student_id = $conn->insert_id;
    }

    // Insert fee record
    $conn->query("INSERT INTO fees (student_id, total_fee, amount_paid, due_amount, payment_date) 
                  VALUES ($student_id, $total_fee, $amount_paid, $due_amount, NOW())");

    $conn->close();

    // -------------------
    // Generate PDF
    // -------------------
$pdf = new FPDF();
$pdf->AddPage();

// --- Logo ---
$pdf->Image('school_logo.png', 10, 10, 30); // Logo path
$pdf->SetY(15);

// --- School Name + Receipt ---
$pdf->SetFont('Arial','B',18);
$pdf->Cell(0,10,'Sone Rising School',0,1,'C');
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'FEE RECEIPT',0,1,'C');

// --- Receipt Number ---
$receipt_no = "SRF-".date('Ymd')."-".$student_id; // example
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,8,'Receipt No: '.$receipt_no,0,1,'R');

// --- Payment Date ---
$pdf->Cell(0,8,'Payment Date: '.date('d-m-Y H:i'),0,1,'R');
$pdf->Ln(5);

// --- Student Details ---
$pdf->SetFont('Arial','',12);
$pdf->Cell(40,8,'Student Name:',0,0);
$pdf->Cell(0,8,$student_name,0,1);

$pdf->Cell(40,8,'Roll No:',0,0);
$pdf->Cell(0,8,$roll_no,0,1);

$pdf->Cell(40,8,'Class:',0,0);
$pdf->Cell(0,8,$class,0,1);
$pdf->Ln(5);

// --- Fee Details Table ---
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,8,'Particulars',1,0,'C');
$pdf->Cell(40,8,'Amount',1,1,'C');

$pdf->SetFont('Arial','',12);
$pdf->Cell(80,8,'Total Fee',1,0);
$pdf->Cell(40,8,$total_fee,1,1,'C');

$pdf->Cell(80,8,'Amount Paid',1,0);
$pdf->Cell(40,8,$amount_paid,1,1,'C');

$pdf->Cell(80,8,'Due Amount',1,0);
$pdf->Cell(40,8,$due_amount,1,1,'C');

$pdf->Ln(20);

// --- Footer / Signature ---
$pdf->Cell(0,8,'Thank You for Your Payment!',0,1,'C');
$pdf->Cell(0,8,'Authorized Signatory',0,1,'R');

// --- Output PDF ---
$pdf->Output('I','FeeReceipt_'.$roll_no.'.pdf'); // Inline display
exit();

}
?>
