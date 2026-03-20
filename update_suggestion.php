<?php
include 'db.php';

if (!isset($_GET['id'])) {
    die("No suggestion selected.");
}

$id = (int) $_GET['id'];

$query = "SELECT * FROM complaints WHERE id = $id AND type='suggestion'";
$result = $conn->query($query);

if (!$result || $result->num_rows == 0) {
    die("Suggestion not found.");
}

$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $conn->real_escape_string($_POST['status']);

    $allowedStatuses = ['pending', 'resolved'];

    if (!in_array($status, $allowedStatuses)) {
        die("Invalid status.");
    }

    $updateQuery = "UPDATE complaints SET status='$status' WHERE id=$id AND type='suggestion'";

    if ($conn->query($updateQuery)) {
        header("Location: suggestions.php");
        exit;
    } else {
        die("Error updating suggestion: " . $conn->error);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Suggestion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .card {
            max-width: 600px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
            color: #333;
        }

        p {
            margin-bottom: 12px;
            color: #444;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        select, button {
            width: 100%;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }

        button {
            background: #2ecc71;
            color: white;
            border: none;
            cursor: pointer;
        }

        a {
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Update Suggestion Status</h1>

    <p><strong>Subject:</strong> <?php echo htmlspecialchars($row['subject']); ?></p>
    <p><strong>Submitted by:</strong> <?php echo htmlspecialchars($row['fullname']); ?></p>

    <form method="POST">
        <label for="status">Status</label>
        <select name="status" id="status" required>
            <option value="pending" <?php echo ($row['status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
            <option value="resolved" <?php echo ($row['status'] == 'resolved') ? 'selected' : ''; ?>>Resolved</option>
        </select>

        <button type="submit">Save Changes</button>
    </form>

    <a href="suggestions.php">Back to Suggestions</a>
</div>

</body>
</html>