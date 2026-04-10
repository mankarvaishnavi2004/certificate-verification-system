<?php
include("db.php");

$id=$_GET['id'];

$res=$conn->query("SELECT * FROM certificates WHERE cert_id='$id'");
$row=$res->fetch_assoc();

if($row){
    echo "<h3>".$row['name']."</h3>
          <p>".$row['course']."</p>
          <a href='download.php?id=".$row['cert_id']."'>Download PDF</a>";
} else {
    echo "Not Found";
}
?>