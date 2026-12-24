<?php
require_once 'db_connect.php';
$res = $conn->query("SELECT email, reset_token, token_expiry, NOW() as current_db_time FROM users WHERE reset_token IS NOT NULL ORDER BY token_expiry DESC LIMIT 1");
if($row = $res->fetch_assoc()) {
    print_r($row);
} else {
    echo "No OTP found.";
}
?>
