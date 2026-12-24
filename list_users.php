<?php
require_once 'db_connect.php';
$result = $conn->query("SELECT * FROM users");
while ($row = $result->fetch_assoc()) {
    echo "User: " . $row['email'] . "\n";
}
?>
