<?php
include("db.php");

if(isset($_POST['register'])){
    $email=$_POST['email'];
    $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);

    $conn->query("INSERT INTO users(email,password) VALUES('$email','$pass')");
    echo "<script>alert('Registered Successfully');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>
</head>

<body style="
background-image:url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f');
background-size:cover;
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
">

<h1 style="position:absolute;top:30px;color:white;">
Certificate Verification System
</h1>

<div style="
background:rgba(0,0,0,0.7);
padding:40px;
border-radius:10px;
width:300px;
text-align:center;
color:white;
">

<h2>Register</h2>

<form method="post">
<input type="email" name="email" placeholder="Enter Email"
style="width:100%;padding:10px;margin:10px 0;" required>

<input type="password" name="password" placeholder="Enter Password"
style="width:100%;padding:10px;margin:10px 0;" required>

<button name="register"
style="width:100%;padding:10px;background:#28a745;color:white;border:none;">
Register
</button>
</form>

<br>
<p style="color:white;">
Already have an account? 
<a href="login.php" style="color:#00c3ff;">Login</a>
</p>

</div>

</body>
</html>