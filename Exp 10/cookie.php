<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cookie Management In PHP</title>
    <style>
        body {font-family: Arial, sans-serif; margin: 20px;}
        input {padding: 5px; margin-top: 5px;}
        .cookie-box {margin-top: 20px; padding: 10px; border: 1px solid #000; width: 400px;}
    </style>
</head>
<body>
    <h2>Cookie Management</h2>
    <?php

    // Set a cookie
    if(isset($_POST['set'])) {
        setcookie("username", $_POST['username'], time()+3600);
        header("Location:" . $_SERVER['PHP_SELF']);
        echo "<p>Cookie 'username' has been set!</p>";
    }

    // Update a cookie
    if(isset($_POST['update'])) {
        if(isset($_COOKIE['username'])) {
            setcookie("username", $_POST['username'], time()+3600);
            header("Location:" . $_SERVER['PHP_SELF']);
            echo "<p>Cookie 'username' has been updated!</p>";
        } else {
            echo "<p>No cookie found to update.</p>";
        }
    }

    // Delete cookie
    if(isset($_POST['delete'])) {
        if(isset($_COOKIE['username'])) {
            setcookie("username", "", time()-3600);
            header("Location:" . $_SERVER['PHP_SELF']);
            echo "<p>Cookie 'username' has been deleted!</p>";
        } else{
            echo "<p>No cookie found to delete.</p>";
        }
    }

    // Retrive cookie
    if(isset($_COOKIE['username'])) {
        echo "<div class='cookie-box'><strong>Stored Cookie:</strong> ".$_COOKIE['username']."</div>";
    } else {
        echo "<div class='cookie-box'><strong>No cookie stored yet.</strong></div>";
    }
    ?>

    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" required><br><br>
        <input type="submit" name="set" value="Set Cookie">
        <input type="submit" name="update" value="Update Cookie">
        <input type="submit" name="delete" value="Delete Cookie">
    </form> 
</body>
</html>