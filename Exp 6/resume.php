<!DOCTYPE html>
<html>
<head>
    <title>Resume Submission</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { margin-bottom: 30px; }
        label { display: block; margin-top: 10px; }
        input, textarea { width: 300px; padding: 5px; }
        img { max-width: 150px; margin-top: 10px; }
        .resume { border: 1px solid #000; padding: 15px; width: 400px; }
    </style>
</head>

<body>

<h2>Resume Submission Form</h2>

<form method="post" enctype="multipart/form-data">
    <label>Full Name:</label>
    <input type="text" name="name" required>

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Education:</label>
    <textarea name="education" required></textarea>

    <label>Experience:</label>
    <textarea name="experience" required></textarea>

    <label>Upload Photo (jpg, png):</label>
    <input type="file" name="photo" accept=".jpg,.jpeg,.png" required>

    <label>Upload Resume (PDF):</label>
    <input type="file" name="resume" accept=".pdf" required>

    <br><br>
    <input type="submit" name="submit" value="Submit">
</form>

<?php
if (isset($_POST['submit'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $education = $_POST['education'];
    $experience = $_POST['experience'];

    // Photo upload
    $photo = $_FILES['photo'];
    $photoName = $photo['name'];
    $photoTmp = $photo['tmp_name'];
    $photoExt = strtolower(pathinfo($photoName, PATHINFO_EXTENSION));
    $photoAllowed = ['jpg', 'jpeg', 'png'];

    // Resume upload
    $resume = $_FILES['resume'];
    $resumeName = $resume['name'];
    $resumeTmp = $resume['tmp_name'];
    $resumeExt = strtolower(pathinfo($resumeName, PATHINFO_EXTENSION));

    if (in_array($photoExt, $photoAllowed) && $resumeExt == 'pdf') {

        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir);

        $photoPath = $uploadDir . $photoName;
        $resumePath = $uploadDir . $resumeName;

        move_uploaded_file($photoTmp, $photoPath);
        move_uploaded_file($resumeTmp, $resumePath);

        echo "<div class='resume'>";
        echo "<h3>$name</h3>";
        echo "<p><strong>Email:</strong> $email</p>";
        echo "<p><strong>Education:</strong><br>$education</p>";
        echo "<p><strong>Experience:</strong><br>$experience</p>";
        echo "<img src='$photoPath' alt='Photo'><br><br>";
        echo "<a href='$resumePath' target='_blank'>Download Resume (PDF)</a>";
        echo "</div>";

    } else {
        echo "<p style='color:red;'>Invalid file type. Please upload jpg/png for photo and PDF for resume.</p>";
    }
}
?>

</body>
</html>
