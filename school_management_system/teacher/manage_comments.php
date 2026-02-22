<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

// detect student name column
$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$query = mysqli_query($conn, "SELECT c.*, s.`" . $student_name_col . "` AS student_name FROM comments c JOIN students s ON c.student_id=s.student_id ORDER BY c.comment_id DESC");
?>
<!DOCTYPE html>
<html>
<head><title>Manage Comments</title>
<script>
function confirmDel(id) {
    if (confirm('Delete this comment?')) window.location='delete_comment.php?id='+id;
}
</script>
</head>
<body>
<a href="dashboard.php">&larr; Back to Dashboard</a>
<h2>Manage Comments</h2>
<table border="1" cellpadding="5" cellspacing="0">
    <tr><th>Student</th><th>Comment</th><th>Actions</th></tr>
    <?php while($c = mysqli_fetch_assoc($query)): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['student_name'] ?? ($c['full_name'] ?? ($c['name'] ?? 'Student'))); ?></td>
            <td><?php echo $c['comment']; ?></td>
            <td>
                <a href="edit_comment.php?id=<?php echo $c['comment_id']; ?>">Edit</a> |
                <a href="#" onclick="confirmDel(<?php echo $c['comment_id']; ?>)">Delete</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>
<p><a href="add_comments.php">Back to adding</a></p>
</body>
</html>
