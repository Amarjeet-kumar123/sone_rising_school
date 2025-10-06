<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: ../staff_login.html"); exit();
}

$conn = new mysqli("localhost","root","","school_db");

$student_id = $_POST['student_id'];
$exam_date = $_POST['exam_date'];
$subjects = $_POST['subject_name'];
$marks_obtained = $_POST['marks_obtained'];
$total_marks = $_POST['total_marks'];

for($i=0; $i<count($subjects); $i++){
    $sub = $conn->real_escape_string($subjects[$i]);
    $obt = (int)$marks_obtained[$i];
    $total = (int)$total_marks[$i];

    $conn->query("INSERT INTO results(student_id, subject, marks_obtained, total_marks, exam_date)
                  VALUES('$student_id','$sub','$obt','$total','$exam_date')");
}

$conn->close();
echo "<script>alert('Results Added Successfully'); window.location='../add_result.php';</script>";
?>
