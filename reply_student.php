<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];

$query = "SELECT * FROM complaints WHERE id = $id";
$result = $conn->query($query);

if (!$result || $result->num_rows == 0) {
    die("Complaint not found.");
}

$row = $result->fetch_assoc();

if (isset($_POST['reply'])) {
    $reply = $conn->real_escape_string($_POST['reply']);

    $update = "UPDATE complaints SET reply='$reply', status='reviewed' WHERE id=$id";

    if ($conn->query($update)) {
        header("Location: view_complaint.php?id=$id&reply=success");
        exit();
    } else {
        $error = "Failed to send reply.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reply to Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

<div class="container mt-5">
    <div class="card p-4 shadow">

        <h3 class="mb-3">Reply to Complaint</h3>

        <?php if (isset($error)) { ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php } ?>

        <p><strong>Student:</strong> <?php echo htmlspecialchars($row['fullname']); ?></p>
        <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>

        <div class="mb-3">
            <strong>Complaint Message:</strong>
            <div class="border p-3 mt-2 bg-light">
                <?php echo nl2br(htmlspecialchars($row['message'])); ?>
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

            <a href="view_complaint.php?id=<?php echo $id; ?>" class="btn btn-secondary">
                Back
            </a>
        </form>

    </div>
</div>

</body>
</html>