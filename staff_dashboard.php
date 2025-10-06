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
<title>Staff Dashboard - Sone Rising School</title>
<link rel="stylesheet" href="css/style.css">
<style>
body { font-family: Arial, sans-serif; background: #f7f7f7; margin:0; padding:0;}
header { display: flex; justify-content: space-between; align-items: center; padding: 20px; background: #1264d0; color: #fff; }
header h1 { margin: 0; font-size: 24px; }
header a { color: #fff; text-decoration: none; padding: 8px 12px; background: #0a3fa0; border-radius: 5px; }
header a:hover { background: #082e70; }
.section { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 0 15px rgba(0,0,0,0.2); }
.section h2 { color: #1264d0; text-align: center; margin-bottom:30px; }
ul { list-style: none; padding: 0; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;}
ul li { margin: 0; }
ul li a { display: block; padding: 18px; background: #1264d0; color: #fff; border-radius: 8px; text-decoration: none; text-align: center; font-size: 18px; transition:0.3s; }
ul li a:hover { background: #0a3fa0; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.2); }
footer { text-align:center; margin-top:40px; color:#555; font-size:14px;}
@media(max-width:600px){ ul { grid-template-columns: 1fr; } header h1 { font-size:20px; } }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo $_SESSION['staff_name']; ?> (<?php echo $_SESSION['staff_role']; ?>)</h1>
    <a href="backend/logout.php">Logout</a>
</header>

<section class="section">
    <h2>Staff Dashboard</h2>
    <ul>
        <li><a href="student_list.php">View Students</a></li>
        <li><a href="staff_fee.php">Manage Fees</a></li>
        <li><a href="add_result.php">Add Student Results</a></li>
        <li><a href="result_management.php">Manage Results</a></li>
        <li><a href="student_list.php">Manage Students</a></li>
        <a href="add_notice.php" class="btn">📢 Add Notice</a>


    </ul>
</section>

<footer>Sone Rising School &copy; 2025</footer>

</body>
</html>
