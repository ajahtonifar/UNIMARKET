<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "uni_market";

// Database connection

$conn = new mysqli($host, $username, $password, $database);

// Check connection

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// set character encoding

$conn->set_charset("utf8mb4");
?>