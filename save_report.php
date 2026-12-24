<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

// Enable error reporting for debugging
// Disable error display to avoid breaking JSON
error_reporting(E_ALL);
ini_set('display_errors', 0);

$email = $_POST['email'] ?? '';
$car_name = $_POST['car_name'] ?? '';
$interior = isset($_POST['interior']) ? (int)$_POST['interior'] : 0;
$exterior = isset($_POST['exterior']) ? (int)$_POST['exterior'] : 0;
$paperwork = isset($_POST['paperwork']) ? (int)$_POST['paperwork'] : 0;
$status = $_POST['status'] ?? 'Pending';
$description = $_POST['description'] ?? 'No description';
$date = date("d M Y");

// Log the attempt
file_put_contents("api_log.txt", "Saving report for $email - $car_name - Int: $interior (Type: " . gettype($interior) . ")\n", FILE_APPEND);

if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO history (user_email, car_name, scan_date, interior_score, exterior_score, paperwork_score, status, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    echo json_encode(['status' => 'error', 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("sssiisss", $email, $car_name, $date, $interior, $exterior, $paperwork, $status, $description);

if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Report saved successfully']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Execute failed: ' . $stmt->error]);
}

$stmt->close();
$conn->close();
