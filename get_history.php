<?php
header('Content-Type: application/json');
require_once 'db_connect.php';

$email = $_GET['email'] ?? '';

file_put_contents("api_log.txt", "GET history request for: " . $email . "\n", FILE_APPEND);

if (empty($email)) {
    echo json_encode(['status' => 'error', 'message' => 'Email required']);
    exit;
}

$sql = "SELECT * FROM history WHERE user_email = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$history = [];
while ($row = $result->fetch_assoc()) {
    $history[] = $row;
}

echo json_encode(['status' => 'success', 'data' => $history]);
$stmt->close();
$conn->close();
