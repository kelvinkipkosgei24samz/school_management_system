<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

if (!isset($_GET['id'])) {
    header('Location: manage_comments.php');
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM comments WHERE comment_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();
    $stmt->close();
} else {
    $res = null;
}
if (!$res) {
    echo "Not found";
    exit();
}

$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$students = mysqli_query($conn, "SELECT student_id, s.`" . $student_name_col . "` AS student_name FROM students s ORDER BY s.`" . $student_name_col . "`");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $comment = $_POST['comment'];
    $stmt = $conn->prepare("UPDATE comments SET student_id = ?, comment = ? WHERE comment_id = ?");
    if ($stmt) {
        $stmt->bind_param("isi", $student_id, $comment, $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: manage_comments.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Comment</title></head>
<body>
<h2>Edit Comment</h2>
<form method="POST">
    <label>Student:</label><br>
    <select name="student_id">
        <?php while($s = mysqli_fetch_assoc($students)) {
            $sel = $s['student_id']==$res['student_id']?'selected':'';
            echo "<option value='".$s['student_id']."' $sel>".htmlspecialchars($s['student_name'] ?? ($s['full_name'] ?? ($s['name'] ?? 'Student')))."</option>";
        } ?>
    </select><br>
    <label>Comment:</label><br>
    <textarea name="comment" required><?php echo $res['comment']; ?></textarea><br><br>
    <button type="submit">Update</button>
</form>
<p><a href="manage_comments.php">Cancel</a></p>
</body>
</html>
