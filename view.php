<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}

$students = json_decode(file_get_contents("grades.json"), true);
if (!$students) $students = [];

$search = $_GET['search'] ?? "";
$filter = $_GET['subject'] ?? "";

$filtered = array_filter($students, function ($s) use ($search, $filter) {
    return (stripos($s['name'], $search) !== false) &&
           ($filter === "" || $s['subject'] === $filter);
});

$grades = array_column($filtered, 'grade');
$average = $grades ? array_sum($grades) / count($grades) : 0;
$highest = $grades ? max($grades) : 0;
$lowest = $grades ? min($grades) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Students</title>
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
    <h2>Student Records</h2>

    <form method="get" class="search-form">
        <input type="text" name="search" placeholder="Search by name..." value="<?= htmlspecialchars($search) ?>">
        <select name="subject">
            <option value="">All Subjects</option>
            <option value="Math" <?= $filter=="Math"?"selected":"" ?>>Math</option>
            <option value="Science" <?= $filter=="Science"?"selected":"" ?>>Science</option>
            <option value="English" <?= $filter=="English"?"selected":"" ?>>English</option>
            <option value="Computer" <?= $filter=="Computer"?"selected":"" ?>>Computer</option>
        </select>
        <button type="submit">Filter</button>
    </form>

    <div id="tableContainer">
        <table>
            <tr>
                <th>Name</th>
                <th>ID</th>
                <th>Subject</th>
                <th>Grade</th>
                <th>Status</th>
                <th>Chart</th>
            </tr>
            <?php foreach ($filtered as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><?= htmlspecialchars($s['id']) ?></td>
                    <td><?= htmlspecialchars($s['subject']) ?></td>
                    <td><?= $s['grade'] ?></td>
                    <td class="<?= $s['grade'] >= 50 ? 'pass' : 'fail' ?>">
                        <?= $s['grade'] >= 50 ? 'Pass' : 'Fail' ?>
                    </td>
                    <td>
                        <div class="bar" style="width:<?= $s['grade'] ?>%"><?= $s['grade'] ?>%</div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div class="summary">
        <p>Average Grade: <?= number_format($average,2) ?></p>
        <p>Highest Grade: <?= $highest ?></p>
        <p>Lowest Grade: <?= $lowest ?></p>
    </div>
</div>
</body>
</html>
