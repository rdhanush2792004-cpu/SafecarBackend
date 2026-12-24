<?php
require_once 'db_connect.php';

$sql = "DELETE FROM history WHERE car_name = 'Demo Car'";

if ($conn->query($sql) === TRUE) {
    echo "Removed dummy data.";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
