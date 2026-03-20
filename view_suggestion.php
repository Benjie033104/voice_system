<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) {
    die("Invalid request.");
}

$id = (int) $_GET['id'];
$query = "SELECT * FROM complaints WHERE id = $id AND type = 'suggestion'";
$result = $conn->query($query);

if (!$result || $result->num_rows == 0) {
    die("Suggestion not found.");
}

$row = $result->fetch_assoc();
$status = strtolower(trim($row['status']));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Suggestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .container-box {
            max-width: 950px;
            margin: 40px auto;
        }

        .card-box {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        .label-title {
            font-size: 13px;
            color: #777;
            margin-bottom: 6px;
            font-weight: bold;
        }

        .value-box {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 12px;
            min-height: 48px;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            text-transform: capitalize;
        }

        .pending {
            background: #f39c12;
        }

        .reviewed {
            background: #3498db;
        }

        .implemented {
            background: #7f8c8d;
        }

        .resolved {
            background: #2ecc71;
        }

        .btn {
            margin-right: 8px;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="container-box">
    <div class="card-box">
        <h2 class="mb-4">Suggestion Details</h2>

        <?php if (isset($_GET['reply']) && $_GET['reply'] == 'success') { ?>
            <div class="alert alert-success">
                Reply sent successfully.
            </div>
        <?php } ?>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'resolved') { ?>
            <div class="alert alert-success">
                Suggestion marked as resolved successfully.
            </div>
        <?php } ?>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="label-title">Suggestion ID</div>
                <div class="value-box"><?php echo htmlspecialchars($row['id']); ?></div>
            </div>

            <div class="col-md-6">
                <div class="label-title">Status</div>
                <div class="value-box">
                    <span class="status-badge <?php echo $status; ?>">
                        <?php echo ucfirst($status); ?>
                    </span>
                </div>
            </div>

            <div class="col-md-6">
                <div class="label-title">Full Name</div>
                <div class="value-box"><?php echo htmlspecialchars($row['fullname']); ?></div>
            </div>

            <div class="col-md-6">
                <div class="label-title">College</div>
                <div class="value-box"><?php echo htmlspecialchars($row['college']); ?></div>
            </div>

            <div class="col-md-6">
                <div class="label-title">Type</div>
                <div class="value-box"><?php echo ucfirst(htmlspecialchars($row['type'])); ?></div>
            </div>

            <div class="col-md-6">
                <div class="label-title">Subject</div>
                <div class="value-box"><?php echo htmlspecialchars($row['subject']); ?></div>
            </div>

            <div class="col-md-6">
                <div class="label-title">Date Submitted</div>
                <div class="value-box"><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></div>
            </div>

            <div class="col-12">
                <div class="label-title">Full Message</div>
                <div class="value-box"><?php echo nl2br(htmlspecialchars($row['message'])); ?></div>
            </div>

            <?php if (!empty($row['reply'])) { ?>
                <div class="col-12">
                    <div class="label-title">Admin Reply</div>
                    <div class="value-box"><?php echo nl2br(htmlspecialchars($row['reply'])); ?></div>
                </div>
            <?php } ?>
        </div>

        <div class="mt-4">
            <?php if ($status != 'resolved') { ?>
                <a href="resolve_suggestion.php?id=<?php echo $row['id']; ?>"
                   class="btn btn-success"
                   onclick="return confirm('Are you sure you want to mark this suggestion as resolved?');">
                    Mark as Resolved
                </a>
            <?php } else { ?>
                <button class="btn btn-success" disabled>✔ Already Resolved</button>
            <?php } ?>

            <a href="reply_suggestion.php?id=<?php echo $row['id']; ?>" class="btn btn-primary">
                Reply to Student
            </a>

            <a href="suggestions.php" class="btn btn-secondary">
                Back to List
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if (isset($_GET['reply']) && $_GET['reply'] == 'success') { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Reply Sent',
    text: 'Your reply has been sent successfully.',
    confirmButtonText: 'OK'
});
</script>
<?php } ?>

<?php if (isset($_GET['status']) && $_GET['status'] == 'resolved') { ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Suggestion Resolved',
    text: 'The suggestion has been marked as resolved.',
    confirmButtonText: 'OK'
});
</script>
<?php } ?>

</body>
</html>