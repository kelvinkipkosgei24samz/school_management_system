<?php
include "../header.php";
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';
$teacher_id = isset($_SESSION['teacher_id']) ? intval($_SESSION['teacher_id']) : 0;

// Fetch students taught by this teacher
$student_name_col = get_name_column($conn, 'students') ?: 'full_name';
// detect a "class" column in subjects for matching with students
$subject_class_col = null;
$cols_sub = mysqli_query($conn, "SHOW COLUMNS FROM subjects");
if ($cols_sub) {
    while ($c = mysqli_fetch_assoc($cols_sub)) {
        if (in_array($c['Field'], ['class', 'class_id', 'class_name', 'grade', 'level'])) {
            $subject_class_col = $c['Field'];
            break;
        }
    }
}
// build student list query
if ($subject_class_col) {
    $students = mysqli_query($conn, "SELECT s.student_id, s.`" . $student_name_col . "` AS student_name FROM students s JOIN subjects sub ON s.`" . $subject_class_col . "` = sub.`" . $subject_class_col . "` WHERE sub.teacher_id = $teacher_id GROUP BY s.student_id");
} else {
    // fallback: include all students if class relationship unknown
    $students = mysqli_query($conn, "SELECT s.student_id, s.`" . $student_name_col . "` AS student_name FROM students s GROUP BY s.student_id");
}

// Fetch average results for each student
$student_averages = [];
if ($students) {
        while ($student = mysqli_fetch_assoc($students)) {
        $sid = $student['student_id'];
        $result = mysqli_query($conn, "SELECT AVG(score) as avg_score FROM results WHERE student_id = $sid");
        // handle null avg_score safely
        if ($result) {
            $row = mysqli_fetch_assoc($result);
            $raw = $row['avg_score'] ?? 0;
            $avg = round(floatval($raw), 2);
        } else {
            $avg = 0;
        }
        $student_averages[] = [
            'name' => $student['student_name'] ?? ($student['full_name'] ?? ($student['name'] ?? 'Student')),
            'average' => $avg
        ];
    }
}
?>
<h1>Performance Analytics</h1>
<div style="max-width:700px;margin:auto;">
    <h2>Student Average Scores</h2>
    <?php if (count($student_averages) > 0) { ?>
        <table border="1" cellpadding="8" style="width:100%;border-radius:8px;overflow:hidden;">
            <tr style="background:#f5f5f5;"><th>Student</th><th>Average Score</th></tr>
            <?php foreach($student_averages as $s) {
                echo "<tr><td>".htmlspecialchars($s['name'])."</td><td>".htmlspecialchars($s['average'])."</td></tr>";
            } ?>
        </table>
        <canvas id="analyticsChart" height="100"></canvas>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
        const ctx = document.getElementById('analyticsChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_column($student_averages, 'name')); ?>,
                datasets: [{
                    label: 'Average Score',
                    data: <?php echo json_encode(array_column($student_averages, 'average')); ?>,
                    backgroundColor: 'rgba(67, 206, 162, 0.7)',
                    borderColor: 'rgba(67, 206, 162, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100
                    }
                }
            }
        });
        </script>
    <?php } else { ?>
        <div style="text-align:center;padding:40px;color:#888;font-size:18px;">
            No student performance data found.<br>
            Please ensure students, subjects, and results are entered in the system.
        </div>
    <?php } ?>
</div>
<?php include "../footer.php"; ?>
