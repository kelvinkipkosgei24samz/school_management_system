<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include "../db.php";

if (!isset($_GET['id'])) {
    header('Location: manage_results.php');
    exit();
}
$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM results WHERE result_id = ?");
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
$subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = intval($_POST['student_id']);
    $subject_id = intval($_POST['subject_id']);
    $score = intval($_POST['score']);
    $stmt = $conn->prepare("UPDATE results SET student_id = ?, subject_id = ?, score = ? WHERE result_id = ?");
    if ($stmt) {
        $stmt->bind_param("iiii", $student_id, $subject_id, $score, $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: manage_results.php');
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Edit Result</title></head>
<body>
<h2>Edit Result</h2>
<form method="POST">
    <label>Student:</label><br>
    <select name="student_id">
        <?php while($s = mysqli_fetch_assoc($students)) {
            $sel = $s['student_id']==$res['student_id']?'selected':'';
            echo "<option value='".$s['student_id']."' $sel>".htmlspecialchars($s['student_name'] ?? ($s['full_name'] ?? ($s['name'] ?? 'Student')))."</option>";
        } ?>
    </select><br>
    <label>Subject:</label><br>
    <select name="subject_id">
        <?php while($s = mysqli_fetch_assoc($subjects)) {
            $sel = $s['subject_id']==$res['subject_id']?'selected':'';
            echo "<option value='".$s['subject_id']."' $sel>".$s['subject_name']."</option>";
        } ?>
    </select><br>
    <label>Score:</label><br>
    <input type="number" name="score" value="<?php echo $res['score']; ?>"><br><br>
    <button type="submit">Update</button>
</form>
<p><a href="manage_results.php">Cancel</a></p>
</body>
</html>
