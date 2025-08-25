<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $id = trim($_POST['student_id']);
    $subject = $_POST['subject'];
    $grade = (int)$_POST['grade'];

    if ($name && $id && $subject && $grade >= 0 && $grade <= 100) {
        $students = json_decode(file_get_contents("grades.json"), true);
        if (!$students) $students = [];

        $students[] = [
            "name" => $name,
            "id" => $id,
            "subject" => $subject,
            "grade" => $grade
        ];

        file_put_contents("grades.json", json_encode($students, JSON_PRETTY_PRINT));
        header("Location: view.php?success=1");
        exit;
    } else {
        $error = "All fields required. Grade must be 0–100.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<nav>
    <h2>Student Grade Management</h2>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="add.php">Add Student</a></li>
        <li><a href="view.php">View Students</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<div class="container">
    <h2>Add Student</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="post">
        <label>Full Name:</label>
        <input type="text" name="name" required>
        <label>Student ID:</label>
        <input type="text" name="student_id" required>
        <label>Subject:</label>
        <select name="subject" required>
            <option value="Math">Math</option>
            <option value="Science">Science</option>
            <option value="English">English</option>
            <option value="Computer">Computer</option>
        </select>
        <label>Grade (0 - 100):</label>
        <input type="number" name="grade" min="0" max="100" required>
        <button type="submit">Save</button>
    </form>
</div>
</body>
</html>
