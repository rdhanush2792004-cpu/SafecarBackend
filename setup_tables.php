<?php
require_once 'db_connect.php';

// Create history table with score columns
$sql = "CREATE TABLE IF NOT EXISTS history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_email VARCHAR(255) NOT NULL,
    car_name VARCHAR(100),
    scan_date VARCHAR(50),
    interior_score INT DEFAULT 0,
    exterior_score INT DEFAULT 0,
    paperwork_score INT DEFAULT 0,
    status VARCHAR(50),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table history created/exists. ";
    
    // Check if empty, add dummy data
    $check = $conn->query("SELECT count(*) as count FROM history");
    $row = $check->fetch_assoc();
    if ($row['count'] == 0) {
        $dummy1 = "INSERT INTO history (user_email, car_name, scan_date, interior_score, exterior_score, paperwork_score, status, description) VALUES 
        ('user@safecar.ai', 'Mahindra Thar', '12 Jan 2026', 85, 90, 100, 'Excellent', 'Vehicle is in pristine condition.'),
        ('user@safecar.ai', 'Tata Nexon', '10 Jan 2026', 70, 60, 80, 'Good', 'Minor scratch on bumper, otherwise fine.'),
        ('user@safecar.ai', 'Hyundai Creta', '05 Jan 2026', 40, 50, 20, 'Attention', 'Missing service records, engine noise detected.')";
        
        if($conn->query($dummy1)) echo "Dummy data inserted.";
        else echo "Error inserting dummy: " . $conn->error;
    }
} else {
    echo "Error creating table: " . $conn->error;
}
$conn->close();
?>
