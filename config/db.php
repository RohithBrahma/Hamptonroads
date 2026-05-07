<?php
$host = "localhost";
$username = "staidlog_demo_hamptonroads";
$password = "hamptonroads@123";
$dbname = "staidlog_demo_hamptonroads";

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>