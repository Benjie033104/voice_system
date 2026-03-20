<?php
session_start();

if(!isset($_SESSION['role'])){
    header("Location: index.php");
    exit();
}

if($_SESSION['role'] != 'admin'){
    echo "
    <!DOCTYPE html>
    <html lang='en'>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>Access Denied</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: #f4f6f9;
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
                margin: 0;
            }
            .card {
                background: white;
                padding: 30px;
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08);
                text-align: center;
                max-width: 420px;
            }
            h2 {
                color: #e74c3c;
                margin-bottom: 10px;
            }
            p {
                color: #555;
                margin-bottom: 20px;
            }
            a {
                display: inline-block;
                text-decoration: none;
                background: #3498db;
                color: white;
                padding: 10px 16px;
                border-radius: 8px;
            }
        </style>
    </head>
    <body>
        <div class='card'>
            <h2>Access Denied</h2>
            <p>Only the admin can open Chatbot Management.</p>
            <a href='dashboard.php'>Back to Dashboard</a>
        </div>
    </body>
    </html>
    ";
    exit();
}

include 'db.php';

/* ADD ENTRY */
if(isset($_POST['add_chatbot'])){
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);

    $conn->query("INSERT INTO chatbot_management (question, answer) VALUES ('$question', '$answer')");
}

/* DELETE ENTRY */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];
    $conn->query("DELETE FROM chatbot_management WHERE id = $id");
}

/* FETCH ALL */
$result = $conn->query("SELECT * FROM chatbot_management ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Management</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            min-height: 100vh;
            background: #f4f6f9;
        }

        .sidebar {
            width: 250px;
            background: #1f2d3d;
            color: white;
            padding: 20px 0;
            position: fixed;
            height: 100%;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            padding: 15px 25px;
            transition: 0.3s;
        }

        .sidebar ul li:hover,
        .sidebar ul li.active {
            background: #32475b;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
        }

        .main {
            margin-left: 250px;
            flex: 1;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .header h1 {
            font-size: 28px;
            color: #333;
        }

        .header p {
            color: #777;
            margin-top: 5px;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }

        .panel h2 {
            margin-bottom: 18px;
            font-size: 22px;
            color: #333;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #444;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .delete-btn {
            background: #e74c3c;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: #f8fafc;
        }

        th, td {
            padding: 14px 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 14px;
            vertical-align: top;
        }

        .empty-state {
            text-align: center;
            color: #777;
            padding: 30px 0;
        }

        @media (max-width: 900px) {
            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }
        }

        @media (max-width: 700px) {
            body {
                flex-direction: column;
            }

            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="suggestions.php">Suggestions</a></li>
        <li class="active"><a href="chatbot_management.php">Chatbot Management</a></li>
        <li><a href="settings.php">Settings</a></li>
        <li><a href="logout.php" onclick="return confirm('Are you sure you want to log out?')">Logout</a></li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h1>Chatbot Management</h1>
        <p>Manage fixed questions and answers for the VOICE chatbot</p>
    </div>

    <div class="panel">
        <h2>Add Chatbot Question</h2>

        <form method="POST">
            <div class="form-group">
                <label for="question">Question</label>
                <input type="text" name="question" id="question" placeholder="Enter chatbot question" required>
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea name="answer" id="answer" placeholder="Enter chatbot answer" required></textarea>
            </div>

            <button type="submit" name="add_chatbot" class="btn">Add Entry</button>
        </form>
    </div>

    <div class="panel">
        <h2>All Chatbot Entries</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Date Added</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['question']); ?></td>
                                <td><?php echo nl2br(htmlspecialchars($row['answer'])); ?></td>
                                <td><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></td>
                                <td>
<a href="edit_chatbot.php?id=<?php echo $row['id']; ?>" class="btn">Edit</a>

<a href="chatbot_management.php?delete=<?php echo $row['id']; ?>" 
class="btn delete-btn"
onclick="return confirm('Delete this chatbot entry?')">
Delete
</a>
</td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="empty-state">No chatbot entries found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>