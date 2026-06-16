<?php
include 'backend.php';

$id = $_GET['id'];

mysqli_query($conn,
"UPDATE profiles
 SET status='approved'
 WHERE id='$id'");

header("Location: admin.php");
exit();

?>