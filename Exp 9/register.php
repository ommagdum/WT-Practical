<?php
session_start();
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "student_db";
$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if($conn->connect_error) {die("Connection failed: " .$conn->connect_error);}

if(isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO students(name, email, username, password) VALUES ('$name','$email','$username','$password')";
    if($conn->query($sql)===TRUE) {
        echo "<p style='color:green;'><a>Registration successful!</a></p>";
    }else{
        echo "<p style='color:red;'>Error:".$conn->error."</p>";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
</head>
<body>
    <h2>Student Registration</h2>
    <form method="post">
        Name:<input type="text" name="name" required><br><br>
        Email:<input type="email" name="email" required><br><br>
        Username:<input type="text" name="username" required><br><br>
        Password:<input type="password" name="password" required><br><br>
        <input type="submit" name="register" value="register">
    </form>
</body>
</html>