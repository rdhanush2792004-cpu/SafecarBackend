<?php
require_once 'db_connect.php';

$sql = "TRUNCATE TABLE history";

if ($conn->query($sql) === TRUE) {
    echo "History table completely wiped.";
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
