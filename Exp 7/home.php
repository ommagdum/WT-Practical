<?php
session_start();

if(!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit();
}

$result = "";

if(isset($_POST['calculate'])) {
    $num1 = $_POST['num1'];
    $operation = $_POST['calculate'];
    $num2 = $_POST['num2'];

    switch($operation) {
        case 'Add': $result = $num1 + $num2; break;
        case 'Subtract': $result = $num1 - $num2; break;
        case 'Multiply': $result = $num1 * $num2; break;
        case 'Divide': $result = ($num2 == 0) ? "Cannot divide by zero" : $num1 / $num2;
    }
}

if(isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Home</title>
</head>
<body>

<h2>Welcome, <?php echo $_SESSION['username']; ?></h2>

<form method="post">
    Number 1: <input type="number" name="num1" required><br><br>
    Number 2: <input type="number" name="num2" required><br><br>

    <input type="submit" name="calculate" value="Add">
    <input type="submit" name="calculate" value="Subtract">
    <input type="submit" name="calculate" value="Multiply">
    <input type="submit" name="calculate" value="Divide"><br><br>

    <input type="submit" name="logout" value="Logout">
</form>

<?php
if($result !== "") {
    echo "<h3>Result: $result</h3>";
}
?>

</body>
</html>
