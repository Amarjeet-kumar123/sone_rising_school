<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: staff_login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Fee - Staff</title>
<link rel="stylesheet" href="css/style.css">
<style>
    body { font-family: Arial; background: #f7f7f7; }
    .section { max-width: 900px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1);}
    h2 { text-align: center; color: #1264d0; margin-bottom: 20px;}
    form { display: grid; grid-template-columns: 1fr 1fr; gap: 15px 30px;}
    label { font-weight: bold; }
    input { padding: 10px; border-radius: 5px; border: 1px solid #ccc; width: 100%; }
    button { grid-column: 1 / -1; padding: 12px; background-color: #1264d0; color: #fff; border: none; border-radius: 6px; cursor: pointer; font-size: 16px;}
    button:hover { background-color: #0a3fa0; }
</style>
</head>
<body>

<section class="section">
    <h2>Manage Student Fee</h2>
    <form action="backend/manage_fee.php" method="POST">
        <div>
            <label for="student_name">Student Name:</label>
            <input type="text" name="student_name" id="student_name" required>
        </div>
        <div>
            <label for="roll_no">Roll No:</label>
            <input type="text" name="roll_no" id="roll_no" required>
        </div>
        <div>
            <label for="class">Class:</label>
            <input type="text" name="class" id="class" required>
        </div>
        <div>
            <label for="total_fee">Total Fee:</label>
            <input type="number" name="total_fee" id="total_fee" required>
        </div>
        <div>
            <label for="amount_paid">Amount Paid:</label>
            <input type="number" name="amount_paid" id="amount_paid" required>
        </div>
        <button type="submit">Submit Fee</button>
    </form>
</section>

</body>
</html>
