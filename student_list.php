<?php
session_start();
if(!isset($_SESSION['staff_id'])){
    header("Location: staff_login.html");
    exit();
}

$conn = new mysqli("localhost","root","","school_db");

// Add new student
if(isset($_POST['add_student'])){
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $dob = $_POST['dob'];

    $stmt = $conn->prepare("INSERT INTO students (name, roll_no, class, section, dob) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss",$name,$roll_no,$class,$section,$dob);
    $stmt->execute();
    $stmt->close();
    header("Location: student_list.php");
}

// Delete student
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM students WHERE id='$id'");
    header("Location: student_list.php");
}

// Update student
if(isset($_POST['update_student'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $roll_no = $_POST['roll_no'];
    $class = $_POST['class'];
    $section = $_POST['section'];
    $dob = $_POST['dob'];

    $stmt = $conn->prepare("UPDATE students SET name=?, roll_no=?, class=?, section=?, dob=? WHERE id=?");
    $stmt->bind_param("sssssi",$name,$roll_no,$class,$section,$dob,$id);
    $stmt->execute();
    $stmt->close();
    header("Location: student_list.php");
}

// Fetch all students
$students = $conn->query("SELECT * FROM students ORDER BY class, section, name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Students - Staff Dashboard</title>
<link rel="stylesheet" href="css/style.css">
<style>
body{font-family:Arial, sans-serif;background:#f7f7f7;}
.container{max-width:1000px;margin:40px auto;background:#fff;padding:30px;border-radius:12px;box-shadow:0 0 15px rgba(0,0,0,0.2);}
h2{text-align:center;color:#1264d0;margin-bottom:20px;}
table{width:100%;border-collapse:collapse;}
table,th,td{border:1px solid #ccc;}
th,td{padding:10px;text-align:center;}
tr:hover{background:#f0f0f0;}
button{padding:8px 12px;margin:2px;border:none;border-radius:4px;background:#1264d0;color:#fff;cursor:pointer;transition:0.3s;}
button:hover{background:#0a3fa0;}
form{margin-bottom:20px;}
input,select{padding:6px;margin:2px;width:100%;}
.modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);}
.modal-content{background:#fff;margin:100px auto;padding:20px;border-radius:8px;max-width:500px;position:relative;}
.close{position:absolute;top:10px;right:15px;font-size:20px;cursor:pointer;}
</style>
</head>
<body>

<div class="container">
    <h2>Manage Students</h2>

    <!-- Add Student Form -->
    <form method="POST">
        <h3>Add New Student</h3>
        <input type="text" name="name" placeholder="Name" required>
        <input type="text" name="roll_no" placeholder="Roll No" required>
        <input type="text" name="class" placeholder="Class" required>
        <input type="text" name="section" placeholder="Section" required>
        <input type="date" name="dob" placeholder="DOB" required>
        <button type="submit" name="add_student">Add Student</button>
    </form>

    <!-- Students Table -->
    <table>
        <tr>
            <th>Name</th>
            <th>Roll No</th>
            <th>Class</th>
            <th>Section</th>
            <th>DOB</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $students->fetch_assoc()){ ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['roll_no']; ?></td>
            <td><?php echo $row['class']; ?></td>
            <td><?php echo $row['section']; ?></td>
            <td><?php echo $row['dob']; ?></td>
            <td>
                <button onclick="editStudent(<?php echo $row['id']; ?>,'<?php echo $row['name']; ?>','<?php echo $row['roll_no']; ?>','<?php echo $row['class']; ?>','<?php echo $row['section']; ?>','<?php echo $row['dob']; ?>')">Edit</button>
                <a href="student_list.php?delete=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure?')"><button>Delete</button></a>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>

<!-- Edit Modal -->
<div class="modal" id="editModal">
    <div class="modal-content">
        <span class="close" onclick="document.getElementById('editModal').style.display='none'">&times;</span>
        <h3>Edit Student</h3>
        <form method="POST">
            <input type="hidden" name="id" id="edit_id">
            <input type="text" name="name" id="edit_name" placeholder="Name" required>
            <input type="text" name="roll_no" id="edit_roll_no" placeholder="Roll No" required>
            <input type="text" name="class" id="edit_class" placeholder="Class" required>
            <input type="text" name="section" id="edit_section" placeholder="Section" required>
            <input type="date" name="dob" id="edit_dob" placeholder="DOB" required>
            <button type="submit" name="update_student">Update Student</button>
        </form>
    </div>
</div>

<script>
function editStudent(id,name,roll,class_name,section,dob){
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_roll_no').value = roll;
    document.getElementById('edit_class').value = class_name;
    document.getElementById('edit_section').value = section;
    document.getElementById('edit_dob').value = dob;
    document.getElementById('editModal').style.display='block';
}
</script>

</body>
</html>
