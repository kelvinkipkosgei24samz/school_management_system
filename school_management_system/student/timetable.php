<?php
include "../header.php";
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$student_id = intval($_SESSION['student_id']);

// Get student's class
$student_query = mysqli_query($conn, "SELECT class FROM students WHERE student_id = " . $student_id);
$student = mysqli_fetch_assoc($student_query);
$class = isset($student['class']) ? $student['class'] : '';

// Detect teacher name column
$teacher_name_col = 'teacher_id';
$cols_res = mysqli_query($conn, "SHOW COLUMNS FROM teachers");
if ($cols_res) {
    while ($col = mysqli_fetch_assoc($cols_res)) {
        if ($col['Field'] === 'full_name') {
            $teacher_name_col = 'full_name';
            break;
        }
        if ($col['Field'] === 'name') {
            $teacher_name_col = 'name';
            break;
        }
    }
}

// Determine teacher_schedule's class-like column
$schedule_class_col = null;
$cols_sched = mysqli_query($conn, "SHOW COLUMNS FROM teacher_schedule");
if ($cols_sched) {
    while ($c = mysqli_fetch_assoc($cols_sched)) {
        if (in_array($c['Field'], ['class', 'class_id', 'class_name', 'grade', 'level'])) {
            $schedule_class_col = $c['Field'];
            break;
        }
    }
}

$escaped_class = mysqli_real_escape_string($conn, $class);
if ($schedule_class_col) {
    $schedule_sql = "SELECT ts.*, t." . $teacher_name_col . " AS teacher_name FROM teacher_schedule ts JOIN teachers t ON ts.teacher_id = t.teacher_id WHERE ts.`" . $schedule_class_col . "` = '" . $escaped_class . "' ORDER BY ts.day_order, ts.start_time";
} else {
    $schedule_sql = "SELECT ts.*, t." . $teacher_name_col . " AS teacher_name FROM teacher_schedule ts JOIN teachers t ON ts.teacher_id = t.teacher_id ORDER BY ts.day_order, ts.start_time";
}
$schedule = mysqli_query($conn, $schedule_sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Class Timetable</title>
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
    .timetable {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    .timetable thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }
    .timetable th {
        padding: 15px;
        text-align: left;
        font-weight: bold;
    }
    .timetable td {
        padding: 12px 15px;
        border-bottom: 1px solid #e0e0e0;
    }
    .timetable tbody tr:hover {
        background-color: #f5f5f5;
    }
    .timetable tbody tr:nth-child(even) {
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
    .subject-badge {
        background-color: #43cea2;
        color: white;
        padding: 6px 12px;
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
</style>
</head>
<body>
<div class="container">
    <h1>📅 Class Timetable</h1>
    
    <div class="info-box">
        <h3>Your Weekly Schedule</h3>
        <p>Here's your complete class timetable. All times are displayed in 24-hour format.</p>
    </div>
    
    <?php 
    if ($schedule && mysqli_num_rows($schedule) > 0) {
    ?>
    <table class="timetable">
        <thead>
            <tr>
                <th>Day</th>
                <th>Time</th>
                <th>Subject</th>
                <th>Teacher</th>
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
                echo "<td><span class='subject-badge'>" . htmlspecialchars($row['subject']) . "</span></td>";
                echo "<td>" . htmlspecialchars($row['teacher_name'] ?? ($row['full_name'] ?? 'N/A')) . "</td>";
                echo "<td>" . htmlspecialchars($row['room_no'] ?? 'N/A') . "</td>";
                echo "<td>" . intval($row['duration_minutes']) . " min</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    <?php 
    } else {
        echo "<div class='no-schedule'>No timetable available</div>";
    }
    ?>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
