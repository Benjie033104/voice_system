<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];

$query = "UPDATE complaints SET status='resolved' WHERE id=$id AND type='suggestion'";
$conn->query($query);

header("Location: view_suggestion.php?id=$id&status=resolved");
exit();
?>