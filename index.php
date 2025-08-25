<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grade Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <h2>Student Grade Management</h2>
        <ul>
            <li><a href="index.php">Home</a></li>
            <?php if(isset($_SESSION['loggedin'])): ?>
                <li><a href="add.php">Add Student</a></li>
                <li><a href="view.php">View Students</a></li>
                <li><a href="logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="login.php">Login</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="container">
        <h1>Welcome to Student Grade Management System</h1>
        <p>This system allows teachers to manage student grades easily.</p>
    </div>
</body>
</html>
