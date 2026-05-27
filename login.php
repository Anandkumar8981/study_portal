<?php
session_start();
include("db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM student WHERE email='$email' AND password='$password'");
    $row = mysqli_fetch_assoc($res);

    if($row){
        $_SESSION['student_id'] = $row['student_id'];
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
<div class="login-box">
<h2>User Login</h2>

<form method="POST">
<input type="email" name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">

<button type="submit" name="login">Login</button>
</form>

<p>New user? <a href="register.php">Register</a></p>

</div>
</div>

</body>
</html>