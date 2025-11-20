<?php
$DB_HOST = '127.0.0.1';
$DB_USER = 'root';
$DB_PASS = ''; 
$DB_NAME = 'restaurant_db';
$DB_PORT = 3307; // IMPORTANT: your port

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
