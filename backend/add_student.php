<?php
// backend/add_student.php

// DB Connection
$conn = new mysqli("localhost", "root", "", "school_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get POST data
$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password
$parent_name = $_POST['parent_name'];
$phone = $_POST['phone'];
$class = $_POST['class'];
$address = $_POST['address'];

// Check if email already exists
$check = $conn->prepare("SELECT * FROM students WHERE email=?");
$check->bind_param("s", $email);
$check->execute();
$result = $check->get_result();
if($result->num_rows > 0){
    echo "<script>alert('Email already registered'); window.location='../student_register.html';</script>";
    exit();
}

// Insert into DB
$stmt = $conn->prepare("INSERT INTO students (name,email,password,parent_name,phone,class,address) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("sssssis", $name, $email, $password, $parent_name, $phone, $class, $address);

if($stmt->execute()){
    echo "<script>alert('Registration Successful!'); window.location='../student_login.html';</script>";
}else{
    echo "<script>alert('Error: Try Again'); window.location='../student_register.html';</script>";
}

$stmt->close();
$conn->close();
?>
