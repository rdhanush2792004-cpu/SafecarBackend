<?php
require_once 'db_connect.php';

$result = $conn->query("SELECT * FROM history");
if ($result) {
    echo "Count: " . $result->num_rows . "\n";
    while ($row = $result->fetch_assoc()) {
        echo "Row: " . $row['user_email'] . " - " . $row['car_name'] . "\n";
    }
} else {
    echo "Error: " . $conn->error;
}
?>
