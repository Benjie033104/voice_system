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

$query = "SELECT * FROM complaints $where ORDER BY created_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>VOICE Report</title>
    <style>
        body{
            font-family:Arial,sans-serif;
            padding:20px;
        }

        h1{
            margin-bottom:5px;
        }

        p{
            margin-top:0;
            color:#666;
        }

        .filter-info{
            margin:15px 0;
            font-size:13px;
            color:#444;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-top:20px;
        }

        th, td{
            border:1px solid #ccc;
            padding:8px;
            text-align:left;
            font-size:12px;
            vertical-align:top;
        }

        th{
            background:#f2f2f2;
        }

        .print-btn{
            margin-bottom:15px;
            padding:10px 15px;
            background:#3498db;
            color:white;
            border:none;
            cursor:pointer;
            border-radius:6px;
        }

        @media print {
            .print-btn{
                display:none;
            }
        }
    </style>
</head>
<body>

<button class="print-btn" onclick="window.print()">Print / Save as PDF</button>

<h1>VOICE System Report</h1>
<p>Generated report by filters</p>

<div class="filter-info">
    <strong>Filters Applied:</strong><br>
    From Date: <?php echo $from_date != '' ? htmlspecialchars($from_date) : 'All'; ?><br>
    To Date: <?php echo $to_date != '' ? htmlspecialchars($to_date) : 'All'; ?><br>
    Status: <?php echo $status != '' ? htmlspecialchars(ucfirst($status)) : 'All'; ?><br>
    Type: <?php echo $type != '' ? htmlspecialchars(ucfirst($type)) : 'All'; ?><br>
    Department: <?php echo $college != '' ? htmlspecialchars($college) : 'All'; ?>
</div>

<table>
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

    <?php if($result && $result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['id']); ?></td>
            <td><?php echo htmlspecialchars($row['fullname']); ?></td>
            <td><?php echo htmlspecialchars($row['college']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($row['type'])); ?></td>
            <td><?php echo htmlspecialchars($row['subject']); ?></td>
            <td><?php echo htmlspecialchars($row['message']); ?></td>
            <td><?php echo htmlspecialchars(ucfirst($row['status'])); ?></td>
            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
        </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="8">No report data found.</td>
        </tr>
    <?php endif; ?>
</table>

</body>
</html>