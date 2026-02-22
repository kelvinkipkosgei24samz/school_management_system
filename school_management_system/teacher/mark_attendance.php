<?php
include "../header.php";

// access control
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

ini_set('display_errors', 1);
error_reporting(E_ALL);

// Fetch all students
$students = null;
if ($conn) {
    $student_name_col = get_name_column($conn, 'students') ?: 'full_name';
    $students = mysqli_query($conn, "SELECT student_id, adm_no, s.`" . $student_name_col . "` AS student_name, class FROM students s ORDER BY s.`" . $student_name_col . "`");
    if (!$students) {
        echo "<p class='warning'>Error fetching students: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p class='warning'>Database not connected: $db_error</p>";
}
?>

<h2>Mark Attendance</h2>
<a href="dashboard.php" class="btn-back">← Back to Dashboard</a>

<div class="container">
    <form method="POST" action="save_attendance.php">

        <div class="form-group">
            <label for="date">Date:</label>
            <input type="date" name="date" id="date" required value="<?php echo date('Y-m-d'); ?>">
        </div>
        <div class="form-group">
            <label><input type="checkbox" name="sms_notify" value="1"> Send SMS notification to parents</label>
        </div>

        <h3>Select Students (Mark Present)</h3>
        <p>Check the box next to each student who is present today.</p>

        <table>
            <tr>
                <th>Admission No</th>
                <th>Name</th>
                <th>Class</th>
                <th>Present</th>
            </tr>

            <?php 
            if ($students) {
                while ($row = mysqli_fetch_assoc($students)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['adm_no']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['student_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                    echo "<td>" . htmlspecialchars($row['class']) . "</td>";
                    echo "<td><input type='checkbox' name='present_students[]' value='" . $row['student_id'] . "'></td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4'>No students found or database error</td></tr>";
            }
            ?>
        </table>

        <button type="submit" class="btn-submit">Save Attendance</button>
    </form>
</div>
<?php include "../footer.php"; ?>
