<?php
session_start();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'dean'])) {
    header("Location: index.php");
    exit();
}

include 'db.php';

$filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';

/* COUNTS */
$allCount = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE type='complaint'")->fetch_assoc()['total'];
$pendingCount = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE type='complaint' AND status='pending'")->fetch_assoc()['total'];
$resolvedCount = $conn->query("SELECT COUNT(*) as total FROM complaints WHERE type='complaint' AND status='resolved'")->fetch_assoc()['total'];

/* FILTER */
$where = "WHERE type='complaint'";

if ($filter == "pending") {
    $where .= " AND status='pending'";
} elseif ($filter == "resolved") {
    $where .= " AND status='resolved'";
}

/* MAIN QUERY */
$query = "SELECT * FROM complaints $where ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaints Management</title>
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

        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-buttons a {
            text-decoration: none;
            background: white;
            color: #333;
            padding: 12px 18px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
            font-size: 14px;
            transition: 0.3s;
            border: 2px solid transparent;
        }

        .filter-buttons a.active {
            border-color: #3498db;
            color: #3498db;
            font-weight: bold;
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

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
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

        .status-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 12px;
            font-size: 12px;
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

        .action-btn {
            display: inline-block;
            text-decoration: none;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-right: 6px;
            color: white;
            margin-bottom: 4px;
        }

        .view-btn {
            background: #3498db;
        }

        .resolve-btn {
            background: #2ecc71;
        }

        .resolved-btn {
            background: #27ae60;
            cursor: default;
            opacity: 0.9;
        }

        .message-preview {
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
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

            .filter-buttons {
                flex-direction: column;
            }

            .filter-buttons a {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>
        <?php
        if ($_SESSION['role'] == 'admin') {
            echo "Admin Panel";
        } else {
            echo "Dean Panel";
        }
        ?>
    </h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li class="active"><a href="complaints.php">Complaints</a></li>
        <li><a href="suggestions.php">Suggestions</a></li>
        <li><a href="reports.php">Reports</a></li>

        <?php if ($_SESSION['role'] == 'admin'): ?>
            <li><a href="settings.php">Settings</a></li>
        <?php endif; ?>

        <li>
            <a href="logout.php" onclick="return confirm('Do you really want to log out of the VOICE system?')">
                Logout
            </a>
        </li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h1>Complaints Management</h1>
        <p>Manage and monitor all complaints submitted by students</p>
    </div>

    <div class="filter-buttons">
        <a href="complaints.php?filter=all" class="<?php echo ($filter == 'all') ? 'active' : ''; ?>">
            All Complaints (<?php echo $allCount; ?>)
        </a>

        <a href="complaints.php?filter=pending" class="<?php echo ($filter == 'pending') ? 'active' : ''; ?>">
            Pending Complaints (<?php echo $pendingCount; ?>)
        </a>

        <a href="complaints.php?filter=resolved" class="<?php echo ($filter == 'resolved') ? 'active' : ''; ?>">
            Resolved Complaints (<?php echo $resolvedCount; ?>)
        </a>
    </div>

    <div class="panel">
        <h2>Complaint List</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>College</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && $result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['college']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($row['type'])); ?></td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td class="message-preview" title="<?php echo htmlspecialchars($row['message']); ?>">
                                    <?php echo htmlspecialchars($row['message']); ?>
                                </td>
                                <td>
                                    <span class="status-badge <?php echo htmlspecialchars($row['status']); ?>">
                                        <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a class="action-btn view-btn" href="view_complaint.php?id=<?php echo $row['id']; ?>">
                                        View
                                    </a>

                                    <?php if ($row['status'] != "resolved"): ?>
                                        <a class="action-btn resolve-btn"
                                           href="resolve.php?id=<?php echo $row['id']; ?>"
                                           onclick="return confirm('Mark this complaint as resolved?')">
                                            Resolve
                                        </a>
                                    <?php else: ?>
                                        <span class="action-btn resolved-btn">✔ Resolved</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="9" class="empty-state">No complaints found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>