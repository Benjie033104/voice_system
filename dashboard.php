<?php
session_start();

if(!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'dean'])){
    header("Location: index.php");
    exit();
}

include 'db.php';
?>
<?php
include 'db.php';

/* TOTAL COUNTS */
$totalComplaintsQuery = "SELECT COUNT(*) AS total FROM complaints WHERE type='complaint'";
$totalSuggestionsQuery = "SELECT COUNT(*) AS total FROM complaints WHERE type='suggestion'";
$pendingCasesQuery = "SELECT COUNT(*) AS total FROM complaints WHERE status='pending'";
$resolvedCasesQuery = "SELECT COUNT(*) AS total FROM complaints WHERE status='resolved'";

$totalComplaints = $conn->query($totalComplaintsQuery)->fetch_assoc()['total'];
$totalSuggestions = $conn->query($totalSuggestionsQuery)->fetch_assoc()['total'];
$pendingCases = $conn->query($pendingCasesQuery)->fetch_assoc()['total'];
$resolvedCases = $conn->query($resolvedCasesQuery)->fetch_assoc()['total'];

/* RECENT ACTIVITY */
$recentActivityQuery = "SELECT fullname, type, subject, status, created_at 
                        FROM complaints 
                        ORDER BY created_at DESC 
                        LIMIT 6";
$recentActivityResult = $conn->query($recentActivityQuery);

/* MONTHLY CHART DATA */
$monthlyComplaints = array_fill(1, 12, 0);
$monthlySuggestions = array_fill(1, 12, 0);

$chartQuery = "
    SELECT MONTH(created_at) AS month, type, COUNT(*) AS total
    FROM complaints
    WHERE YEAR(created_at) = YEAR(CURDATE())
    GROUP BY MONTH(created_at), type
";
$chartResult = $conn->query($chartQuery);

while ($row = $chartResult->fetch_assoc()) {
    $month = (int)$row['month'];
    $type = $row['type'];
    $total = (int)$row['total'];

    if ($type == 'complaint') {
        $monthlyComplaints[$month] = $total;
    } else {
        $monthlySuggestions[$month] = $total;
    }
}

