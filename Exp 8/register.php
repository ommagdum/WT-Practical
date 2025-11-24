<?php
$dbserver = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "registration_db";

$conn = new mysqli($dbserver, $dbusername, $dbpassword, $dbname);

if($conn->connect_error) {
    die("Connection failed: ".$conn->connect_error);
}

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name, email, username, password) VALUES('$name','$email','$username','$password')";

    if($conn->query($sql)===TRUE){
        echo "<p style='color:green;'>Registration Successful!</p>";
    } else {
        echo "<p style='color:red;'>Error: ".$conn->error."</p>";
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body {font-family: Arial, sans-serif; margin: 20px;}
        label {display: block; margin-top: 10px;}
        input {padding: 5px; width: 300px;}
        input[type="submit"] {width: auto; margin-top: 15px}
    </style>
</head>
<body>
    <h2>User Registration Form</h2>
    <form method="post">
        <label>Full Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Username:</label>
        <input type="text" name="username" required><br><br>

        <label>Password:</label>
        <input type="password" name="password" required><br><br>

        <input type="submit" name="submit" value="Register">
    </form>
</body>
</html>