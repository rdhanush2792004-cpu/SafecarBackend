<?php
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["message" => "use POST request"]);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errCode = $_FILES['image']['error'] ?? -1;
    echo json_encode(["error" => "no valid image received (code $errCode)"]);
    exit;
}

$uploadDir = __DIR__ . "/uploads/";
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$uniqueId = uniqid();
$inputName = "input_" . $uniqueId . ".jpg";
$outputName = "result_" . $uniqueId . ".jpg";
$inputFile = $uploadDir . $inputName;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $inputFile)) {
    echo json_encode(["error" => "upload failed"]);
    exit;
}

file_put_contents(__DIR__ . "/api_log.txt", "Image uploaded: $inputFile\n", FILE_APPEND);

// Prefer the explicit Python 3.10 path so Apache finds it even without a PATH reload
$pythonCandidates = [
    "C:\\Users\\DHANUSH R\\AppData\\Local\\Programs\\Python\\Python310\\python.exe",
    "C:\\Python310\\python.exe",
    "python"
];

$pythonExe = "python";
foreach ($pythonCandidates as $candidate) {
    if ($candidate === "python" || file_exists($candidate)) {
        $pythonExe = $candidate;
        break;
    }
}

$scriptPath = __DIR__ . "/AI/scripts/detect.py";
$command = escapeshellarg($pythonExe) . " " . escapeshellarg($scriptPath) . " " . escapeshellarg($inputFile) . " " . escapeshellarg($outputName) . " 2>&1";

$rawOutput = shell_exec($command);
$rawOutput = $rawOutput !== null ? trim($rawOutput) : '';

if ($rawOutput === '') {
    file_put_contents(__DIR__ . "/api_log.txt", "Detection failed (empty output) using: $pythonExe\n", FILE_APPEND);
    echo json_encode(["error" => "detection failed - no output from python script"]);
    exit;
}

// Parse the last valid JSON line so warnings/progress lines don't break JSON decoding
$decoded = null;
$lines = preg_split("/\r\n|\n|\r/", $rawOutput);
for ($i = count($lines) - 1; $i >= 0; $i--) {
    $line = trim($lines[$i]);
    if ($line === '' || $line[0] !== '{') {
        continue;
    }
    $tryDecode = json_decode($line, true);
    if (is_array($tryDecode)) {
        $decoded = $tryDecode;
        break;
    }
}

if ($decoded !== null) {
    $decoded["input_image"] = $inputName;
    if (isset($decoded["error"])) {
        file_put_contents(__DIR__ . "/api_log.txt", "Python error: " . $decoded["error"] . "\n", FILE_APPEND);
    } else {
        file_put_contents(__DIR__ . "/api_log.txt", "Detection OK: " . $outputName . " (" . ($decoded["damage_percent"] ?? 0) . "%)\n", FILE_APPEND);
    }
    echo json_encode($decoded);
} else {
    file_put_contents(__DIR__ . "/api_log.txt", "Bad python output ($pythonExe): " . $rawOutput . "\n", FILE_APPEND);
    echo json_encode(["error" => "detection returned invalid response", "raw" => substr($rawOutput, 0, 500)]);
}
