<?php
session_start();

$error = "";

if(isset($_POST['login'])) {

    $user = $_POST['username'];
    $pass = $_POST['password'];

    if(isset($_SESSION['username']) && $user === $_SESSION['username'] && $pass === $_SESSION['password']) {
        $_SESSION['loggedin'] = true;
        header("Location: home.php");
        exit();
    } else {
        $error = "Invalid credentials!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Page</title>
</head>
<body>

    <h2>Login</h2>

    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" name="login" value="Login">
    </form>

</body>
</html>
