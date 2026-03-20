<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','dean'])){
    header("Location: index.php");
    exit();
}

$from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
$to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';
$college = isset($_GET['college']) ? $_GET['college'] : '';

$where = " WHERE 1=1 ";

if($from_date != '' && $to_date != ''){
    $where .= " AND DATE(created_at) BETWEEN '$from_date' AND '$to_date'";
}

if($status != ''){
    $where .= " AND status='$status'";
}

if($type != ''){
    $where .= " AND type='$type'";
}

if($college != ''){
    $where .= " AND college='$college'";
}

/* MAIN REPORT QUERY */
$query = "SELECT * FROM complaints $where ORDER BY created_at DESC";
$result = $conn->query($query);

/* SUMMARY COUNTS */
$totalQuery = "SELECT COUNT(*) AS total FROM complaints $where";
$totalResult = $conn->query($totalQuery);
$totalRecords = ($totalResult && $totalResult->num_rows > 0) ? $totalResult->fetch_assoc()['total'] : 0;

$complaintQuery = "SELECT COUNT(*) AS total FROM complaints $where AND type='complaint'";
$complaintResult = $conn->query($complaintQuery);
$totalComplaints = ($complaintResult && $complaintResult->num_rows > 0) ? $complaintResult->fetch_assoc()['total'] : 0;

$suggestionQuery = "SELECT COUNT(*) AS total FROM complaints $where AND type='suggestion'";
$suggestionResult = $conn->query($suggestionQuery);
$totalSuggestions = ($suggestionResult && $suggestionResult->num_rows > 0) ? $suggestionResult->fetch_assoc()['total'] : 0;

$pendingQuery = "SELECT COUNT(*) AS total FROM complaints $where AND status='pending'";
$pendingResult = $conn->query($pendingQuery);
$totalPending = ($pendingResult && $pendingResult->num_rows > 0) ? $pendingResult->fetch_assoc()['total'] : 0;

