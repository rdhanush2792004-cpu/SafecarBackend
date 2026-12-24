<?php
header('Content-Type: application/json');
date_default_timezone_set('Asia/Kolkata');
require_once 'db_connect.php';

// PHPMailer Integration
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';

    if (empty($email)) {
        echo json_encode(['status' => 'error', 'message' => 'Email is required.']);
        exit;
    }
    
    file_put_contents('api_log.txt', "Forgot password request for: $email\n", FILE_APPEND);

    // Check if user exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Generate a 6-digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Update user with OTP and expiry
        $updateStmt = $conn->prepare("UPDATE users SET reset_token = ?, token_expiry = ? WHERE email = ?");
        $updateStmt->bind_param("sss", $otp, $expiry, $email);

        if ($updateStmt->execute()) {
            // SEND REAL EMAIL
            $mail = new PHPMailer(true);

            try {
                // Server settings
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'safecar.appd@gmail.com'; 
                $mail->Password   = 'qoty frft znup ijkz';    
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                // Recipients
                $mail->setFrom('no-reply@safecar.ai', 'SafeCar Support');
                $mail->addAddress($email);

                // Content
                $mail->isHTML(true);
                $mail->Subject = 'SafeCar Password Reset OTP';
                $mail->Body    = "
                    <div style='font-family: Arial, sans-serif; padding: 20px; border: 1px solid #ddd; border-radius: 10px;'>
                        <h2 style='color: #007bff;'>SafeCar AI Diagnostics</h2>
                        <p>Hello,</p>
                        <p>You requested a password reset. Use the following 6-digit OTP to proceed:</p>
                        <div style='font-size: 24px; font-weight: bold; color: #333; padding: 10px; background: #f4f4f4; border-radius: 5px; display: inline-block;'>
                            $otp
                        </div>
                        <p>This OTP is valid for 1 hour. If you did not request this, please ignore this email.</p>
                        <hr>
                        <p style='font-size: 12px; color: #777;'>Sent via SafeCar AI - Your Smart Vehicle Partner</p>
                    </div>
                ";

                $mail->send();
                
                echo json_encode([
                    'status' => 'success', 
                    'message' => 'OTP has been sent to your email.'
                ]);
            } catch (Exception $e) {
                echo json_encode([
                    'status' => 'error', 
                    'message' => 'OTP generated but email failed: ' . $mail->ErrorInfo
                ]);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to generate OTP.']);
        }
        $updateStmt->close();
    } else {
        echo json_encode(['status' => 'error', 'message' => 'No account found with that email.']);
    }

    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
}
?>
