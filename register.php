<?php
include("db.php");

if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];

    mysqli_query($conn,"INSERT INTO student(student_name,email,password,phone_no)
    VALUES('$name','$email','$password','$phone')");

    echo "<script>alert('Registered Successfully'); window.location='login.php';</script>";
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
<h2>User Register</h2>

<form method="POST">
<input type="text" name="name" placeholder="Name" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<input type="text" name="phone" placeholder="Phone" required>

<button type="submit" name="register">Register</button>
</form>

<p>Already have account? <a href="login.php">Login</a></p>

</div>
</div>

</body>
</html>