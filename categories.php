<?php
session_start();

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit();
}

include 'db.php';

/* ADD CATEGORY */
if(isset($_POST['add_category'])){
    $name = $_POST['category_name'];
    $description = $_POST['description'];

    $conn->query("INSERT INTO categories (category_name, description) VALUES ('$name','$description')");
}

/* DELETE CATEGORY */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM categories WHERE id=$id");
}

/* FETCH ALL */
$result = $conn->query("SELECT * FROM categories ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Categories</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
display:flex;
}

.sidebar{
width:250px;
background:#1f2d3d;
color:white;
height:100vh;
padding:20px 0;
}

.sidebar h2{
text-align:center;
margin-bottom:30px;
}

.sidebar ul{
list-style:none;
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
flex:1;
padding:30px;
}

.card{
background:white;
padding:20px;
border-radius:10px;
margin-bottom:20px;
box-shadow:0 2px 6px rgba(0,0,0,0.08);
}

input,textarea{
width:100%;
padding:10px;
margin-bottom:10px;
border-radius:5px;
border:1px solid #ccc;
}

button{
padding:10px 15px;
background:#3498db;
color:white;
border:none;
border-radius:5px;
cursor:pointer;
}

table{
width:100%;
border-collapse:collapse;
background:white;
}

th,td{
padding:12px;
border-bottom:1px solid #eee;
}

.delete{
color:red;
text-decoration:none;
}

</style>

</head>

<body>

<div class="sidebar">
<h2>Admin Panel</h2>
<ul>
<li><a href="admin_dashboard.php">Dashboard</a></li>
<li><a href="complaints.php">Complaints</a></li>
<li><a href="suggestions.php">Suggestions</a></li>
<li class="active"><a href="categories.php">Categories</a></li>
<li>
<a href="logout.php" onclick="return confirm('Do you really want to log out of the VOICE system?')">
Logout
</a>
</li>
</ul>
</div>

<div class="main">

<div class="card">
<h2>Add Category</h2>

<form method="POST">

<input type="text" name="category_name" placeholder="Category Name" required>

<textarea name="description" placeholder="Description (optional)"></textarea>

<button type="submit" name="add_category">Add Category</button>

</form>
</div>


<div class="card">
<h2>All Categories</h2>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Description</th>
<th>Created</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['category_name']; ?></td>

<td><?php echo $row['description']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>
<a class="delete" href="?delete=<?php echo $row['id']; ?>" onclick="return confirm('Delete this category?')">
Delete
</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>