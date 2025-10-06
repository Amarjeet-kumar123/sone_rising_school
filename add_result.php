<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: staff_login.html"); exit();
}

$conn = new mysqli("localhost","root","","school_db");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student Result - Sone Rising School</title>
<link rel="stylesheet" href="css/style.css">
<style>
body { font-family: Arial,sans-serif; background:#f0f4f8; }
.container { max-width:700px; margin:40px auto; background:#fff; padding:30px; border-radius:12px; box-shadow:0 5px 15px rgba(0,0,0,0.2);}
h2 { text-align:center; color:#1264d0; margin-bottom:25px;}
label { display:block; margin-top:10px; font-weight:bold;}
input, select { width:100%; padding:8px; margin:5px 0 15px 0; border-radius:6px; border:1px solid #ccc;}
button { padding:12px; width:100%; background:#1264d0; color:#fff; border:none; border-radius:8px; cursor:pointer; font-size:16px;}
button:hover { background:#0a3fa0;}
.subject-row { display:flex; gap:10px; margin-bottom:10px;}
.subject-row input { flex:1; }
.add-subject { margin-bottom:20px; cursor:pointer; color:#1264d0; text-decoration:underline;}
</style>
<script>
function addSubjectRow(){
    const container = document.getElementById('subjects-container');
    const div = document.createElement('div');
    div.className = 'subject-row';
    div.innerHTML = `<input type="text" name="subject_name[]" placeholder="Subject Name" required>
                     <input type="number" name="marks_obtained[]" placeholder="Marks Obtained" required>
                     <input type="number" name="total_marks[]" placeholder="Full Marks" required>`;
    container.appendChild(div);
}
</script>
</head>
<body>

<div class="container">
    <h2>Add Student Result</h2>

    <form action="backend/add_result_process.php" method="POST">
        <label for="student_id">Select Student:</label>
        <select name="student_id" id="student_id" required>
            <option value="">--Select--</option>
            <?php
            $students = $conn->query("SELECT id, name, class, roll_no FROM students ORDER BY class, name");
            while($row = $students->fetch_assoc()){
                echo "<option value='{$row['id']}'>{$row['name']} - Roll: {$row['roll_no']} - Class: {$row['class']}</option>";
            }
            ?>
        </select>

        <label for="exam_date">Exam Date:</label>
        <input type="date" name="exam_date" required>

        <h3>Subjects:</h3>
        <div id="subjects-container">
            <div class="subject-row">
                <input type="text" name="subject_name[]" placeholder="Subject Name" required>
                <input type="number" name="marks_obtained[]" placeholder="Marks Obtained" required>
                <input type="number" name="total_marks[]" placeholder="Full Marks" required>
            </div>
        </div>
        <p class="add-subject" onclick="addSubjectRow()">+ Add another subject</p>

        <button type="submit">Submit Results</button>
    </form>
</div>

</body>
</html>
