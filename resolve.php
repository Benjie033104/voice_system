<?php
include('db.php');

if(!isset($_GET['id'])){
die("Invalid ID");
}

$id = $_GET['id'];

$query = "UPDATE complaints SET status='resolved' WHERE id='$id'";

$conn->query($query);

header("Location: complaints.php");
exit();
?>