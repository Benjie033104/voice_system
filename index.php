<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>VOICE System Login</title>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}

.login-card {
    background-color: #fff;
    padding: 40px 30px;
    border-radius: 10px;
    box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
    width: 350px;
    display: flex;
    flex-direction: column;
}

.login-card h2 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}

.form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

label {
    margin-bottom: 5px;
    font-weight: bold;
}

input[type="text"],
input[type="password"],
select,
button.login-btn {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
    box-sizing: border-box;
}

select {
    appearance: none;
}

.forgot-password {
    margin-top: 5px;
    font-style: italic;
    color: blue;
    font-size: 13px;
    text-decoration: none;
}

.forgot-password:hover {
    text-decoration: underline;
}

.login-btn {
    background-color: #b10578;
    color: white;
    border: none;
    cursor: pointer;
}

.login-btn:hover {
    background-color:#061d36;
}

.login-info {
    text-align: center;
    margin-top: 20px;
}

.system-name {
    font-weight: bold;
    font-size: 16px;
    margin: 0;
    white-space: pre-wrap;
    text-align: center;
    font-family: inherit;
}

.university-name {
    font-weight: normal;
    font-size: 12px;
    margin: 0;
    color: #555;
}
</style>

</head>
<body>

<div class="login-card">
    <h2>VOICE</h2>

    <form action="loginprocess.php" method="POST">

        <div class="form-group">
            <label for="role">Login as:</label>
            <select id="role" name="role" required>
                <option value="admin">Admin</option>
                <option value="dean">Dean</option>
                <option value="student">Student</option>
            </select>
        </div>

        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" placeholder="Enter username" required>
        </div>

        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required>
            <a href="#" class="forgot-password">Forgot Password?</a>
        </div>

        <div class="form-group">
            <button type="submit" name="login" value="1" class="login-btn">Login</button>
        </div>
<div style="text-align:center; margin-top:10px;">
    <a href="register.php">Create Student Account</a>
</div>
    </form>

  



</div>

</body>
</html>