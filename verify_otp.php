<?php
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');
require_once 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $otp = $_POST['otp'] ?? '';

    if (empty($email) || empty($otp)) {
        echo json_encode(['status' => 'error', 'message' => 'Email and OTP are required.']);
        exit;
    }
    
    file_put_contents('api_log.txt', "Verify OTP request for: $email\n", FILE_APPEND);

    // Verify OTP and expiry
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND reset_token = ? AND token_expiry > NOW()");
    $stmt->bind_param("ss", $email, $otp);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo json_encode(['status' => 'success', 'message' => 'OTP verified.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid or expired OTP.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
