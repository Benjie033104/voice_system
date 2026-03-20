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

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=voice_report.csv');

$output = fopen('php://output', 'w');

fputcsv($output, ['ID', 'Full Name', 'Department', 'Type', 'Subject', 'Message', 'Status', 'Created At']);

while($row = $result->fetch_assoc()){
    fputcsv($output, [
        $row['id'],
        $row['fullname'],
        $row['college'],
        $row['type'],
        $row['subject'],
        $row['message'],
        $row['status'],
        $row['created_at']
    ]);
}

fclose($output);
exit();
?>