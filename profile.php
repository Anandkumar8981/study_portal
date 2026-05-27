<?php
session_start();
include("db.php");

$id = $_SESSION['student_id'];
$user = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM student WHERE student_id=$id"));
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
 <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="navbar">
    <div class="logo">
        <i class="fa-solid fa-graduation-cap"></i> Study Portal
    </div>

    <div class="nav-links">
        <a href="dashboard.php"><i class="fa-solid fa-house"></i> Home</a>
        <a href="explore.php"><i class="fa-solid fa-book"></i> Explore</a>
        <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>

<div class="container">
    <div class="profile-card">

        <div class="profile-header">
            <h2>User Profile</h2>
        </div>

        <div class="profile-body">
            <p><span>Name</span> <?php echo $user['student_name']; ?></p>
            <p><span>Email</span> <?php echo $user['email']; ?></p>
            <p><span>Phone</span> <?php echo $user['phone_no']; ?></p>
        </div>

        <div class="profile-footer">
            <a href="dashboard.php" class="btn">Back to Dashboard</a>
        </div>

    </div>
</div>

</div>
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