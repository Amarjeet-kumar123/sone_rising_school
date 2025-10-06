<?php
// Run this once to create the Principal account
$host = "localhost";
$user = "root";
$pass = "";  // XAMPP me agar password hai to yahan daalein
$dbname = "school_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Principal info
$email = "principal@gmail.com";
$name  = "Principal";
$role  = "Director";
$plain_password = "Principal@123";

// Check if already exists
$stmt = $conn->prepare("SELECT id FROM staff WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows > 0) {
    echo "Principal account already exists!";
    exit;
}

// Insert with hashed password
$hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
$insert = $conn->prepare("INSERT INTO staff (name,email,password,role) VALUES (?,?,?,?)");
$insert->bind_param("ssss", $name, $email, $hashed_password, $role);

if ($insert->execute()) {
    echo "Principal account created successfully!";
} else {
    echo "Error: " . $conn->error;
}

$insert->close();
$conn->close();
?>
