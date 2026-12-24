<?php
require_once 'db_connect.php';
// Drop history table to ensure clean schema
if ($conn->query("DROP TABLE IF EXISTS history") === TRUE) {
    echo "History table dropped. ";
}
$conn->close();
?>
