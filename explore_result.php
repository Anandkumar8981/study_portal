<?php
include("db.php");

$sem = $_POST['semester'];
$dept = $_POST['department'];

/* GET SUBJECTS */
$subjects = mysqli_query($conn,
"SELECT * FROM subject 
 WHERE semester_id='$sem' 
 AND department_id='$dept'"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Results</title>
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
        <a href="explore.php"><i class="fa-solid fa-book"></i> Subjects</a>
        <a href="profile.php"><i class="fa-solid fa-user"></i> Profile</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </div>
</div>
<div class="dashboard">

<h2>Available Subjects</h2>

<div class="cards">

<?php while($row = mysqli_fetch_assoc($subjects)) { ?>

    <div class="card">
        <h3><?php echo $row['subject_name']; ?></h3>
        <a href="view_material.php?subject_id=<?php echo $row['subject_id']; ?>">
            <button style="background-color:#0c1218; color: white; padding: 10px 20px; border: none; cursor: pointer;hover { background-color: #606061; ">View Materials</button>
        </a>
    </div>

<?php } ?>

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