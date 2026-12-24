<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "safecar_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode(["status" => "error", "message" => "Connection failed: " . $conn->connect_error]));
}

