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
    $students = mysqli_query($conn, "SELECT student_id, adm_no, s.`" . $student_name_col . "` AS student_name FROM students s ORDER BY s.`" . $student_name_col . "`");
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
<title>Add Comments</title>
<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f5f5f5;
        padding: 20px;
    }
    .container {
        max-width: 800px;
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
    textarea {
        width: 100%;
        padding: 8px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-family: Arial, sans-serif;
        box-sizing: border-box;
        min-height: 100px;
    }
    .btn-submit {
        background-color: #28a745;
        color: white;
        padding: 8px 15px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }
    .btn-submit:hover {
        background-color: #218838;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <h2>Add Comments for Students</h2>

    <table>
        <tr>
            <th>Admission No</th>
            <th>Student Name</th>
            <th>Comment</th>
            <th>Action</th>
        </tr>

        <?php 
        if ($students) {
            while ($row = mysqli_fetch_assoc($students)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['adm_no']) . "</td>";
                echo "<td>" . htmlspecialchars($row['student_name'] ?? ($row['full_name'] ?? ($row['name'] ?? 'N/A'))) . "</td>";
                echo "<td>";
                echo "<form method='POST' action='save_comments.php'>";
                echo "<input type='hidden' name='student_id' value='" . $row['student_id'] . "'>";
                echo "<textarea name='comment' placeholder='Enter comment here...'></textarea>";
                echo "</td>";
                echo "<td>";
                echo "<button type='submit' class='btn-submit'>Save</button>";
                echo "</form>";
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No students found or database error</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
