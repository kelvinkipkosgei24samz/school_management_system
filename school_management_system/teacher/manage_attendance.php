<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

// delete if requested
if (isset($_GET['action']) && $_GET['action']=='delete' && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if (confirm('Delete this attendance record?')) {
        mysqli_query($conn, "DELETE FROM attendance WHERE attendance_id=$id");
    }
    header('Location: manage_attendance.php');
    exit();
}

// fetch attendance records (alias student name)
$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$query = mysqli_query($conn, "SELECT a.*, s.`" . $student_name_col . "` AS student_name FROM attendance a JOIN students s ON a.student_id=s.student_id ORDER BY a.date DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Attendance</title>
<script>
function confirmDel(id) {
    if (confirm('Delete this attendance record?')) {
        window.location='manage_attendance.php?action=delete&id='+id;
    }
}
</script>
</head>
<body>
<a href="dashboard.php">&larr; Back to Dashboard</a>
<h2>Manage Attendance Records</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>Date</th><th>Student</th><th>Status</th><th>Actions</th></tr>
    <?php while($r = mysqli_fetch_assoc($query)) {
        echo "<tr>";
        echo "<td>{$r['date']}</td>";
        echo "<td>" . htmlspecialchars($r['student_name'] ?? ($r['full_name'] ?? ($r['name'] ?? 'N/A'))) . "</td>";
        echo "<td>{$r['status']}</td>";
        echo "<td><a href='edit_attendance.php?id=" . $r['attendance_id'] . "'>Edit</a> | <a href='#' onclick='confirmDel(" . $r['attendance_id'] . ")'>Delete</a></td>";
        echo "</tr>";
    } ?>
</table>
<p><a href="attendance.php">Back to marking</a></p>
</body>
</html>