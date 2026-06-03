<?php
$current = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="brand">
        <span>🎓</span> SMS
    </a>
    <div class="nav-links">
        <a href="index.php"      class="<?= $current==='index'   ?'active':'' ?>">🏠 Dashboard</a>
        <a href="students.php"   class="<?= $current==='students' ?'active':'' ?>">👥 Students</a>
        <a href="add.php"        class="<?= $current==='add'      ?'active':'' ?>">➕ Add New</a>
    </div>
</nav>