$resolvedQuery = "SELECT COUNT(*) AS total FROM complaints $where AND status='resolved'";
$resolvedResult = $conn->query($resolvedQuery);
$totalResolved = ($resolvedResult && $resolvedResult->num_rows > 0) ? $resolvedResult->fetch_assoc()['total'] : 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <style>
        *{
            box-sizing:border-box;
            font-family:Arial,sans-serif;
        }

        body{
            margin:0;
            background:#f4f6f9;
            display:flex;
            min-height:100vh;
        }

        .sidebar{
            width:250px;
            background:#1f2d3d;
            color:white;
            padding:20px 0;
            position:fixed;
            height:100%;
        }

        .sidebar h2{
            text-align:center;
            margin-bottom:30px;
        }

        .sidebar ul{
            list-style:none;
            padding:0;
            margin:0;
        }

        .sidebar ul li{
            padding:15px 25px;
        }

        .sidebar ul li:hover,
        .sidebar ul li.active{
            background:#32475b;
        }

        .sidebar ul li a{
            color:white;
            text-decoration:none;
            display:block;
        }

        .main{
            margin-left:250px;
            flex:1;
            padding:20px;
        }

        .header,
        .panel,
        .card{
            background:white;
            border-radius:12px;
            box-shadow:0 2px 6px rgba(0,0,0,0.08);
        }

        .header{
            padding:20px;
            margin-bottom:20px;
        }

        .header h1{
            margin:0;
            color:#333;
        }

        .header p{
            color:#777;
            margin-top:5px;
        }

        .cards{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(180px,1fr));
            gap:15px;
            margin-bottom:20px;
        }

        .card{
            padding:20px;
            border-left:6px solid #3498db;
        }

        .card h3{
            margin:0 0 10px 0;
            font-size:15px;
            color:#666;
        }

        .card .number{
            font-size:28px;
            font-weight:bold;
            color:#222;
        }

        .card.blue{ border-left-color:#3498db; }
        .card.green{ border-left-color:#2ecc71; }
        .card.orange{ border-left-color:#f39c12; }
        .card.red{ border-left-color:#e74c3c; }
        .card.purple{ border-left-color:#9b59b6; }

        .panel{
            padding:20px;
            margin-bottom:20px;
        }

        .panel h2{
            margin-top:0;
            color:#333;
        }

        .filter-grid{
            display:grid;
            grid-template-columns:repeat(auto-fit, minmax(200px,1fr));
            gap:15px;
            margin-bottom:15px;
        }

        label{
            display:block;
            margin-bottom:6px;
            font-size:14px;
            color:#444;
            font-weight:bold;
        }

        input, select{
            width:100%;
            padding:10px;
            border:1px solid #ccc;
            border-radius:8px;
        }

        .btn{
            display:inline-block;
            padding:10px 15px;
            border:none;
            border-radius:8px;
            color:white;
            cursor:pointer;
            text-decoration:none;
            margin-right:10px;
            margin-top:10px;
        }

        .generate{ background:#3498db; }
        .excel{ background:#2ecc71; }
        .pdf{ background:#e74c3c; }

        .table-wrapper{
            overflow-x:auto;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        th, td{
            padding:12px;
            border-bottom:1px solid #eee;
            text-align:left;
            font-size:14px;
            vertical-align:top;
        }

        thead{
            background:#f8fafc;
        }

        .status-badge{
            display:inline-block;
            padding:5px 10px;
            border-radius:12px;
            font-size:12px;
            color:white;
        }

        .pending{
            background:#f39c12;
        }

        .resolved{
            background:#2ecc71;
        }

        @media (max-width: 900px){
            .sidebar{
                width:200px;
            }

            .main{
                margin-left:200px;
            }
        }

        @media (max-width: 700px){
            body{
                flex-direction:column;
            }

            .sidebar{
                position:relative;
                width:100%;
                height:auto;
            }

            .main{
                margin-left:0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2><?php echo ($_SESSION['role'] == 'admin') ? 'Admin Panel' : 'Dean Panel'; ?></h2>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="suggestions.php">Suggestions</a></li>
        <li class="active"><a href="reports.php">Reports</a></li>
        <?php if($_SESSION['role'] == 'admin'): ?>
            <li><a href="settings.php">Settings</a></li>
        <?php endif; ?>
        <li><a href="logout.php" onclick="return confirm('Are you sure you want to log out?')">Logout</a></li>
    </ul>
</div>

<div class="main">
    <div class="header">
        <h1>Reports Dashboard</h1>
        <p>Generate official system reports by date, status, type, and department</p>
    </div>

    <div class="cards">
        <div class="card blue">
            <h3>Total Records</h3>
            <div class="number"><?php echo $totalRecords; ?></div>
        </div>

        <div class="card green">
            <h3>Total Complaints</h3>
            <div class="number"><?php echo $totalComplaints; ?></div>
        </div>

        <div class="card purple">
            <h3>Total Suggestions</h3>
            <div class="number"><?php echo $totalSuggestions; ?></div>
        </div>

        <div class="card orange">
            <h3>Pending</h3>
            <div class="number"><?php echo $totalPending; ?></div>
        </div>

        <div class="card red">
            <h3>Resolved</h3>
            <div class="number"><?php echo $totalResolved; ?></div>
        </div>
    </div>

    <div class="panel">
        <h2>Generate Report</h2>

        <form method="GET">
            <div class="filter-grid">
                <div>
                    <label>From Date</label>
                    <input type="date" name="from_date" value="<?php echo htmlspecialchars($from_date); ?>">
                </div>

                <div>
                    <label>To Date</label>
                    <input type="date" name="to_date" value="<?php echo htmlspecialchars($to_date); ?>">
                </div>

                <div>
                    <label>Status</label>
                    <select name="status">
                        <option value="">All Status</option>
                        <option value="pending" <?php if($status=='pending') echo 'selected'; ?>>Pending</option>
                        <option value="resolved" <?php if($status=='resolved') echo 'selected'; ?>>Resolved</option>
                    </select>
                </div>

                <div>
                    <label>Type</label>
                    <select name="type">
                        <option value="">All Type</option>
                        <option value="complaint" <?php if($type=='complaint') echo 'selected'; ?>>Complaint</option>
                        <option value="suggestion" <?php if($type=='suggestion') echo 'selected'; ?>>Suggestion</option>
                    </select>
                </div>

                <div>
                    <label>Department</label>
                    <select name="college">
                        <option value="">All Departments</option>
                        <option value="College of Computing and Information Sciences" <?php if($college=='College of Computing and Information Sciences') echo 'selected'; ?>>College of Computing and Information Sciences</option>
                        <option value="College of Technology and Allied Sciences" <?php if($college=='College of Technology and Allied Sciences') echo 'selected'; ?>>College of Technology and Allied Sciences</option>
                        <option value="College of Criminal Justice" <?php if($college=='College of Criminal Justice') echo 'selected'; ?>>College of Criminal Justice</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn generate">Generate Report</button>

            <a class="btn excel" href="export_excel.php?from_date=<?php echo urlencode($from_date); ?>&to_date=<?php echo urlencode($to_date); ?>&status=<?php echo urlencode($status); ?>&type=<?php echo urlencode($type); ?>&college=<?php echo urlencode($college); ?>">
                Export Excel
            </a>

            <a class="btn pdf" href="export_pdf.php?from_date=<?php echo urlencode($from_date); ?>&to_date=<?php echo urlencode($to_date); ?>&status=<?php echo urlencode($status); ?>&type=<?php echo urlencode($type); ?>&college=<?php echo urlencode($college); ?>">
                Export PDF
            </a>
        </form>
    </div>

    <div class="panel">
        <h2>Generated Report</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Department</th>
                        <th>Type</th>
                        <th>Subject</th>
                        <th>Message</th>
                        <th>Status</th>
                        <th>Date Submitted</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): ?>
                        <?php while($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($row['id']); ?></td>
                                <td><?php echo htmlspecialchars($row['fullname']); ?></td>
                                <td><?php echo htmlspecialchars($row['college']); ?></td>
                                <td><?php echo htmlspecialchars(ucfirst($row['type'])); ?></td>
                                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                                <td><?php echo htmlspecialchars($row['message']); ?></td>
                                <td>
                                    <span class="status-badge <?php echo htmlspecialchars($row['status']); ?>">
                                        <?php echo htmlspecialchars(ucfirst($row['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">No report data found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>