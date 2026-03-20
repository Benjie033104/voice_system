<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

$query = "SELECT * FROM users WHERE username='$username' AND password='$password' AND role='$role'";
$result = $conn->query($query);

if($result->num_rows > 0){

    $user = $result->fetch_assoc();

    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['college'] = $user['college'];   // ← ADD THIS LINE

    /* REDIRECT BASED ON ROLE */

    if($role == "admin" || $role == "dean"){
        header("Location: dashboard.php");
    }
    else{
        header("Location: student_dashboard.php");
    }

}else{
    echo "Invalid login credentials.";
}

}
?>