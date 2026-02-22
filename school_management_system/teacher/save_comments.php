<?php
session_start();
if (!isset($_SESSION['teacher'])) {
    header('Location: ../index.php');
    exit();
}

include '../db.php';

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['student_id'])) {
    $student_id = intval($_POST['student_id']);
    $comment = $_POST['comment'];

    if ($conn) {
        // Use prepared statement for INSERT
        $stmt = $conn->prepare("INSERT INTO comments (student_id, comment) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("is", $student_id, $comment);
            if ($stmt->execute()) {
                $stmt->close();
                header('Location: add_comments.php?success=1');
                exit();
            } else {
                echo "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error: " . $conn->error;
        }
    } else {
        header('Location: add_comments.php?error=1');
    }
} else {
    header('Location: add_comments.php');
}
?>
