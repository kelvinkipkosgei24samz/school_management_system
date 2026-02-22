<?php
session_start();
if (!isset($_SESSION['student'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

$student_id = $_SESSION['student_id'];

// Fetch comments
$comments = null;
if ($conn) {
    $comments = mysqli_query($conn, "SELECT * FROM comments WHERE student_id=$student_id ORDER BY comment_id DESC");
    if (!$comments) {
        echo "<p style='color:red;'>Error fetching comments: " . mysqli_error($conn) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Teacher Comments</title>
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
    .comment-box {
        background: #f9f9f9;
        border-left: 4px solid #667eea;
        padding: 15px;
        margin: 15px 0;
        border-radius: 5px;
    }
    .comment-text {
        font-style: italic;
        color: #333;
        line-height: 1.6;
    }
</style>
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="btn-back">← Back to Dashboard</a>
    
    <h2>Teacher Comments & Feedback</h2>

    <?php 
    if ($comments) {
        $comment_count = 0;
        while ($row = mysqli_fetch_assoc($comments)) {
            $comment_count++;
            echo "<div class='comment-box'>";
            echo "<p class='comment-text'>\"" . htmlspecialchars($row['comment']) . "\"</p>";
            echo "</div>";
        }
        
        if ($comment_count == 0) {
            echo "<p>No comments yet. Keep doing great work!</p>";
        }
    } else {
        echo "<p>No comments found</p>";
    }
    ?>

</div>

</body>
</html>
