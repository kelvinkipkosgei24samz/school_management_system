<?php
include "../header.php";
// ensure teacher is logged in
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
    $students = mysqli_query($conn, "SELECT student_id, adm_no, s.`" . $student_name_col . "` AS student_name FROM students s ORDER BY s.`" . $student_name_col . "`");
    if (!$students) {
        echo "<p class='warning'>Error fetching students: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p class='warning'>Database not connected: $db_error</p>";
}

// Fetch all subjects
$subjects = null;
if ($conn) {
    $subjects = mysqli_query($conn, "SELECT subject_id, subject_name FROM subjects ORDER BY subject_name");
    if (!$subjects) {
        echo "<p class='warning'>Error fetching subjects: " . mysqli_error($conn) . "</p>";
    }
}
?>

<div class="container">    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    <h2>Record Test Results</h2>
    <div class="form-group">
        <label><input type="checkbox" name="sms_notify" form="resultsForm" value="1"> Send SMS notification to parents</label>
    </div>

    <div class="form-group">
        <label for="subject_filter">Select Subject:</label>
        <select id="subject_filter" onchange="location = '?subject_id=' + this.value;">
            <option value="">-- All Subjects --</option>
            <?php 
            if ($subjects) {
                mysqli_data_seek($subjects, 0); // Reset pointer to beginning
                while ($row = mysqli_fetch_assoc($subjects)) {
                    $selected = (isset($_GET['subject_id']) && $_GET['subject_id'] == $row['subject_id']) ? 'selected' : '';
                    echo "<option value='" . $row['subject_id'] . "' $selected>" . htmlspecialchars($row['subject_name']) . "</option>";
                }
            }
            ?>
        </select>
    </div>

    <table>
        <tr>
            <th>Admission No</th>
            <th>Student Name</th>
            <th>Subject</th>
            <th>Marks (/100)</th>
            <th>Action</th>
        </tr>

        <?php 
        if ($students) {
            mysqli_data_seek($students, 0); // Reset pointer to beginning
            while ($row = mysqli_fetch_assoc($students)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['adm_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['student_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                echo "<td>";
                echo "<form method='POST' action='save_results.php' style='display:flex; gap:10px;'>";
                echo "<input type='hidden' name='student_id' value='" . $row['student_id'] . "'>";
                echo "<select name='subject_id' style='width:150px;' required>";
                echo "<option value=''>Select Subject</option>";
                if ($subjects) {
                    mysqli_data_seek($subjects, 0); // Reset pointer
                    while ($subj = mysqli_fetch_assoc($subjects)) {
                        echo "<option value='" . $subj['subject_id'] . "'>" . htmlspecialchars($subj['subject_name']) . "</option>";
                    }
                }
                echo "</select>";
                echo "<input type='number' name='marks' min='0' max='100' placeholder='Enter marks' style='width:100px;' required>";
                echo "<label style='font-size:12px;'><input type='checkbox' name='sms_notify' value='1'> Notify Parent</label>";
                echo "<button type='submit' style='background:#28a745; color:white; padding:5px 10px; border:none; border-radius:3px; cursor:pointer;'>Save</button>";
                echo "</form>";
                echo "</td>";
                echo "<td></td>";
                echo "<td></td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='5'>No students found or database error</td></tr>";
        }
        ?>
    </table>

</div>
<?php include "../footer.php"; ?>
