<?php
// 🔴 THIS PART = LOGIN LOGIC (GOES FIRST)
session_start();
include("db.php");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $res = $conn->query("SELECT * FROM users WHERE email='$email'");
    $row = $res->fetch_assoc();

    if($row && password_verify($pass, $row['password'])){

        // Generate Certificate ID
        $cert_id = "CERT" . time();

        // Save in DB
        $conn->query("UPDATE users SET cert_id='$cert_id' WHERE id=".$row['id']);

        // Store session
        $_SESSION['user'] = $row['id'];
        $_SESSION['cert_id'] = $cert_id;

        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>
</head>

<body style="
background-image:url('https://images.unsplash.com/photo-1498050108023-c5249f4df085');
background-size:cover;
margin:0;
height:100vh;
display:flex;
justify-content:center;
align-items:center;
">

<h1 style="position:absolute;top:30px;color:blue;">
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

<h2>Login</h2>

<form method="post">
<input type="email" name="email" placeholder="Enter Email"
style="width:100%;padding:10px;margin:10px 0;" required>

<input type="password" name="password" placeholder="Enter Password"
style="width:100%;padding:10px;margin:10px 0;" required>

<button name="login"
style="width:100%;padding:10px;background:#007bff;color:white;border:none;">
Login
</button>
</form>

<br>
<p style="color:white;">
Not registered? 
<a href="register.php" style="color:#00c3ff;">Create Account</a>
</p>

</div>

</body>
</html>