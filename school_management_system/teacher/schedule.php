<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$teacher_id = $_SESSION['teacher_id'];

// Fetch teacher's schedule
$schedule = mysqli_query($conn, "SELECT * FROM teacher_schedule WHERE teacher_id = $teacher_id ORDER BY day_order, start_time");
?>
<!DOCTYPE html>
<html>
<head>
<title>Class Schedule</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .schedule-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .schedule-table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .schedule-table th {
        padding: 15px;
        text-align: left;
        font-weight: bold;
    }
    .schedule-table td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
    }
    .schedule-table tbody tr:hover {
        background-color: #f5f5f5;
    }
    .schedule-table tbody tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    .day-badge {
        background-color: #667eea;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: bold;
    }
    .time-badge {
        background-color: #ffb347;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-weight: bold;
        text-align: center;
    }
    .class-badge {
        background-color: #43cea2;
        color: white;
        padding: 8px 12px;
        border-radius: 5px;
        font-weight: bold;
    }
    .no-schedule {
        text-align: center;
        color: #999;
        padding: 50px 0;
        font-size: 18px;
        font-style: italic;
    }
    .info-box {
        background-color: #e8f4f8;
        padding: 15px;
        border-left: 5px solid #667eea;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .info-box h3 {
        margin: 0 0 10px 0;
        color: #333;
    }
    .info-box p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }
</style>
</head>
<body>
<div class="container">
    <h1>📅 Class Schedule</h1>
    
    <div class="info-box">
        <h3>Your Teaching Schedule</h3>
        <p>View your complete weekly class schedule below. All times are displayed in 24-hour format.</p>
    </div>
    
    <?php 
    if ($schedule && mysqli_num_rows($schedule) > 0) {
    ?>
    <table class="schedule-table">
        <thead>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Class</th>
                <th>Subject</th>
                <th>Room</th>
                <th>Duration</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            while ($row = mysqli_fetch_assoc($schedule)) {
                echo "<tr>";
                echo "<td><span class='day-badge'>" . htmlspecialchars($days[$row['day_order']] ?? 'N/A') . "</span></td>";
                echo "<td><span class='time-badge'>" . htmlspecialchars($row['start_time']) . "</span></td>";
                echo "<td><span class='class-badge'>" . htmlspecialchars($row['class']) . "</span></td>";
                echo "<td>" . htmlspecialchars($row['subject']) . "</td>";
                echo "<td>" . htmlspecialchars($row['room_no'] ?? 'N/A') . "</td>";
                echo "<td>" . intval($row['duration_minutes']) . " min</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <?php 
    } else {
        echo "<div class='no-schedule'>No schedule found. Please contact the administrator.</div>";
    }
    ?>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
