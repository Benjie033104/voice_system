<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int)$_GET['id'];

$query = "SELECT * FROM complaints WHERE id=$id AND type='suggestion'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    die("Suggestion not found.");
}

$row = $result->fetch_assoc();

if(isset($_POST['reply'])){
    
    $reply = $conn->real_escape_string($_POST['reply']);

    $update = "UPDATE complaints SET reply='$reply', status='reviewed' WHERE id=$id AND type='suggestion'";

    if($conn->query($update)){
        header("Location: view_suggestion.php?id=$id&reply=success");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reply to Suggestion</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">

<div class="card p-4 shadow">

<h3 class="mb-3">Reply to Suggestion</h3>

<p><strong>Student:</strong> <?php echo $row['fullname']; ?></p>
<p><strong>Subject:</strong> <?php echo $row['subject']; ?></p>

<div class="mb-3">
<strong>Suggestion Message:</strong>
<div class="border p-3 mt-2 bg-light">
<?php echo nl2br($row['message']); ?>
</div>
</div>

<form method="POST">

<div class="mb-3">
<label class="form-label"><strong>Your Reply</strong></label>
<textarea name="reply" class="form-control" rows="5" required></textarea>
</div>

<button type="submit" class="btn btn-primary">
Send Reply
</button>

<a href="view_suggestion.php?id=<?php echo $id; ?>" class="btn btn-secondary">
Back
</a>

</form>

</div>

</div>

</body>
</html>