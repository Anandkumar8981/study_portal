<?php
include("db.php");
session_start();

/* FETCH SEMESTERS */
$sem = mysqli_query($conn,"SELECT * FROM semester");

/* FETCH DEPARTMENTS */
$dept = mysqli_query($conn,"SELECT * FROM department");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Explore Study Materials</title>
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
<div class="container">

    <div class="login-box">

        <h2>Explore Materials</h2>

        <form action="explore_result.php" method="POST">

            <!-- SEMESTER -->
            <select name="semester" required>
                <option value="">Select Semester</option>
                <?php while($s = mysqli_fetch_assoc($sem)) { ?>
                    <option value="<?php echo $s['semester_id']; ?>">
                        Semester <?php echo $s['semester_number']; ?>
                    </option>
                <?php } ?>
            </select>

            <!-- DEPARTMENT -->
            <select name="department" required>
                <option value="">Select Department</option>
                <?php while($d = mysqli_fetch_assoc($dept)) { ?>
                    <option value="<?php echo $d['department_id']; ?>">
                        <?php echo $d['department_name']; ?>
                    </option>
                <?php } ?>
            </select>

            <button type="submit">Explore</button>

        </form>
<?php
if(isset($_POST['search'])){

    $sem_id = $_POST['semester'];
    $dept_id = $_POST['department'];

    $subjects = mysqli_query($conn,"
        SELECT * FROM subject 
        WHERE semester_id='$sem_id' 
        AND department_id='$dept_id'
    ");

    echo "<div class='dashboard'><h3>Subjects</h3>";

    while($row = mysqli_fetch_assoc($subjects)){
        echo "<div class='card'>
                <h3>".$row['subject_name']."</h3>
              </div>";
    }

    echo "</div>";
}
?>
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