<?php

$host = 'localhost';
$db   = 'attendance_system';
$user = 'root';
$pass = ''; 
$charset = 'utf8mb4';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Connection failed: " . $conn->connect_error);
}
$conn->set_charset($charset);
?>
