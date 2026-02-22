<?php
session_start();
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
    $students = mysqli_query($conn, "SELECT s.*, p.name as parent_name, p.phone as parent_phone, s.`" . $student_name_col . "` AS student_name FROM students s LEFT JOIN parents p ON s.parent_id = p.parent_id ORDER BY s.`" . $student_name_col . "`");
    if (!$students) {
        echo "<p style='color:red;'>Error fetching students: " . mysqli_error($conn) . "</p>";
    }
} else {
    echo "<p style='color:red;'>Database not connected: $db_error</p>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>View Students</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        padding: 20px;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    h2 { color: #333; }
    .btn-back {
        display: inline-block;
        background-color: #6c757d;
        color: white;
        padding: 10px 20px;
        text-decoration: none;
        border-radius: 5px;
        margin-bottom: 20px;
    }
    .btn-back:hover {
        background-color: #5a6268;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    table, th, td {
        border: 1px solid #ddd;
        padding: 12px;
    }
    th {
        background-color: #667eea;
        color: white;
    }
    tr:hover {
        background-color: #f9f9f9;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <h2>All Students</h2>

    <table>
        <tr>
            <th>Adm No</th>
            <th>Name</th>
            <th>Class</th>
            <th>Stream</th>
            <th>Parent Name</th>
            <th>Parent Phone</th>
        </tr>

        <?php 
        if ($students) {
            while ($row = mysqli_fetch_assoc($students)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['adm_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['student_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                echo "<td>" . htmlspecialchars($row['class']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stream']) . "</td>";
                echo "<td>" . htmlspecialchars($row['parent_name'] ?? 'N/A') . "</td>";
                echo "<td>" . htmlspecialchars($row['parent_phone'] ?? 'N/A') . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No students found or database error</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
