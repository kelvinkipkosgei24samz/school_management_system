<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

// detect student name column
$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$query = mysqli_query($conn, "SELECT r.*, s.`" . $student_name_col . "` AS student_name, sub.subject_name FROM results r
    JOIN students s ON r.student_id=s.student_id
    JOIN subjects sub ON r.subject_id=sub.subject_id
    ORDER BY r.result_id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Results</title>
<script>
function confirmDel(id) {
    if (confirm('Delete this result?')) window.location='delete_result.php?id='+id;
}
</script>
</head>
<body>
<a href="dashboard.php">&larr; Back to Dashboard</a>
<h2>Manage Results</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>Student</th><th>Subject</th><th>Score</th><th>Actions</th></tr>
    <?php while($r = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?php echo htmlspecialchars($r['student_name'] ?? ($r['full_name'] ?? ($r['name'] ?? 'Student'))); ?></td>
            <td><?php echo $r['subject_name']; ?></td>
            <td><?php echo $r['score']; ?></td>
            <td>
                <a href="edit_result.php?id=<?php echo $r['result_id']; ?>">Edit</a> |
                <a href="#" onclick="confirmDel(<?php echo $r['result_id']; ?>)">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<p><a href="record_results.php">Back to recording</a></p>
</body>
</html>
