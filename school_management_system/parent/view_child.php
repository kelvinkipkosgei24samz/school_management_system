<?php
session_start();
if (!isset($_SESSION['parent'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$parent_id = $_SESSION['parent_id'];
$student_id = isset($_GET['student_id']) ? intval($_GET['student_id']) : 0;

// Verify this student belongs to this parent
$student = null;
if ($conn && $student_id > 0) {
    $student_name_col = get_name_column($conn, 'students') ?: 'full_name';
    $student_query = mysqli_query($conn, "SELECT s.*, s.`" . $student_name_col . "` AS student_name FROM students s WHERE student_id=$student_id AND parent_id=$parent_id");
    $student = mysqli_fetch_assoc($student_query);
    
    if (!$student) {
        echo "<p style='color:red;'>Student not found or access denied.</p>";
        exit();
    }
}

// Get attendance
$attendance = null;
if ($conn && $student) {
    $attendance = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id=$student_id ORDER BY date DESC");
}

// Get results
$results = null;
if ($conn && $student) {
    $results = mysqli_query($conn, "SELECT r.*, s.subject_name FROM results r 
                                   JOIN subjects s ON r.subject_id = s.subject_id 
                                   WHERE r.student_id=$student_id 
                                   ORDER BY r.result_id DESC");
}

// Get comments
$comments = null;
if ($conn && $student) {
    $comments = mysqli_query($conn, "SELECT * FROM comments WHERE student_id=$student_id ORDER BY comment_id DESC");
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $student ? htmlspecialchars($student['student_name'] ?? ($student['full_name'] ?? ($student['name'] ?? 'Student'))) : 'Student'; ?> - Details</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        padding: 20px;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1, h2 { color: #333; }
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
    .student-header {
        background: #e8f4f8;
        padding: 15px;
        border-radius: 5px;
        margin: 20px 0;
    }
    .section {
        margin: 30px 0;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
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
    .present { color: green; font-weight: bold; }
    .absent { color: red; font-weight: bold; }
    .comment-box {
        background: #f9f9f9;
        border-left: 4px solid #667eea;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
    }
    .summary {
        background: #e8f4f8;
        padding: 15px;
        margin: 15px 0;
        border-radius: 5px;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <?php if ($student) { ?>
    
    <h1><?php echo htmlspecialchars($student['student_name'] ?? ($student['full_name'] ?? ($student['name'] ?? 'Student'))); ?>'s Information</h1>
    
    <div class="student-header">
        <strong>Admission No:</strong> <?php echo htmlspecialchars($student['adm_no']); ?> | 
        <strong>Class:</strong> <?php echo htmlspecialchars($student['class']); ?> | 
        <strong>Stream:</strong> <?php echo htmlspecialchars($student['stream']); ?>
    </div>

    <!-- Attendance Section -->
    <div class="section">
        <h2>Attendance</h2>
        
        <?php
        if ($attendance) {
            $present = 0;
            $absent = 0;
            $total = 0;
            
            $temp_att = mysqli_query($conn, "SELECT * FROM attendance WHERE student_id=$student_id");
            while ($row = mysqli_fetch_assoc($temp_att)) {
                $total++;
                if ($row['status'] == 'Present') $present++;
                else $absent++;
            }
            
            if ($total > 0) {
                $percentage = round(($present / $total) * 100, 2);
            } else {
                $percentage = 0;
            }
            
            echo "<div class='summary'>";
            echo "<strong>Total Days:</strong> $total | ";
            echo "<strong class=present>Present:</strong> $present | ";
            echo "<strong class=absent>Absent:</strong> $absent | ";
            echo "<strong>Attendance %:</strong> $percentage%";
            echo "</div>";
        }
        ?>

        <table>
            <tr><th>Date</th><th>Status</th></tr>
            <?php 
            if ($attendance) {
                mysqli_data_seek($attendance, 0);
                while ($row = mysqli_fetch_assoc($attendance)) {
                    $status_class = $row['status'] == 'Present' ? 'present' : 'absent';
                    echo "<tr><td>" . htmlspecialchars($row['date']) . "</td>";
                    echo "<td class='$status_class'>" . htmlspecialchars($row['status']) . "</td></tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No attendance records</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Results Section -->
    <div class="section">
        <h2>Test Results</h2>
        
        <?php
        if ($results) {
            $total_score = 0;
            $count = 0;
            
            $temp_res = mysqli_query($conn, "SELECT score FROM results WHERE student_id=$student_id");
            while ($row = mysqli_fetch_assoc($temp_res)) {
                $total_score += $row['score'];
                $count++;
            }
            
            if ($count > 0) {
                $average = round($total_score / $count, 2);
            } else {
                $average = 0;
            }
            
            echo "<div class='summary'>";
            echo "<strong>Total Tests:</strong> $count | ";
            echo "<strong>Average Score:</strong> $average/100 | ";
            echo "<strong>Total Points:</strong> $total_score";
            echo "</div>";
        }
        ?>

        <table>
            <tr><th>Subject</th><th>Score</th></tr>
            <?php 
            if ($results) {
                mysqli_data_seek($results, 0);
                while ($row = mysqli_fetch_assoc($results)) {
                    echo "<tr><td>" . htmlspecialchars($row['subject_name']) . "</td>";
                    echo "<td>" . $row['score'] . "/100</td></tr>";
                }
            } else {
                echo "<tr><td colspan='2'>No results yet</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Comments Section -->
    <div class="section">
        <h2>Teacher Comments & Feedback</h2>
        
        <?php 
        if ($comments) {
            while ($comment = mysqli_fetch_assoc($comments)) {
                echo "<div class='comment-box'>";
                echo "<p>\"" . htmlspecialchars($comment['comment']) . "\"</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No comments yet</p>";
        }
        ?>
    </div>

    <?php 
    } else {
        echo "<p style='color:red;'>Student information not found.</p>";
    }
    ?>

</div>

</body>
</html>
