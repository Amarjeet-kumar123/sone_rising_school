<?php
session_start();

// -------------------- DB Connection --------------------
$host = "localhost";
$user = "root";
$pass = ""; // agar XAMPP me password hai to yahan dalein
$dbname = "school_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// -------------------- Get POST data --------------------
$email = trim($_POST['email']);
$password = trim($_POST['password']);

if(empty($email) || empty($password)){
    echo "<script>alert('Please enter Email and Password'); window.location='../staff_login.html';</script>";
    exit();
}

// -------------------- Check credentials --------------------
$stmt = $conn->prepare("SELECT id, name, password, role FROM staff WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows == 1){
    $row = $result->fetch_assoc();

    // Verify password
    if(password_verify($password, $row['password'])){
        // Login success
        $_SESSION['staff_id']   = $row['id'];
        $_SESSION['staff_name'] = $row['name'];
        $_SESSION['staff_role'] = $row['role'];

        // Redirect to dashboard
        header("Location: ../staff_dashboard.php");
        exit();
    } else {
        // Incorrect password
        echo "<script>alert('Incorrect Password'); window.location='../staff_login.html';</script>";
    }
} else {
    // Email not registered
    echo "<script>
        if(confirm('Email not registered. Do you want to create a Principal account now?')){
            window.location='create_principal.php';
        } else {
            window.location='../staff_login.html';
        }
    </script>";
}

// -------------------- Close --------------------
$stmt->close();
$conn->close();
?>
