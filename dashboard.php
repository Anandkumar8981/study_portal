<?php
session_start();
include("db.php");

if(!isset($_SESSION['student_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>

    <!-- FONT AWESOME -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<!-- ===== NAVBAR ===== -->
<div class="navbar">
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> Study Portal
    </div>

    <div class="nav-links">
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Home</a>
        <a href="explore.php"><i class="fa-solid fa-book"></i> Subjects</a>
        <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<!-- ===== HERO SECTION ===== -->
<div class="hero">

    <div class="hero-content">
        <h1>Welcome to Study Portal</h1>
        <p>Explore notes, download study materials and boost your learning journey.</p>

       <a href="explore.php"> <button class="explore-btn">
            Explore Now <i class="fa-solid fa-arrow-right"></i>
        </button> </a>
    </div>

</div>

<!-- ===== FEATURE SECTION ===== -->
<div class="features">

    <div class="feature-card">
        <i class="fa-solid fa-book-open"></i>
        <h3>Study Materials</h3>
        <p>Access VTU notes anytime</p>
    </div>

    <div class="feature-card">
        <i class="fa-solid fa-download"></i>
        <h3>Download</h3>
        <p>Download PDFs instantly</p>
    </div>

    <div class="feature-card">
        <i class="fa-solid fa-layer-group"></i>
        <h3>Organized</h3>
        <p>Semester & subject wise</p>
    </div>

</div>

<!-- ===== FOOTER ===== -->
<footer class="study-footer">
    <div class="footer-main">

        <div class="footer-section">
            <h2>Study Portal</h2>
            <p>Learn • Explore • Grow</p>
        </div>

        <div class="footer-section">
            <h3>Quick Links</h3>
            <a href="#">Home</a>
            <a href="#">Subjects</a>
            <a href="#">Modules</a>
            <a href="#">Dashboard</a>
        </div>

        <div class="footer-section">
            <h3>Resources</h3>
            <a href="#">Notes</a>
            <a href="#">PDFs</a>
            <a href="#">Previous Papers</a>
            <a href="#">Tutorials</a>
        </div>

        <div class="footer-section">
            <h3>Support</h3>
            <a href="#">Help Center</a>
            <a href="#">Contact Us</a>
            <a href="#">Feedback</a>
        </div>

    </div>

    <div class="footer-bottom">
        <p>© 2026 Study Portal. All Rights Reserved.</p>
    </div>
</footer>

</body>
</html>