/* PERCENTAGES */
$totalCases = $totalComplaints + $totalSuggestions;
$pendingPercent = $totalCases > 0 ? ($pendingCases / $totalCases) * 100 : 0;
$resolvedPercent = $totalCases > 0 ? ($resolvedCases / $totalCases) * 100 : 0;
$complaintPercent = $totalCases > 0 ? ($totalComplaints / $totalCases) * 100 : 0;
$suggestionPercent = $totalCases > 0 ? ($totalSuggestions / $totalCases) * 100 : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dean Dashboard</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            cursor: pointer;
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

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .card h3 {
            font-size: 16px;
            color: #666;
            margin-bottom: 10px;
        }

        .card .number {
            font-size: 30px;
            font-weight: bold;
            color: #222;
        }

        .card.blue { border-left: 6px solid #3498db; }
        .card.green { border-left: 6px solid #2ecc71; }
        .card.orange { border-left: 6px solid #f39c12; }
        .card.red { border-left: 6px solid #e74c3c; }

        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
        }

        .panel {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }

        .panel h2 {
            margin-bottom: 20px;
            font-size: 20px;
            color: #333;
        }

        .quick-stat {
            margin-bottom: 15px;
        }

        .quick-stat p {
            margin-bottom: 6px;
            color: #444;
            font-size: 14px;
        }

        .progress {
            background: #eee;
            border-radius: 20px;
            overflow: hidden;
            height: 12px;
        }

        .progress span {
            display: block;
            height: 100%;
            border-radius: 20px;
        }

        .activity-list {
            list-style: none;
        }

        .activity-list li {
            padding: 12px 0;
            border-bottom: 1px solid #eee;
            color: #555;
            font-size: 14px;
        }

        .activity-list li:last-child {
            border-bottom: none;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            color: white;
        }

        .pending {
            background: #f39c12;
        }

        .resolved {
            background: #2ecc71;
        }

        @media (max-width: 900px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar {
                width: 200px;
            }

            .main {
                margin-left: 200px;
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            body {
                flex-direction: column;
            }

            .main {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>
    <?php 
    if($_SESSION['role'] == 'admin'){
        echo "Admin Panel";
    } else {
        echo "Dean Panel";
    }
    ?>
    </h2>
    <ul>
        <li class="active"><a href="dashboard.php">Dashboard</a></li>
        <li><a href="complaints.php">Complaints</a></li>
        <li><a href="suggestions.php">Suggestions</a></li>
        <li><a href="reports.php">Reports</a></li>

        <?php if($_SESSION['role'] == 'admin'): ?>
            <li><a href="settings.php">Settings</a></li>
        <?php endif; ?>

        <li>
<a href="logout.php" onclick="return confirm('Do you really want to log out?')">
Logout
</a>
</li>
    </ul>
</div>
<div class="main">
    <div class="header">
        <h1>Dashboard</h1>
        <p>Overall system summary and recent activity overview</p>
    </div>

    <div class="cards">
        <div class="card blue">
            <h3>Total Complaints</h3>
            <div class="number"><?php echo $totalComplaints; ?></div>
        </div>

        <div class="card green">
            <h3>Total Suggestions</h3>
            <div class="number"><?php echo $totalSuggestions; ?></div>
        </div>

        <div class="card orange">
            <h3>Pending Cases</h3>
            <div class="number"><?php echo $pendingCases; ?></div>
        </div>

        <div class="card red">
            <h3>Resolved Cases</h3>
            <div class="number"><?php echo $resolvedCases; ?></div>
        </div>
    </div>

    <div class="content-grid">
        <div class="panel">
            <h2>Charts and Quick Statistics</h2>
            <canvas id="dashboardChart" height="120"></canvas>

            <div style="margin-top: 25px;">
                <div class="quick-stat">
                    <p>Pending Rate (<?php echo round($pendingPercent); ?>%)</p>
                    <div class="progress">
                        <span style="width: <?php echo $pendingPercent; ?>%; background:#f39c12;"></span>
                    </div>
                </div>

                <div class="quick-stat">
                    <p>Resolved Rate (<?php echo round($resolvedPercent); ?>%)</p>
                    <div class="progress">
                        <span style="width: <?php echo $resolvedPercent; ?>%; background:#2ecc71;"></span>
                    </div>
                </div>

                <div class="quick-stat">
                    <p>Complaints Volume (<?php echo round($complaintPercent); ?>%)</p>
                    <div class="progress">
                        <span style="width: <?php echo $complaintPercent; ?>%; background:#3498db;"></span>
                    </div>
                </div>

                <div class="quick-stat">
                    <p>Suggestions Volume (<?php echo round($suggestionPercent); ?>%)</p>
                    <div class="progress">
                        <span style="width: <?php echo $suggestionPercent; ?>%; background:#9b59b6;"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="panel">
            <h2>Recent Activity Overview</h2>
            <ul class="activity-list">
                <?php if ($recentActivityResult->num_rows > 0): ?>
                    <?php while($row = $recentActivityResult->fetch_assoc()): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($row['fullname']); ?></strong>
                            submitted a
                            <strong><?php echo htmlspecialchars($row['type']); ?></strong>
                            about
                            <em><?php echo htmlspecialchars($row['subject']); ?></em>
                            <br><br>
                            <span class="status-badge <?php echo $row['status']; ?>">
                                <?php echo ucfirst($row['status']); ?>
                            </span>
                            <small style="color:#888; margin-left:8px;">
                                <?php echo date("M d, Y h:i A", strtotime($row['created_at'])); ?>
                            </small>
                        </li>
                    <?php endwhile; ?>
                <?php else: ?>
                    <li>No recent activity found.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>

<script>
const ctx = document.getElementById('dashboardChart').getContext('2d');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [
            {
                label: 'Complaints',
                data: <?php echo json_encode(array_values($monthlyComplaints)); ?>,
                backgroundColor: '#3498db'
            },
            {
                label: 'Suggestions',
                data: <?php echo json_encode(array_values($monthlySuggestions)); ?>,
                backgroundColor: '#2ecc71'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});
</script>

</body>
</html>