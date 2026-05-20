<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "login_system";

//  MySQLi connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Start session
session_start();
?>