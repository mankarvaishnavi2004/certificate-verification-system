<body>
<style>
    body {
    margin: 0;
    font-family: Arial, sans-serif;
}

/* Sidebar */
.sidebar {
    width: 220px;
    height: 100vh;
    background: linear-gradient(180deg, #000, #007bff);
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
    background: rgba(255,255,255,0.2);
}

/* Content area */
.content {
    margin-left: 220px;
    width: calc(100% - 220px);
    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    background-size: cover;
    background-position: center;
}

/* Card (form box) */
.card {
    background: rgba(0,0,0,0.75);
    padding: 30px;
    border-radius: 12px;
    width: 350px;
    text-align: center;
    color: white;
}

/* Inputs */
input {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 5px;
    border: none;
}

/* Button */
button {
    width: 100%;
    padding: 10px;
    background: #007bff;
    border: none;
    color: white;
    border-radius: 5px;
}
</style>

<div class="sidebar">
<h2>Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="upload.php">Upload</a>
<a href="verify.php">Verify</a>
<a href="logout.php">Logout</a>
</div>

<div class="content" style="background-image:url('https://images.unsplash.com/photo-1519389950473-47ba0277781c')">

<div class="card">
<h2>Upload Certificates</h2>

<form method="post" enctype="multipart/form-data">
<input type="file" name="file">
<button>Upload</button>
</form>

</div>

</div>

</body>