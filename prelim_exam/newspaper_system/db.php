<?php
$host = "localhost";
$user = "root";     
$pass = "";     
$db   = "newspaper_system";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
