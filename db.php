<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "fitness_tracker";
$port = 3307; // Your MySQL Port

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}
?>
