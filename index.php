<?php
$conn = new mysqli("localhost","root","","school_db");
$notices = $conn->query("SELECT * FROM notices ORDER BY date DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sone Rising School</title>
<link rel="stylesheet" href="css/style.css">
<style>
/* General Styling */
body {
    font-family: "Poppins", sans-serif;
    margin: 0;
    padding: 0;
    background: #f9fbff;
    color: #333;
    overflow-x: hidden;
}

/* Navbar */
header {
    background: linear-gradient(90deg, #007bff, #0056b3);
    color: white;
    padding: 15px 0;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 999;
}
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 95%;
    margin: auto;
}
.logo {
    display: flex;
    align-items: center;
    font-size: 28px;
    font-weight: bold;
}
.logo img {
    height: 60px;
    margin-right: 15px;
}
.nav-links {
    list-style: none;
    display: flex;
    gap: 25px;
    flex-wrap: wrap;
}
.nav-links li a {
    text-decoration: none;
    color: white;
    font-size: 18px;
    font-weight: 500;
}
.nav-links li a:hover {
    color: #ffe000;
}
.dropdown-menu {
    display: none;
    position: absolute;
    background: white;
    padding: 10px;
    border-radius: 8px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.2);
}
.dropdown:hover .dropdown-menu {
    display: block;
}
.dropdown-menu li a {
    color: #333;
}

/* Hero Section */
.hero {
    text-align: center;
    padding: 120px 20px;
    background: url('backend/school_bg.jpg') no-repeat center/cover;
    color: white;
    text-shadow: 2px 2px 6px black;
}
.hero h1 {
    font-size: 56px;
}
.hero span {
    color: #ffe000;
}
.hero p {
    font-size: 22px;
}
.hero .btn {
    background: #ffe000;
    color: #333;
    padding: 15px 30px;
    text-decoration: none;
    border-radius: 8px;
    font-size: 20px;
    font-weight: bold;
}
.hero .btn:hover {
    background: #fff;
}

/* Highlights Section */
.section {
    padding: 70px 20px;
    text-align: center;
}
.section h2 {
    font-size: 40px;
    color: #0056b3;
    margin-bottom: 40px;
}
.cards {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 30px;
}
.card {
    background: white;
    width: 300px;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.1);
    font-size: 20px;
    font-weight: 500;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.card:hover {
    transform: scale(1.07);
    box-shadow: 0 6px 20px rgba(0,0,0,0.25);
}

/* Highlights Popups */
.info-box {
    display: none;
    text-align: left;
    background: white;
    width: 85%;
    margin: 30px auto;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 3px 15px rgba(0,0,0,0.2);
}
.info-box img {
    width: 100%;
    max-height: 350px;
    object-fit: cover;
    border-radius: 10px;
    margin-bottom: 15px;
}
.info-box h3 {
    color: #0056b3;
    font-size: 28px;
}

/* Announcements Section */
#announcements {
    background: #eaf1ff;
    padding: 50px 20px;
}
.notice-box {
    max-width: 900px;
    margin: auto;
    overflow: hidden;
    position: relative;
}
.notice-item {
    background: white;
    border-left: 6px solid #007BFF;
    padding: 20px 25px;
    border-radius: 10px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    font-size: 18px;
}
.notice-item h3 {
    color: #007BFF;
    font-size: 22px;
    margin: 0 0 8px;
}
.notice-item p {
    font-size: 18px;
    color: #333;
}
.notice-item small {
    color: #555;
}

/* Footer */
footer {
    text-align: center;
    background: #0056b3;
    color: white;
    padding: 20px 0;
    font-size: 18px;
}

/* Responsive */
@media(max-width:768px){
    .navbar { flex-direction: column; gap: 15px; }
    .cards { flex-direction: column; gap: 25px; }
    .hero h1 { font-size: 42px; }
    .hero p { font-size: 20px; }
    .hero .btn { font-size: 18px; padding: 12px 25px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<header>
    <nav class="navbar">
        <div class="logo">
            <img src="backend/school_logo.png" alt="Logo"> Sone Rising School
        </div>
        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Academics ▼</a>
                <ul class="dropdown-menu">
                    <li><a href="academics.html#class1">Class 1</a></li>
                    <li><a href="academics.html#class10">Class 10</a></li>
                </ul>
            </li>
            <li><a href="admission.html">Admission</a></li>
            <li><a href="about.html">About Us</a></li>
            <li><a href="#highlights">Highlights</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="student_login.html">Student Login</a></li>
            <li><a href="staff_login.html">Staff Login</a></li>
        </ul>
        <div class="search-box">
            <input type="text" placeholder="Search...">
            <button>🔍</button>
        </div>
    </nav>
</header>

<!-- Hero Section -->
<section id="home" class="hero">
    <h1>Welcome to <span>Sone Rising School</span></h1>
    <p>Empowering students from Class 1 to 10 with quality education</p>
    <a href="admission.html" class="btn">Apply Now</a>
</section>

<!-- Highlights Section -->
<section id="highlights" class="section">
    <h2>Why Choose Us</h2>
    <div class="cards">
        <div class="card" onclick="showInfo('lab')">🔬 Modern Science Labs</div>
        <div class="card" onclick="showInfo('sports')">⚽ Sports & Cultural Activities</div>
        <div class="card" onclick="showInfo('cbse')">📘 CBSE Curriculum</div>
    </div>

    <div id="lab" class="info-box">
        <img src="backend/lab.jpg" alt="Science Lab">
        <h3>Modern Science Labs</h3>
        <p>Our labs are equipped with modern equipment for Physics, Chemistry, and Biology. Students perform real-life experiments to understand science practically and develop innovation.</p>
    </div>

    <div id="sports" class="info-box">
        <img src="backend/sports.jpg" alt="Sports Ground">
        <h3>Sports & Activities</h3>
        <p>We offer a wide range of sports — Cricket, Football, Badminton, Volleyball, and Athletics — encouraging team spirit and fitness in every student.</p>
    </div>

    <div id="cbse" class="info-box">
        <img src="backend/cbse.jpg" alt="CBSE Curriculum">
        <h3>CBSE Curriculum</h3>
        <p>Sone Rising School is affiliated with the Central Board of Secondary Education (CBSE), New Delhi. Our English-medium curriculum emphasizes conceptual learning and holistic development.</p>
    </div>
</section>

<!-- Announcements Section -->
<section id="announcements" class="section">
    <h2>📢 Latest Announcements</h2>
    <div class="notice-box" id="notice-box">
        <?php while($row = $notices->fetch_assoc()): ?>
            <div class="notice-item">
                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <small>🗓️ <?= htmlspecialchars($row['date']) ?></small>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<!-- Footer -->
<footer>
    <p>&copy; 2025 Sone Rising School | All Rights Reserved</p>
</footer>

<script>
// Card Info Toggle
function showInfo(id){
    document.querySelectorAll('.info-box').forEach(div => div.style.display = 'none');
    document.getElementById(id).style.display = 'block';
}

// Notice Auto Slide
let notices = document.querySelectorAll('.notice-item');
let currentNotice = 0;
function slideNotices(){
    notices.forEach((n,i)=> n.style.display='none');
    notices[currentNotice].style.display='block';
    currentNotice = (currentNotice + 1) % notices.length;
}
slideNotices();
setInterval(slideNotices, 4000);
</script>

</body>
</html>
