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
            <p>Only the admin can edit chatbot entries.</p>
            <a href='dashboard.php'>Back to Dashboard</a>
        </div>
    </body>
    </html>
    ";
    exit();
}

include 'db.php';

if(!isset($_GET['id']) || empty($_GET['id'])){
    die("Invalid chatbot entry.");
}

$id = (int) $_GET['id'];

$result = $conn->query("SELECT * FROM chatbot_management WHERE id = $id");

if(!$result || $result->num_rows == 0){
    die("Chatbot entry not found.");
}

$row = $result->fetch_assoc();

if(isset($_POST['update_chatbot'])){
    $question = $conn->real_escape_string($_POST['question']);
    $answer = $conn->real_escape_string($_POST['answer']);

    $updateQuery = "UPDATE chatbot_management 
                    SET question = '$question', answer = '$answer' 
                    WHERE id = $id";

    if($conn->query($updateQuery)){
        header("Location: chatbot_management.php");
        exit();
    } else {
        echo "Error updating entry: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Chatbot Entry</title>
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
            min-height: 140px;
            resize: vertical;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            margin-right: 8px;
        }

        .back-btn {
            background: #3498db;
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
        <h1>Edit Chatbot Entry</h1>
        <p>Update the fixed question and answer for the VOICE chatbot</p>
    </div>

    <div class="panel">
        <h2>Edit Entry</h2>

        <form method="POST">
            <div class="form-group">
                <label for="question">Question</label>
                <input
                    type="text"
                    name="question"
                    id="question"
                    value="<?php echo htmlspecialchars($row['question']); ?>"
                    required
                >
            </div>

            <div class="form-group">
                <label for="answer">Answer</label>
                <textarea
                    name="answer"
                    id="answer"
                    required
                ><?php echo htmlspecialchars($row['answer']); ?></textarea>
            </div>

            <button type="submit" name="update_chatbot" class="btn">Save Changes</button>
            <a href="chatbot_management.php" class="btn back-btn">Back</a>
        </form>
    </div>
</div>

</body>
</html>