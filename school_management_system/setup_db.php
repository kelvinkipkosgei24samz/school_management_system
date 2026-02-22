<?php
include 'db.php';

if (!$conn) {
    die("Database connection failed");
}

// Create messages table
$sql_messages = "CREATE TABLE IF NOT EXISTS messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    sender_type VARCHAR(20) NOT NULL,
    recipient_id INT NOT NULL,
    recipient_type VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0,
    date_sent DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Create notifications table
$sql_notifications = "CREATE TABLE IF NOT EXISTS notifications (
    notification_id INT AUTO_INCREMENT PRIMARY KEY,
    recipient_id INT NOT NULL,
    recipient_type VARCHAR(20) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read TINYINT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Create resources table
$sql_resources = "CREATE TABLE IF NOT EXISTS resources (
    resource_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    description TEXT,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    upload_date DATETIME DEFAULT CURRENT_TIMESTAMP
)";

// Create teacher_schedule table
$sql_schedule = "CREATE TABLE IF NOT EXISTS teacher_schedule (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    class VARCHAR(50) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    day_order INT NOT NULL,
    start_time TIME NOT NULL,
    duration_minutes INT DEFAULT 60,
    room_no VARCHAR(50)
)";

$tables = [
    'messages' => $sql_messages,
    'notifications' => $sql_notifications,
    'resources' => $sql_resources,
    'teacher_schedule' => $sql_schedule
];

$results = [];
foreach ($tables as $table_name => $sql) {
    if (mysqli_query($conn, $sql)) {
        $results[$table_name] = "✓ Created successfully";
    } else {
        $results[$table_name] = "✗ Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head><title>Database Setup</title><style>
body { font-family: Arial; background: #f5f5f5; padding: 20px; }
.container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; }
h1 { color: #333; }
.success { color: green; padding: 10px; margin: 10px 0; background: #d4edda; border-radius: 5px; }
.error { color: red; padding: 10px; margin: 10px 0; background: #f8d7da; border-radius: 5px; }
</style></head>
<body>
<div class="container">
    <h1>📊 Database Setup</h1>
    <p>Setting up required database tables...</p>
    <?php foreach ($results as $table => $message) { 
        $class = strpos($message, "✓") === 0 ? 'success' : 'error';
        echo "<div class='$class'><strong>$table:</strong> $message</div>";
    } ?>
    <p style="margin-top: 20px;"><a href="index.php" style="color: #667eea; text-decoration: none;">← Back to Login</a></p>
</div>
</body>
</html>
