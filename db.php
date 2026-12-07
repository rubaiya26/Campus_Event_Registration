<?php
// db.php - connects PHP to the MySQL database
// Every other page includes this file

$host = "127.0.0.1";
$username = "root";
$password = "1234";      // <-- CHANGE THIS to your own MySQL root password
$database = "campus_events";
$port = 3306;

$conn = new mysqli($host, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
