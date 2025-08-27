<?php
$servername = "localhost";
$username = "root";
$password = ""; // Update with your MySQL password if set
$dbname = "tapms4";
$port = 3307; // Specify the custom port

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>