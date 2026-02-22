<?php
include "../header.php";
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}
include '../db.php';

$student_id = intval($_SESSION['student_id']);

// Fetch student's class
$student_query = mysqli_query($conn, "SELECT class FROM students WHERE student_id = " . $student_id);
$student = mysqli_fetch_assoc($student_query);
$class = isset($student['class']) ? $student['class'] : '';

// Fetch resources for this class's teachers
$teacher_name_col = 'teacher_id';
$cols_res = mysqli_query($conn, "SHOW COLUMNS FROM teachers");
if ($cols_res) {
    while ($col = mysqli_fetch_assoc($cols_res)) {
        if ($col['Field'] === 'full_name') {
            $teacher_name_col = 'full_name';
            break;
        }
        if ($col['Field'] === 'name') {
            $teacher_name_col = 'name';
            break;
        }
    }
}

$escaped_class = mysqli_real_escape_string($conn, $class);

// Determine subjects table's class-like column if present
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

if ($subject_class_col) {
    $sql = "SELECT r.*, t." . $teacher_name_col . " AS teacher_name FROM resources r JOIN teachers t ON r.teacher_id = t.teacher_id JOIN subjects s ON s.teacher_id = t.teacher_id WHERE s.`" . $subject_class_col . "` = '" . $escaped_class . "' ORDER BY r.upload_date DESC";
} else {
    // If subjects table doesn't have a class-like column, fallback to returning resources for all teachers (no class filter)
    $sql = "SELECT r.*, t." . $teacher_name_col . " AS teacher_name FROM resources r JOIN teachers t ON r.teacher_id = t.teacher_id ORDER BY r.upload_date DESC";
}

$resources = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
<title>Learning Resources</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 900px;
        margin: 0 auto;
        background-color: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h1 {
        text-align: center;
        color: #333;
        margin-bottom: 30px;
    }
    .info-box {
        background-color: #e8f4f8;
        padding: 15px;
        border-left: 5px solid #667eea;
        margin-bottom: 20px;
        border-radius: 5px;
    }
    .info-box p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }
    .resource-card {
        background-color: #f9f9f9;
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 8px;
        border-left: 5px solid #667eea;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s;
    }
    .resource-card:hover {
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transform: translateY(-2px);
    }
    .resource-info h3 {
        margin: 0 0 8px 0;
        color: #333;
        font-size: 16px;
    }
    .teacher-badge {
        display: inline-block;
        background-color: #667eea;
        color: white;
        padding: 4px 8px;
        border-radius: 15px;
        font-size: 12px;
        margin-bottom: 8px;
    }
    .resource-meta {
        font-size: 13px;
        color: #999;
        line-height: 1.5;
    }
    .download-btn {
        background-color: #43cea2;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .download-btn:hover {
        background-color: #2ab89b;
    }
    .no-resources {
        text-align: center;
        color: #999;
        padding: 50px 0;
        font-style: italic;
    }
</style>
</head>
<body>
<div class="container">
    <h1>📚 Learning Resources</h1>
    
    <div class="info-box">
        <p>📌 Download study materials and resources shared by your teachers. All files are provided for your learning benefit.</p>
    </div>
    
    <?php 
    if ($resources && mysqli_num_rows($resources) > 0) {
        while ($resource = mysqli_fetch_assoc($resources)) {
            echo "<div class='resource-card'>";
            echo "<div class='resource-info'>";
            echo "<span class='teacher-badge'>👨‍🏫 " . htmlspecialchars($resource['teacher_name']) . "</span>";
            echo "<h3>" . htmlspecialchars($resource['subject']) . "</h3>";
            echo "<div class='resource-meta'>";
            echo htmlspecialchars($resource['description']) . "<br>";
            echo "📅 " . date('M d, Y', strtotime($resource['upload_date']));
            echo "</div>";
            echo "</div>";
            echo "<a href='download_resource.php?resource_id=" . $resource['resource_id'] . "' class='download-btn'>⬇️ Download</a>";
            echo "</div>";
        }
    } else {
        echo "<div class='no-resources'>No resources available yet</div>";
    }
    ?>
</div>
</body>
</html>
<?php include "../footer.php"; ?>
