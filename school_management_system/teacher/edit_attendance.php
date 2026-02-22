<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

if (!isset($_GET['id'])) {
    header('Location: manage_attendance.php');
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM attendance WHERE attendance_id = ?");
if ($stmt) {
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $rec = $result->fetch_assoc();
    $stmt->close();
} else {
    $rec = null;
}
if (!$rec) {
    echo "Record not found.";
    exit();
}

$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
$students = mysqli_query($conn, "SELECT student_id, s.`" . $student_name_col . "` AS student_name FROM students s ORDER BY s.`" . $student_name_col . "`");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $date = $_POST['date'];
    $status = $_POST['status'];
    $stmt = $conn->prepare("UPDATE attendance SET student_id = ?, date = ?, status = ? WHERE attendance_id = ?");
    if ($stmt) {
        $stmt->bind_param("issi", $student_id, $date, $status, $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: manage_attendance.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Attendance</title></head>
<body>
<h2>Edit Attendance</h2>
<form method="POST">
    <label>Student:</label><br>
    <select name="student_id">
        <?php while($s = mysqli_fetch_assoc($students)) {
            $sel = $s['student_id'] == $rec['student_id'] ? 'selected' : '';
            echo "<option value='" . $s['student_id'] . "' $sel>" . htmlspecialchars($s['student_name'] ?? ($s['full_name'] ?? ($s['name'] ?? 'Student'))) . "</option>";
        } ?>
    </select><br>
    <label>Date:</label><br>
    <input type="date" name="date" value="<?php echo $rec['date']; ?>"><br>
    <label>Status:</label><br>
    <select name="status">
        <option value="present" <?php echo $rec['status']=='present'?'selected':''; ?>>Present</option>
        <option value="absent" <?php echo $rec['status']=='absent'?'selected':''; ?>>Absent</option>
    </select><br><br>
    <button type="submit">Update</button>
</form>
<p><a href="manage_attendance.php">Cancel</a></p>
</body>
</html>