<?php
require_once 'db_connect.php';

// Check if columns already exist
$check_token = $conn->query("SHOW COLUMNS FROM users LIKE 'reset_token'");
if ($check_token->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN reset_token VARCHAR(100) DEFAULT NULL");
}

$check_expiry = $conn->query("SHOW COLUMNS FROM users LIKE 'token_expiry'");
if ($check_expiry->num_rows == 0) {
    $conn->query("ALTER TABLE users ADD COLUMN token_expiry DATETIME DEFAULT NULL");
}

echo json_encode(['status' => 'success', 'message' => 'Users table updated successfully.']);
$conn->close();
?>
