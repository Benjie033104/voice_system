<?php
session_start();
include 'db.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'student'){
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['chat_history'])) {
    $_SESSION['chat_history'] = [];
}

$successMessage = "";
$errorMessage = "";
$showOtherForm = false;

/* CHATBOT NUMBER OPTIONS */
if (isset($_POST['number']) && $_POST['number'] != "") {

    $selectedNumber = (int)$_POST['number'];

    if ($selectedNumber === 10) {
        $_SESSION['chat_history'][] = [
            "type" => "user",
            "message" => "10 - Other Concerns"
        ];

        $_SESSION['chat_history'][] = [
            "type" => "bot",
            "message" => "Please choose whether your concern is a complaint or suggestion, then enter the subject and message below."
        ];

        $showOtherForm = true;
    } else {
        $query = "SELECT id, question, answer FROM chatbot_management WHERE id=$selectedNumber";
        $result = $conn->query($query);

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();

            $_SESSION['chat_history'][] = [
                "type" => "user",
                "message" => "Question ".$row['id'].": ".$row['question']
            ];

            $_SESSION['chat_history'][] = [
                "type" => "bot",
                "message" => $row['answer']
            ];
        } else {
            $_SESSION['chat_history'][] = [
                "type" => "bot",
                "message" => "Invalid option. Please choose a valid number."
            ];
        }
    }
}

/* SAVE MANUAL CONCERN */
if (isset($_POST['submit_other'])) {
    $fullname = $_SESSION['username'];
    $type = trim($_POST['type']);
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    if ($type == "" || $subject == "" || $message == "") {
        $errorMessage = "Please fill in all fields.";
        $showOtherForm = true;
    } else {
        $fullname = $conn->real_escape_string($fullname);
        $type = $conn->real_escape_string($type);
        $subject = $conn->real_escape_string($subject);
        $message = $conn->real_escape_string($message);

        $insertQuery = "INSERT INTO complaints (fullname, type, subject, message, status)
                        VALUES ('$fullname', '$type', '$subject', '$message', 'pending')";

        if ($conn->query($insertQuery)) {
            $successMessage = ucfirst($type) . " submitted successfully.";

            $_SESSION['chat_history'][] = [
                "type" => "user",
                "message" => "Submitted a ".$type.": ".$subject
            ];

            $_SESSION['chat_history'][] = [
                "type" => "bot",
                "message" => "Your ".$type." has been submitted successfully and sent to the admin/dean for review."
            ];

            $showOtherForm = false;
        } else {
            $errorMessage = "Error: " . $conn->error;
            $showOtherForm = true;
        }
    }
}

if (isset($_POST['clear_chat'])) {
    $_SESSION['chat_history'] = [];
    $showOtherForm = false;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>VOICE Chatbot</title>

<style>

*{
box-sizing:border-box;
font-family:Arial;
}

body{
margin:0;
background:#f4f6f9;
padding:30px;   
}

.chat-container{
max-width:800px;
margin:auto;
background:white;
border-radius:12px;
box-shadow:0 2px 8px rgba(0,0,0,0.08);
overflow:hidden;
}

.chat-header{
background:#1f2d3d;
color:white;
padding:20px;
}

.chat-header h1{
margin:0;
font-size:24px;
}

.chat-header p{
margin-top:5px;
font-size:14px;
}

.chat-body{
padding:20px;
height:350px;
overflow-y:auto;
display:flex;
flex-direction:column;
}

.message{
margin-bottom:12px;
padding:12px 14px;
border-radius:10px;
max-width:80%;
}

.user{
background:#3498db;
color:white;
margin-left:auto;
}

.bot{
background:#ecf0f1;
color:#333;
margin-right:auto;
}

.sample-questions{
padding:0 20px 20px;
}

.chat-form{
padding:20px;
border-top:1px solid #eee;
}

.chat-form select,
.chat-form input,
.chat-form textarea{
padding:10px;
width:100%;
border-radius:6px;
border:1px solid #ccc;
margin-bottom:10px;
}

.chat-form textarea{
min-height:120px;
resize:vertical;
}

.chat-form button{
margin-top:10px;
padding:10px 15px;
background:#3498db;
color:white;
border:none;
border-radius:6px;
cursor:pointer;
}

.clear{
background:#e74c3c;
margin-left:5px;
}

.success{
color:green;
margin:10px 20px;
}

.error{
color:red;
margin:10px 20px;
}

/* LOGOUT BUTTON */

.button-row{
display:flex;
justify-content:space-between;
align-items:center;
}

.left-buttons{
display:flex;
gap:10px;
}

.logout-btn{
background:#e74c3c;
color:white;
border:none;
padding:10px 16px;
border-radius:6px;
cursor:pointer;
}

.logout-btn:hover{
background:#c0392b;
}
</style>

</head>

<body>

<div class="chat-container">

<div class="chat-header">
<h1>VOICE Chatbot</h1>
<p>Ask about complaints, suggestions, and school concerns</p>
</div>

<div class="chat-body" id="chatBody">

<?php
if(!empty($_SESSION['chat_history'])){

foreach($_SESSION['chat_history'] as $chat){
    echo '<div class="message '.$chat['type'].'">';
    echo nl2br(htmlspecialchars($chat['message']));
    echo '</div>';
}

}else{

echo '<div class="message bot">
Hello! Choose a question number below and I will help you.
</div>';

}
?>

</div>

<?php if ($successMessage != ""): ?>
<div class="success"><?php echo htmlspecialchars($successMessage); ?></div>
<?php endif; ?>

<?php if ($errorMessage != ""): ?>
<div class="error"><?php echo htmlspecialchars($errorMessage); ?></div>
<?php endif; ?>

<div class="sample-questions">

<b>Sample questions:</b>

<ul>
<?php
$q = $conn->query("SELECT id, question FROM chatbot_management ORDER BY id ASC");
while($row = $q->fetch_assoc()){
echo "<li>".$row['id']." - ".htmlspecialchars($row['question'])."</li>";
}
?>
<li>10 - Other Concerns</li>
</ul>


<form method="POST" class="chat-form">

<select name="number">
<option value="">Select question number</option>

<?php
$q2 = $conn->query("SELECT id FROM chatbot_management ORDER BY id ASC");
while($row = $q2->fetch_assoc()){
echo "<option value='".$row['id']."'>Question ".$row['id']."</option>";
}
?>

<option value="10">Question 10 - Other Concerns</option>

</select>
<div class="button-row">

<div class="left-buttons">
<button type="submit">Ask</button>
<button type="submit" name="clear_chat" class="clear">Clear Chat</button>
</div>

<button type="button" class="logout-btn" onclick="confirmLogout()">Logout</button>

</div>

</form>

<?php if ($showOtherForm): ?>
<form method="POST" class="chat-form" style="border-top:1px solid #ddd;">

<select name="type" required>
<option value="">Select Type</option>
<option value="complaint">Complaint</option>
<option value="suggestion">Suggestion</option>
</select>

<input type="text" name="subject" placeholder="Enter subject" required>

<textarea name="message" placeholder="Type your concern here..." required></textarea>

<button type="submit" name="submit_other">Submit Concern</button>

</form>
<?php endif; ?>

</div>

<!-- LOGOUT BUTTON -->

<script>

var chat = document.getElementById("chatBody");
chat.scrollTop = chat.scrollHeight;

function confirmLogout(){
if(confirm("Are you sure you want to logout?")){
window.location="logout.php";
}
}

</script>

</body>
</html>