<?php
// db.php
$host = 'localhost';
$db   = 'library_db';
$user = 'root';
$pass = ''; // default XAMPP MySQL password is empty

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_error) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

// helper to escape HTML output safely (defined once only)
if (!function_exists("esc")) {
    function esc($str) {
        return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
    }
}
?>
