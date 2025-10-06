<?php
// backend/student_login.php
session_start();

// DB Connection
$conn = new mysqli("localhost", "root", "", "school_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$email = $_POST['email'];
$password = $_POST['password'];

// Check credentials
$stmt = $conn->prepare("SELECT id, name, password FROM students WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 1){
    $row = $result->fetch_assoc();
    if(password_verify($password, $row['password'])){
        // Login success
      // Login successful
$_SESSION['student_id'] = $row['id'];
$_SESSION['student_name'] = $row['name'];
header("Location: ../student_dashboard.php");  // Redirect to root folder dashboard
exit();

  // Redirect to dashboard

    }else{
        echo "<script>alert('Incorrect Password'); window.location='../student_login.html';</script>";
    }
}else{
    echo "<script>alert('Email not registered'); window.location='../student_login.html';</script>";
}

$stmt->close();
$conn->close();
?>
