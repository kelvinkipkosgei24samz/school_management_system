<?php
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];

// Fetch attendance records
$attendance = null;
if ($conn) {
    $attendance = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id=$student_id ORDER BY date DESC");
    if (!$attendance) {
        echo "<p style='color:red;'>Error fetching attendance: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Attendance</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        padding: 20px;
    }
    .container {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 { color: #333; }
    .btn-back {
        display: inline-block;
        background-color: #6c757d;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .btn-back:hover {
        background-color: #5a6268;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    table, th, td {
        border: 1px solid #ddd;
        padding: 12px;
    }
    th {
        background-color: #667eea;
        color: white;
    }
    tr:hover {
        background-color: #f9f9f9;
    }
    .present {
        color: green;
        font-weight: bold;
    }
    .absent {
        color: red;
        font-weight: bold;
    }
    .summary {
        background: #e8f4f8;
        padding: 15px;
        margin: 20px 0;
        border-radius: 5px;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <h2>Your Attendance Record</h2>

    <?php
    if ($attendance) {
        $present = 0;
        $absent = 0;
        $total = 0;
        
        // Count attendance
        $temp_attendance = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id=$student_id");
        while ($row = mysqli_fetch_assoc($temp_attendance)) {
            $total++;
            if ($row['status'] == 'Present') {
                $present++;
            } else {
                $absent++;
            }
        }
        
        if ($total > 0) {
            $percentage = round(($present / $total) * 100, 2);
        } else {
            $percentage = 0;
        }
        
        echo "<div class='summary'>";
        echo "<strong>Total Days:</strong> $total | ";
        echo "<strong class='present'>Present:</strong> $present | ";
        echo "<strong class='absent'>Absent:</strong> $absent | ";
        echo "<strong>Attendance %:</strong> $percentage%";
        echo "</div>";
    }
    ?>

    <table>
        <tr>
            <th>Date</th>
            <th>Status</th>
        </tr>

        <?php 
        if ($attendance) {
            mysqli_data_seek($attendance, 0); // Reset pointer
            while ($row = mysqli_fetch_assoc($attendance)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['date']) . "</td>";
                $status_class = $row['status'] == 'Present' ? 'present' : 'absent';
                echo "<td class='$status_class'>" . htmlspecialchars($row['status']) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No attendance records found</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
