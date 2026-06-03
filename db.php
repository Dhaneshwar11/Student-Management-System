<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("<div style='color:red;padding:20px;font-family:sans-serif'>
        <b>Database Error:</b> " . mysqli_connect_error() . "<br><br>
        Please run <b>setup.sql</b> first in phpMyAdmin.
    </div>");
}
mysqli_set_charset($conn, "utf8");
?>
