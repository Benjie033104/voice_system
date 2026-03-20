<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings</title>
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
        }

        .sidebar ul {
            list-style: none;
        }

        .sidebar ul li {
            padding: 15px 25px;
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
            color: #333;
        }

        .header p {
            color: #777;
            margin-top: 5px;
        }

        .settings-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .setting-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            text-align: center;
        }

        .setting-card h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .setting-card p {
            font-size: 14px;
            color: #666;
            margin-bottom: 15px;
        }

        .setting-card a {
            display: inline-block;
            padding: 10px 15px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>
<?php 
if($_SESSION['role'] == 'admin'){
    echo "Admin Panel";
}else{
    echo "Dean Panel";
}
?>
</h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="suggestions.php">Suggestions</a></li>
        <li><a href="reports.php">Reports</a></li>
        <li  class="active"><a href="settings.php">Settings</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h1>Settings Module</h1>
        <p>Configure and control how the VOICE system operates</p>
    </div>

    <div class="settings-grid">
        <div class="setting-card">
            <h3>Categories</h3>
            <p>Manage complaint and suggestion categories.</p>
            <a href="categories.php">Open</a>
        </div>

        <div class="setting-card">
            <h3>Chatbot Management</h3>
            <p>Manage fixed questions and answers for the chatbot.</p>
            <a href="chatbot_management.php">Open</a>
        </div>

        <div class="setting-card">
            <h3>College Rules</h3>
            <p>Manage school rules and policy content.</p>
            <a href="college_rules.php">Open</a>
        </div>

        <div class="setting-card">
            <h3>System Logs</h3>
            <p>Monitor user and admin activities in the system.</p>
            <a href="system_logs.php">Open</a>
        </div>
    </div>
</div>

</body>
</html>