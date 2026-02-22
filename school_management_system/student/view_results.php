<?php
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];

// Fetch results with subject names
$results = null;
if ($conn) {
    $results = mysqli_query($conn, "SELECT r.*, s.subject_name FROM results r 
                                    JOIN subjects s ON r.subject_id = s.subject_id 
                                    WHERE r.student_id=$student_id 
                                    ORDER BY r.result_id DESC");
    if (!$results) {
        echo "<p style='color:red;'>Error fetching results: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Test Results</title>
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
    .score {
        font-weight: bold;
        font-size: 16px;
    }
    .score-high { color: green; }
    .score-mid { color: orange; }
    .score-low { color: red; }
    .summary {
        background: #e8f4f8;
        padding: 15px;
        margin: 20px 0;
        border-radius: 5px;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <h2>Your Test Results</h2>

    <?php
    if ($results) {
        $total_score = 0;
        $count = 0;
        
        // Calculate average
        $temp_results = mysqli_query($conn, "SELECT score FROM results WHERE student_id=$student_id");
        while ($row = mysqli_fetch_assoc($temp_results)) {
            $total_score += $row['score'];
            $count++;
        }
        
        if ($count > 0) {
            $average = round($total_score / $count, 2);
        } else {
            $average = 0;
        }
        
        echo "<div class='summary'>";
        echo "<strong>Total Tests:</strong> $count | ";
        echo "<strong>Average Score:</strong> $average/100 | ";
        echo "<strong>Total Points:</strong> $total_score";
        echo "</div>";
    }
    ?>

    <table>
        <tr>
            <th>Subject</th>
            <th>Score</th>
        </tr>

        <?php 
        if ($results) {
            mysqli_data_seek($results, 0); // Reset pointer
            while ($row = mysqli_fetch_assoc($results)) {
                $score = $row['score'];
                if ($score >= 80) {
                    $score_class = 'score-high';
                } else if ($score >= 60) {
                    $score_class = 'score-mid';
                } else {
                    $score_class = 'score-low';
                }
                
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['subject_name']) . "</td>";
                echo "<td class='score $score_class'>$score/100</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>No results found yet</td></tr>";
        }
        ?>
    </table>

</div>

</body>
</html>
