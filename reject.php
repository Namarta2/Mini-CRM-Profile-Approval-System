<?php
include 'backend.php';


$id = $_GET['id'];

mysqli_query($conn,
"UPDATE profiles
 SET status='rejected'
 WHERE id='$id'");

header("Location: admin.php");
exit();
?>