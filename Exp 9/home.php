<?php 
session_start();

if(!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

if(isset($_POST['logout'])) {
    session_destroy();
    header("Location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['username'];?></h2>
    <p>This is student dashboard</p>
    <form method="post">
        <input type="submit" name="logout" value="Logout">
    </form>
</body>
</html>