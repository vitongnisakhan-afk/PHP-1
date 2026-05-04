<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "pp25"; // ឈ្មោះ Database របស់អ្នក

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>