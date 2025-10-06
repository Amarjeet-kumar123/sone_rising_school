<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: staff_login.html");
    exit();
}
$conn = new mysqli("localhost","root","","school_db");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $date = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO notices (title, description, date) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $description, $date);
    if($stmt->execute()){
        echo "<script>alert('Notice added successfully'); window.location='staff_dashboard.php';</script>";
    } else {
        echo "<script>alert('Error adding notice');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Notice</title>
<link rel="stylesheet" href="css/style.css">
<style>
body{
    font-family: Poppins, sans-serif;
    background: #f0f4f8;
    display:flex; justify-content:center; align-items:center; height:100vh;
}
form{
    background:#fff; padding:30px; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);
    width:400px;
}
h2{text-align:center; color:#333;}
input, textarea{
    width:100%; margin:10px 0; padding:10px; border:1px solid #ccc; border-radius:8px;
}
button{
    background:#007BFF; color:white; border:none; padding:10px 15px; border-radius:8px; cursor:pointer;
}
button:hover{background:#0056b3;}
</style>
</head>
<body>
<form method="POST">
    <h2>Add New Notice</h2>
    <input type="text" name="title" placeholder="Enter Notice Title" required>
    <textarea name="description" placeholder="Enter Notice Description" rows="4" required></textarea>
    <button type="submit">Add Notice</button>
</form>
</body>
</html>
