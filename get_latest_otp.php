<?php
require_once 'db_connect.php';
$res = $conn->query("SELECT email, reset_token FROM users WHERE reset_token IS NOT NULL ORDER BY token_expiry DESC LIMIT 1");
if($row = $res->fetch_assoc()) {
    echo "Email: " . $row['email'] . " | OTP: " . $row['reset_token'];
} else {
    echo "No OTP found in database.";
}
?>
