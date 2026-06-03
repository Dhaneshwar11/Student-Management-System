<?php
session_start();
require 'includes/db.php';

$id = (int)($_GET['id'] ?? 0);
$s  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM students WHERE id=$id"));

if ($s && mysqli_query($conn, "DELETE FROM students WHERE id=$id")) {
    $_SESSION['flash'] = ['t'=>'danger','x'=>'&#128465; ' . htmlspecialchars($s['name']) . ' has been deleted.'];
}
header('Location: students.php');
exit;
