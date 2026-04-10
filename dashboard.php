<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body {
    margin: 0;
    font-family: Arial;
}

/* Sidebar */
.sidebar {
    width: 220px;
    height: 100vh;
    background: #111;
    color: white;
    position: fixed;
    padding-top: 20px;
}

.sidebar h2 {
    text-align: center;
}

.sidebar a {
    display: block;
    padding: 12px 20px;
    color: white;
    text-decoration: none;
}

.sidebar a:hover {
    background: #007bff;
}

/* Content */
.content {
    margin-left: 220px;
    min-height: 100vh;
    background: url('https://img.freepik.com/free-photo/flat-lay-workstation-with-copy-space-laptop_23-2148430879.jpg?semt=ais_incoming&w=740&q=80');
    background-size: cover;
    padding: 40px;
    color: white;
}

/* Top section */
.top-box {
    background: rgba(0,0,0,0.7);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* Cards container */
.cards {
    display: flex;
    gap: 20px;
}

/* Individual card */
.card {
    background: rgba(0,0,0,0.7);
    padding: 30px;
    border-radius: 10px;
    width: 200px;
    text-align: center;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.05);
    background: rgba(0,0,0,0.9);
}

/* Button */
.btn {
    padding: 10px 20px;
    background: #28a745;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}
</style>

</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
<h2>Admin Panel</h2>

<a href="dashboard.php">🏠 Dashboard</a>
<a href="upload.php">📤 Upload</a>
<a href="verify.php">🔍 Verify</a>
<a href="logout.php">🚪 Logout</a>
</div>

<!-- CONTENT -->
<div class="content">

<h1>Welcome to Dashboard</h1>

<!-- TOP SECTION -->
<div class="top-box">
<div>
<h3>Your Certificate ID:</h3>
<p><?php echo $_SESSION['cert_id']; ?></p>
</div>

<a href="download.php" class="btn">Download Certificate</a>
</div>

<!-- CARDS -->
<div class="cards">

<div class="card">
<h3>Upload</h3>
<p>Upload certificates</p>
<a href="upload.php" class="btn">Go</a>
</div>

<div class="card">
<h3>Verify</h3>
<p>Check certificate</p>
<a href="verify.php" class="btn">Go</a>
</div>

<div class="card">
<h3>Download</h3>
<p>Get PDF</p>
<a href="download.php" class="btn">Go</a>
</div>

</div>

</div>

</body>
</html>