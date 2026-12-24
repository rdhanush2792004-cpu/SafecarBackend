<?php
require_once 'db_connect.php';

// Get all users
$users = $conn->query("SELECT email FROM users");

if ($users) {
    while ($user = $users->fetch_assoc()) {
        $email = $user['email'];
        
        // Check if this user has history
        $check = $conn->query("SELECT id FROM history WHERE user_email = '$email'");
        if ($check->num_rows == 0) {
            echo "Seeding history for $email...\n";
            $sql = "INSERT INTO history (user_email, car_name, scan_date, interior_score, exterior_score, paperwork_score, status, description) VALUES 
            ('$email', 'Demo Car', 'Today', 50, 50, 50, 'Pending', 'Welcome to SafeCar! This is a sample history entry.')";
            $conn->query($sql);
        } else {
             echo "History exists for $email\n";
        }
    }
}
echo "Done seeding.";
?>
